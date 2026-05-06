<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!auth()->user()->isOperator()) {
            abort(403);
        }

        $teachers = User::where('role', 'guru')->get();
        $pending = $teachers->where('verified', false);
        $verified = $teachers->where('verified', true);

        return view('admin_dashboard', compact('teachers', 'pending', 'verified'));
    }

    public function approve(User $teacher)
    {
        if (!auth()->user()->isOperator()) {
            abort(403);
        }

        if ($teacher->role !== 'guru') {
            abort(404);
        }

        $teacher->update(['verified' => true]);

        return back()->with('success', "Teacher {$teacher->name} approved");
    }

    public function reject(User $teacher)
    {
        if (!auth()->user()->isOperator()) {
            abort(403);
        }

        if ($teacher->role !== 'guru') {
            abort(404);
        }

        $teacher->update(['verified' => false]);

        return back()->with('success', "Teacher {$teacher->name} rejected");
    }
}
