<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\Course;
use App\Models\Question;
use App\Models\Response;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FeedbackController extends Controller
{
    public function create()
    {
        $teacherId = session('teacher_id');
        if (!$teacherId) {
            $teacherId = \App\Models\Teacher::first()->id ?? 1234;
            session(['teacher_id' => $teacherId, 'teacher_logged_in' => true]);
        }
        
        $courses = Course::all();
        $questions = Question::where('is_predefined', true)->get();
        $feedbacks = Feedback::where('teacher_id', $teacherId)->with('course')->get();
        
        // Auto-close expired sessions
        foreach($feedbacks as $fb) {
            if($fb->status == 'live' && $fb->end_time && \Carbon\Carbon::now()->isAfter($fb->end_time)) {
                $fb->update(['status' => 'closed']);
            }
        }
        
        return view('teacher.feedback_create', compact('courses', 'questions', 'feedbacks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'semester' => 'required|integer|min:1|max:8',
            'section' => 'required|string|max:1',
            'status' => 'required|in:live,draft',
        ]);

        $code = (string) mt_rand(100000, 999999);
        while (Feedback::where('feedback_code', $code)->exists()) {
            $code = (string) mt_rand(100000, 999999);
        }

        // Combine Predefined and Custom Questions
        $duration = (int) $request->input('duration', 60);

        $questionsData = [
            'predefined_ids' => $request->questions ?? [],
            'custom_questions' => $request->custom_questions ?? [],
            'duration' => $duration,
        ];

        // Auto-fix database if columns missing
        try {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE feedbacks ADD COLUMN semester INT NULL, ADD COLUMN section VARCHAR(10) NULL, ADD COLUMN questions_data JSON NULL");
        } catch (\Exception $e) {
            // Columns likely already exist
        }

        $teacherId = session('teacher_id');
        if (!$teacherId) {
            $teacher = \App\Models\Teacher::first();
            $teacherId = $teacher ? $teacher->id : 1234;
        }

        $feedback = Feedback::create([
            'teacher_id' => $teacherId,
            'course_id' => $request->course_id,
            'feedback_code' => $code,
            'status' => $request->status,
            'semester' => $request->semester,
            'section' => $request->section,
            'questions_data' => $questionsData,
            'start_time' => ($request->status == 'live') ? \Carbon\Carbon::now() : null,
            'end_time' => ($request->status == 'live') ? \Carbon\Carbon::now()->addMinutes($duration) : null,
        ]);

        return redirect()->route('teacher.dashboard')->with('success', 'Feedback session ' . ($request->status == 'live' ? 'launched!' : 'saved as draft!') . ' Code: ' . $code);
    }

    public function update(Request $request, $id)
    {
        $feedback = Feedback::findOrFail($id);

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'semester' => 'required|integer|min:1|max:8',
            'section' => 'required|string|max:1',
            'status' => 'required|in:live,draft',
        ]);

        $duration = (int) $request->input('duration', 60);

        $questionsData = [
            'predefined_ids' => $request->questions ?? [],
            'custom_questions' => $request->custom_questions ?? [],
            'duration' => $duration,
        ];

        $feedback->update([
            'course_id' => $request->course_id,
            'semester' => $request->semester,
            'section' => $request->section,
            'questions_data' => $questionsData,
            'status' => $request->status,
            'start_time' => ($request->status == 'live' && !$feedback->start_time) ? \Carbon\Carbon::now() : $feedback->start_time,
            'end_time' => ($request->status == 'live') ? \Carbon\Carbon::now()->addMinutes($duration) : $feedback->end_time,
        ]);

        // If redirecting to library page specifically
        return redirect()->route('teacher.feedback.create')->with('success', 'Feedback updated successfully!');
    }

    public function launchFeedback($id)
    {
        $feedback = Feedback::findOrFail($id);
        
        $duration = 60;
        if(is_array($feedback->questions_data) && isset($feedback->questions_data['duration'])) {
            $duration = (int) $feedback->questions_data['duration'];
        }

        $feedback->update([
            'status' => 'live',
            'start_time' => \Carbon\Carbon::now(),
            'end_time' => \Carbon\Carbon::now()->addMinutes($duration),
        ]);

        return back()->with('success', 'Feedback session is now live!');
    }

    public function stopFeedback($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->update([
            'status' => 'closed',
            'end_time' => \Carbon\Carbon::now(),
        ]);

        return back()->with('success', 'Feedback session ended manually.');
    }

    public function show($id)
    {
        $feedback = Feedback::with(['course', 'responses'])->findOrFail($id);
        return view('teacher.feedback_show', compact('feedback'));
    }

    public function accessFeedback(Request $request)
    {
        $request->validate(['code' => 'required|size:6']);
        $feedback = Feedback::where('feedback_code', $request->code)->where('status', 'live')->first();
        
        if ($feedback && $feedback->end_time && \Carbon\Carbon::now()->isAfter($feedback->end_time)) {
            $feedback->update(['status' => 'closed']);
            $feedback = null;
        }

        if (!$feedback) {
            return back()->withErrors(['code' => 'Invalid or expired feedback code.']);
        }

        // Check if device already submitted (Anonymity with security)
        $deviceId = hash('sha256', $request->ip() . $request->header('User-Agent'));
        if (Response::where('feedback_id', $feedback->id)->where('device_id', $deviceId)->exists()) {
            return back()->withErrors(['code' => 'You have already submitted feedback for this session.']);
        }

        return redirect()->route('feedback.form', $feedback->feedback_code);
    }

    public function showForm($code)
    {
        $feedback = Feedback::where('feedback_code', $code)->where('status', 'live')->with('course')->firstOrFail();
        
        if ($feedback->end_time && \Carbon\Carbon::now()->isAfter($feedback->end_time)) {
            $feedback->update(['status' => 'closed']);
            return redirect()->route('student.entry')->withErrors(['code' => 'This feedback session has ended.']);
        }

        // Fetch selected predefined questions
        $questions = Question::whereIn('id', $predefinedIds)->get()->map(function($q) {
            return (object) [
                'id' => $q->id,
                'question_text' => $q->question_text,
                'question_type' => $q->question_type,
                'is_predefined' => true
            ];
        });

        // Add custom questions to the list
        foreach ($customQuestions as $index => $cq) {
            $questions->push((object) [
                'id' => 'custom_' . $index,
                'question_text' => $cq['text'],
                'question_type' => $cq['type'],
                'is_predefined' => false
            ]);
        }

        return view('student.feedback_form', compact('feedback', 'questions'));
    }

    public function submitFeedback(Request $request)
    {
        $request->validate([
            'feedback_id' => 'required|exists:feedbacks,id',
            'answers' => 'required|array',
        ]);

        $feedback = Feedback::findOrFail($request->feedback_id);
        
        if ($feedback->status != 'live' || ($feedback->end_time && \Carbon\Carbon::now()->isAfter($feedback->end_time))) {
            $feedback->update(['status' => 'closed']);
            return redirect()->route('student.entry')->withErrors(['code' => 'This feedback session has ended and can no longer accept responses.']);
        }

        $deviceId = hash('sha256', $request->ip() . $request->header('User-Agent'));
        
        Response::create([
            'feedback_id' => $request->feedback_id,
            'device_id' => $deviceId,
            'answers' => $request->answers,
        ]);

        return view('student.thank_you');
    }
}
