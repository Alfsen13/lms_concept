<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Quiz;
use App\Models\Answer;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ClassRoom $class)
    {
        $quizzes = $class->quizzes;
        return view('quizzes.index', compact('class', 'quizzes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403);
        }
        return view('quizzes.create', compact('class'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, ClassRoom $class)
    {
        if ($class->teacher_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $class->quizzes()->create([
            'title' => $request->title,
            'description' => $request->description,
            'teacher_id' => auth()->id(),
        ]);

        return redirect()->route('classes.quizzes.index', $class)->with('success', 'Quiz created');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClassRoom $class, Quiz $quiz)
    {
        if ($quiz->class_id !== $class->id) {
            abort(404);
        }

        $quiz->load('questions.options');

        $isStudent = auth()->user()->isMurid() && $class->students->contains(auth()->user());
        $hasAnswered = $quiz->questions->every(function($question) {
            return $question->answers->where('user_id', auth()->id())->isNotEmpty();
        });

        return view('quizzes.show', compact('class', 'quiz', 'isStudent', 'hasAnswered'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassRoom $class, Quiz $quiz)
    {
        if ($quiz->class_id !== $class->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }
        return view('quizzes.edit', compact('class', 'quiz'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassRoom $class, Quiz $quiz)
    {
        if ($quiz->class_id !== $class->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $quiz->update($request->only(['title', 'description']));

        return redirect()->route('classes.quizzes.index', $class)->with('success', 'Quiz updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassRoom $class, Quiz $quiz)
    {
        if ($quiz->class_id !== $class->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }

        $quiz->delete();

        return redirect()->route('classes.quizzes.index', $class)->with('success', 'Quiz deleted');
    }

    public function submit(Request $request, ClassRoom $class, Quiz $quiz)
    {
        if ($quiz->class_id !== $class->id || !$class->students->contains(auth()->user()) || !auth()->user()->isMurid()) {
            abort(403);
        }

        foreach ($quiz->questions as $question) {
            if ($question->type === 'multiple_choice') {
                $optionId = $request->input("question_{$question->id}");
                if ($optionId) {
                    Answer::updateOrCreate(
                        ['question_id' => $question->id, 'user_id' => auth()->id()],
                        ['option_id' => $optionId]
                    );
                }
            } elseif ($question->type === 'essay') {
                $answerText = $request->input("question_{$question->id}");
                if ($answerText) {
                    Answer::updateOrCreate(
                        ['question_id' => $question->id, 'user_id' => auth()->id()],
                        ['answer_text' => $answerText]
                    );
                }
            }
        }

        return redirect()->route('classes.quizzes.show', [$class, $quiz])->with('success', 'Quiz submitted');
    }
}
