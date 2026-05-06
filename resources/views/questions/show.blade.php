<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Question') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <p class="text-sm text-gray-500 mb-2">Quiz: <a href="{{ route('classes.quizzes.show', [$class, $quiz]) }}" class="text-blue-500 hover:text-blue-700">{{ $quiz->title }}</a></p>
                        <h2 class="text-2xl font-semibold mb-4">{{ $question->question_text }}</h2>
                        <p class="text-sm text-gray-600">Type: <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $question->type)) }}</span></p>
                    </div>

                    @if($question->type === 'multiple_choice')
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold mb-3">Options:</h3>
                            <ul class="space-y-2 ml-4">
                                @foreach($question->options as $option)
                                    <li class="flex items-center {{ $option->is_correct ? 'text-green-600 font-semibold' : 'text-gray-600' }}">
                                        <span class="inline-block w-4 h-4 rounded-full border-2 mr-3 {{ $option->is_correct ? 'bg-green-600 border-green-600' : 'border-gray-300' }}"></span>
                                        {{ $option->option_text }}
                                        @if($option->is_correct)
                                            <span class="ml-2 text-green-600 text-sm">(Correct Answer)</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @elseif($question->type === 'essay')
                        <div class="mt-6 p-4 bg-blue-50 rounded">
                            <p class="text-sm text-gray-600">This is an essay question. Students will provide their own text response.</p>
                        </div>
                    @endif

                    <div class="mt-8 flex gap-2">
                        <a href="{{ route('classes.quizzes.questions.index', [$class, $quiz]) }}" class="text-blue-500 hover:text-blue-700">Back to Questions</a>
                        @if(auth()->user()->isGuru() && $class->teacher_id == auth()->id())
                            <span class="text-gray-400">|</span>
                            <a href="{{ route('classes.quizzes.questions.edit', [$class, $quiz, $question]) }}" class="text-blue-500 hover:text-blue-700">Edit</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
