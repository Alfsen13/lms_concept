<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Material;
use App\Models\UserActivity;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ClassRoom $class)
    {
        $materials = $class->materials->filter(function($material) {
            return $material->canAccess();
        });
        return view('materials.index', compact('class', 'materials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403);
        }
        if (!auth()->user()->isVerified()) {
            abort(403, 'Your account is not verified by an admin');
        }
        return view('materials.create', compact('class'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403);
        }

        if (!auth()->user()->isVerified()) {
            abort(403, 'Your account is not verified by an admin');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'required|in:text,pdf,video,html5',
            'access_level' => 'required|in:public,class,private',
        ]);

        $class->materials()->create([
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'access_level' => $request->access_level,
            'teacher_id' => auth()->id(),
        ]);

        return redirect()->route('classes.materials.index', $class)->with('success', 'Material created');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClassRoom $class, Material $material)
    {
        if (!$material->canAccess()) {
            abort(403);
        }

        // Track user activity (view/interaction)
        if (auth()->check()) {
            UserActivity::firstOrCreate(
                [
                    'user_id' => auth()->id(),
                    'material_id' => $material->id,
                    'action' => 'view',
                ],
                [
                    'user_id' => auth()->id(),
                    'material_id' => $material->id,
                    'action' => 'view',
                ]
            );

            // Also increment view count if accessed again (create activity record)
            UserActivity::create([
                'user_id' => auth()->id(),
                'material_id' => $material->id,
                'action' => 'view',
            ]);
        }

        return view('materials.show', compact('class', 'material'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassRoom $class, Material $material)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403);
        }
        return view('materials.edit', compact('class', 'material'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassRoom $class, Material $material)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'required|in:text,pdf,video,html5',
            'access_level' => 'required|in:public,class,private',
        ]);

        $material->update($request->only(['title', 'content', 'type', 'access_level']));

        return redirect()->route('classes.materials.index', $class)->with('success', 'Material updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassRoom $class, Material $material)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403);
        }

        $material->delete();

        return redirect()->route('classes.materials.index', $class)->with('success', 'Material deleted');
    }
}
