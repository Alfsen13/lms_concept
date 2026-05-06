<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoEvent;
use App\Models\ClassRoom;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(ClassRoom $class)
    {
        $videos = $class->videos()->with('events.question')->get();
        return view('videos.index', compact('class', 'videos'));
    }

    public function create(ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id()) abort(403);
        return view('videos.create', compact('class'));
    }

    public function store(Request $request, ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'required|url',
            'description' => 'nullable|string',
        ]);

        $class->videos()->create([
            'title' => $request->title,
            'video_url' => $request->video_url,
            'description' => $request->description,
            'teacher_id' => auth()->id(),
        ]);

        return redirect()->route('classes.videos.index', $class)->with('success', 'Video uploaded');
    }

    public function show(ClassRoom $class, Video $video)
    {
        if ($video->class_id !== $class->id) abort(404);
        $video->load('events.question.options');
        $questions = Question::whereIn('quiz_id', $class->quizzes()->pluck('id'))->get();
        return view('videos.show', compact('class', 'video', 'questions'));
    }

    public function editor(ClassRoom $class, Video $video)
    {
        if ($video->class_id !== $class->id) abort(404);
        if ($class->teacher_id !== auth()->id()) abort(403);
        $questions = Question::whereIn('quiz_id', $class->quizzes()->pluck('id'))->get();
        return view('videos.editor', compact('class', 'video', 'questions'));
    }

    public function assignEvent(Request $request, ClassRoom $class, Video $video)
    {
        if ($video->class_id !== $class->id || $class->teacher_id !== auth()->id()) abort(403);

        $request->validate([
            'timestamp' => 'required|integer|min:0',
            'question_id' => 'required|exists:questions,id',
        ]);

        $video->events()->create([
            'timestamp' => $request->timestamp,
            'question_id' => $request->question_id,
        ]);

        return back()->with('success', 'Event assigned to video');
    }

    public function answerEvent(Request $request, ClassRoom $class, Video $video)
    {
        if ($video->class_id !== $class->id) abort(403);

        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'option_id' => 'nullable|exists:options,id',
            'answer_text' => 'nullable|string',
        ]);

        if (!$request->option_id && !$request->answer_text) {
            return response()->json(['message' => 'No answer provided'], 422);
        }

        Answer::create([
            'question_id' => $request->question_id,
            'option_id' => $request->option_id,
            'answer_text' => $request->answer_text,
            'user_id' => auth()->id(),
        ]);

        return response()->json(['message' => 'Answer saved']);
    }
}
