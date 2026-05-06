<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ClassRoom $class, Quiz $quiz)
    {
        if ($quiz->class_id !== $class->id) {
            abort(404);
        }
        $questions = $quiz->questions->load('options');
        return view('questions.index', compact('class', 'quiz', 'questions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(ClassRoom $class, Quiz $quiz)
    {
        if ($quiz->class_id !== $class->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }
        return view('questions.create', compact('class', 'quiz'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, ClassRoom $class, Quiz $quiz)
    {
        if ($quiz->class_id !== $class->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:multiple_choice,essay',
            'options' => 'required_if:type,multiple_choice|array|min:2|max:4',
            'options.*' => 'required|string',
            'correct_option' => 'required_if:type,multiple_choice|integer|min:0|max:3',
        ]);

        $question = $quiz->questions()->create([
            'question_text' => $request->question_text,
            'type' => $request->type,
        ]);

        if ($request->type === 'multiple_choice') {
            foreach ($request->options as $index => $optionText) {
                $question->options()->create([
                    'option_text' => $optionText,
                    'is_correct' => $index == $request->correct_option,
                ]);
            }
        }

        return redirect()->route('classes.quizzes.questions.index', [$class, $quiz])->with('success', 'Question created');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClassRoom $class, Quiz $quiz, Question $question)
    {
        if ($quiz->class_id !== $class->id || $question->quiz_id !== $quiz->id) {
            abort(404);
        }
        return view('questions.show', compact('class', 'quiz', 'question'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassRoom $class, Quiz $quiz, Question $question)
    {
        if ($quiz->class_id !== $class->id || $question->quiz_id !== $quiz->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }
        $question->load('options');
        return view('questions.edit', compact('class', 'quiz', 'question'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassRoom $class, Quiz $quiz, Question $question)
    {
        if ($quiz->class_id !== $class->id || $question->quiz_id !== $quiz->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:multiple_choice,essay',
        ]);

        $question->update([
            'question_text' => $request->question_text,
            'type' => $request->type,
        ]);

        // For simplicity, not updating options, assume create only.

        return redirect()->route('classes.quizzes.questions.index', [$class, $quiz])->with('success', 'Question updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassRoom $class, Quiz $quiz, Question $question)
    {
        if ($quiz->class_id !== $class->id || $question->quiz_id !== $quiz->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }

        $question->delete();

        return redirect()->route('classes.quizzes.questions.index', [$class, $quiz])->with('success', 'Question deleted');
    }
}
