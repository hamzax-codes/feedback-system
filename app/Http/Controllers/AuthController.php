<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'password' => 'required',
        ]);

        $id = $request->id;
        $password = $request->password;

        // Admin Login logic
        if ($id == '25962' && $password == 'Admin@123') {
            Session::put('admin_logged_in', true);
            Session::put('role', 'admin');
            return redirect()->route('admin.dashboard');
        }

        // Teacher Login logic
        $teacher = Teacher::find($id);

        if ($teacher && Hash::check($password, $teacher->password)) {
            Session::put('teacher_logged_in', true);
            Session::put('teacher_id', $teacher->id);
            Session::put('role', 'teacher');
            return redirect()->route('teacher.dashboard');
        }

        return back()->withErrors(['id' => 'Invalid ID or Password']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric|unique:teachers,id',
            'name' => 'required',
            'email' => 'required|email|unique:teachers,email',
            'password' => 'required'
        ]);

        Teacher::create([
            'id' => $request->id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Registration successful! Please login.');
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
}
