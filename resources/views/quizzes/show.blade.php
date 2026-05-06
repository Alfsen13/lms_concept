<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2>{{ $quiz->title }}</h2>
                    <p>{{ $quiz->description }}</p>

                    @if($isStudent && !$hasAnswered)
                        <form action="{{ route('classes.quizzes.submit', [$class, $quiz]) }}" method="POST">
                            @csrf
                            @foreach($quiz->questions as $question)
                                <div class="mb-6">
                                    <h3>{{ $question->question_text }}</h3>
                                    @if($question->type === 'multiple_choice')
                                        @foreach($question->options as $index => $option)
                                            <div>
                                                <input type="radio" name="question_{{ $question->id }}" value="{{ $option->id }}" id="option_{{ $option->id }}">
                                                <label for="option_{{ $option->id }}">{{ $option->option_text }}</label>
                                            </div>
                                        @endforeach
                                    @elseif($question->type === 'essay')
                                        <textarea name="question_{{ $question->id }}" class="mt-1 block w-full border-gray-300 rounded-md"></textarea>
                                    @endif
                                </div>
                            @endforeach
                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Submit Quiz</button>
                        </form>
                    @else
                        @if($isStudent && $hasAnswered)
                            <p>You have already submitted this quiz.</p>
                        @endif
                        <h3>Questions:</h3>
                        @foreach($quiz->questions as $question)
                            <div class="mb-4">
                                <h4>{{ $question->question_text }}</h4>
                                <p>Type: {{ $question->type }}</p>
                                @if($question->type === 'multiple_choice')
                                    <ul>
                                        @foreach($question->options as $option)
                                            <li {{ $option->is_correct ? 'style="font-weight: bold;"' : '' }}>{{ $option->option_text }} {{ $option->is_correct ? '(Correct)' : '' }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>