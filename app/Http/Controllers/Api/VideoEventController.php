<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassRoom;
use App\Models\Video;
use App\Models\VideoEvent;

class VideoEventController extends Controller
{
    public function index(ClassRoom $class, Video $video)
    {
        if ($video->class_id !== $class->id) abort(404);
        return response()->json($video->events()->with('question.options')->get());
    }

    public function store(Request $request, ClassRoom $class, Video $video)
    {
        if ($video->class_id !== $class->id || $class->teacher_id !== auth()->id()) abort(403);

        $request->validate([
            'timestamp' => 'required|integer|min:0',
            'question_id' => 'required|exists:questions,id',
        ]);

        $event = $video->events()->create([
            'timestamp' => $request->timestamp,
            'question_id' => $request->question_id,
        ]);

        return response()->json($event, 201);
    }

    public function update(Request $request, ClassRoom $class, Video $video, VideoEvent $event)
    {
        if ($video->class_id !== $class->id || $class->teacher_id !== auth()->id()) abort(403);
        if ($event->video_id !== $video->id) abort(404);

        $request->validate([
            'timestamp' => 'required|integer|min:0',
            'question_id' => 'nullable|exists:questions,id',
        ]);

        $event->update($request->only(['timestamp', 'question_id']));

        return response()->json($event);
    }

    public function destroy(ClassRoom $class, Video $video, VideoEvent $event)
    {
        if ($video->class_id !== $class->id || $class->teacher_id !== auth()->id()) abort(403);
        if ($event->video_id !== $video->id) abort(404);

        $event->delete();
        return response()->json(['message' => 'deleted']);
    }
}
