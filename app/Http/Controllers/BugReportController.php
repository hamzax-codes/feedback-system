<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BugReport;

class BugReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'module_name' => 'required',
            'role' => 'required',
        ]);

        BugReport::create([
            'role' => $request->role,
            'module_name' => $request->module_name,
            'feedback_code' => $request->feedback_code,
            'description' => $request->description,
        ]);

        return back()->with('bug_success', 'Bug reported successfully! Admin will review it.');
    }
}
