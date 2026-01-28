<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Feedback;
use App\Models\BugReport;

class DashboardController extends Controller
{
    public function adminIndex()
    {
        $teacherCount = Teacher::count();
        $activeFeedbacks = Feedback::where('status', 'live')->count();
        $bugReports = BugReport::orderBy('timestamp', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('teacherCount', 'activeFeedbacks', 'bugReports'));
    }

    public function teacherIndex()
    {
        // Auto-fix database if columns missing (Checking first for efficiency)
        if (!\Illuminate\Support\Facades\Schema::hasColumn('feedbacks', 'semester')) {
            try {
                \Illuminate\Support\Facades\DB::statement("ALTER TABLE feedbacks ADD COLUMN semester INT NULL, ADD COLUMN section VARCHAR(10) NULL, ADD COLUMN questions_data JSON NULL");
            } catch (\Exception $e) { }
        }

        $teacherId = session('teacher_id');
        
        // Ensure teacherId is set for data visibility
        if (!$teacherId) {
            $teacher = Teacher::first();
            $teacherId = $teacher ? $teacher->id : 1234;
            session(['teacher_id' => $teacherId]);
        }

        $feedbacks = Feedback::where('teacher_id', $teacherId)->with('course')->orderBy('id', 'desc')->get();
        
        // Auto-close expired sessions
        foreach($feedbacks as $fb) {
            if($fb->status == 'live' && $fb->end_time && \Carbon\Carbon::now()->isAfter($fb->end_time)) {
                $fb->update(['status' => 'closed']);
            }
        }
        
        $totalFeedbacks = $feedbacks->count();
        $totalSubjects = $feedbacks->pluck('course_id')->unique()->count();
        // Fallback for sections to avoid 0 if data is old
        $totalSections = $feedbacks->pluck('section')->filter()->unique()->count();

        return view('teacher.dashboard', compact('feedbacks', 'totalFeedbacks', 'totalSubjects', 'totalSections'));
    }
}
