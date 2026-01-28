<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Question;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Teacher Management
    public function teachers()
    {
        $teachers = Teacher::all();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function storeTeacher(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric|digits:4|unique:teachers,id',
            'name' => 'required',
            'email' => 'required|email|unique:teachers,email',
            'password' => 'required|min:4',
        ]);

        Teacher::create([
            'id' => $request->id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Teacher added successfully.');
    }

    public function updateTeacher(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:teachers,email,'.$id,
        ]);

        $teacher->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->password) {
            $teacher->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Teacher updated successfully.');
    }

    public function destroyTeacher($id)
    {
        Teacher::findOrFail($id)->delete();
        return back()->with('success', 'Teacher deleted successfully.');
    }

    // Course Management
    public function courses()
    {
        $courses = Course::all();
        return view('admin.courses.index', compact('courses'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'course_name' => 'required',
            'subject_code' => 'required',
        ]);

        Course::create($request->all());
        return back()->with('success', 'Course added successfully.');
    }

    public function updateCourse(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $request->validate([
            'course_name' => 'required',
            'subject_code' => 'required',
        ]);

        $course->update($request->all());
        return back()->with('success', 'Course updated successfully.');
    }

    public function destroyCourse($id)
    {
        Course::findOrFail($id)->delete();
        return back()->with('success', 'Course deleted successfully.');
    }

    // Question Management
    public function questions()
    {
        $questions = Question::all();
        return view('admin.questions.index', compact('questions'));
    }

    public function storeQuestion(Request $request)
    {
        $request->validate(['question_text' => 'required', 'question_type' => 'required']);
        Question::create($request->all());
        return back()->with('success', 'Question added successfully.');
    }

    public function updateQuestion(Request $request, $id)
    {
        $question = Question::findOrFail($id);
        $request->validate(['question_text' => 'required', 'question_type' => 'required']);
        $question->update($request->all());
        return back()->with('success', 'Question updated successfully.');
    }

    public function destroyQuestion($id)
    {
        Question::findOrFail($id)->delete();
        return back()->with('success', 'Question deleted successfully.');
    }
}
