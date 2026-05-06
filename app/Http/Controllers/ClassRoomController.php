<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classes = ClassRoom::with('teacher')->get();
        return view('classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->isGuru()) {
            abort(403);
        }
        if (!auth()->user()->isVerified()) {
            abort(403, 'Your account is not verified by an admin');
        }
        return view('classes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if (!auth()->user()->isGuru()) {
            abort(403);
        }

        if (!auth()->user()->isVerified()) {
            abort(403, 'Your account is not verified by an admin');
        }

        ClassRoom::create([
            'title' => $request->title,
            'description' => $request->description,
            'teacher_id' => auth()->id(),
        ]);

        return redirect()->route('classes.index')->with('success', 'Class created');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClassRoom $class)
    {
        $class->load('students');
        return view('classes.show', compact('class'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id() || !auth()->user()->isGuru()) {
            abort(403);
        }
        return view('classes.edit', compact('class'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassRoom $class)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($class->teacher_id !== auth()->id() || !auth()->user()->isGuru()) {
            abort(403);
        }

        $class->update($request->only(['title', 'description']));

        return redirect()->route('classes.index')->with('success', 'Class updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id() || !auth()->user()->isGuru()) {
            abort(403);
        }

        $class->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted');
    }

    public function join(ClassRoom $class)
    {
        if (!auth()->user()->isMurid()) {
            abort(403);
        }

        auth()->user()->enrolledClasses()->attach($class);

        return redirect()->back()->with('success', 'Joined class');
    }
}
