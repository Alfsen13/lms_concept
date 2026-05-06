<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Questions for ') . $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(auth()->user()->isGuru() && $class->teacher_id == auth()->id())
                <a href="{{ route('classes.quizzes.questions.create', [$class, $quiz]) }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Add Question</a>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @forelse($questions as $question)
                        <div class="border-b py-4 mb-4">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold">{{ $question->question_text }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">Type: <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $question->type)) }}</span></p>
                                    
                                    @if($question->type === 'multiple_choice')
                                        <div class="mt-3 ml-4">
                                            <p class="text-sm font-medium text-gray-700 mb-2">Options:</p>
                                            <ul class="list-inside list-disc">
                                                @foreach($question->options as $option)
                                                    <li class="text-sm {{ $option->is_correct ? 'text-green-600 font-semibold' : 'text-gray-600' }}">
                                                        {{ $option->option_text }}
                                                        @if($option->is_correct)
                                                            <span class="ml-1 text-green-600">(Correct Answer)</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @elseif($question->type === 'essay')
                                        <p class="text-sm text-gray-600 mt-2 italic">Students will provide a text response</p>
                                    @endif
                                </div>
                                
                                @if(auth()->user()->isGuru() && $class->teacher_id == auth()->id())
                                    <div class="ml-4 flex gap-2">
                                        <a href="{{ route('classes.quizzes.questions.edit', [$class, $quiz, $question]) }}" class="text-blue-500 hover:text-blue-700">Edit</a>
                                        <form action="{{ route('classes.quizzes.questions.destroy', [$class, $quiz, $question]) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">No questions added yet. @if(auth()->user()->isGuru() && $class->teacher_id == auth()->id()) <a href="{{ route('classes.quizzes.questions.create', [$class, $quiz]) }}" class="text-blue-500">Add one now</a> @endif</p>
                    @endforelse

                    <div class="mt-6 pt-6 border-t">
                        <a href="{{ route('classes.quizzes.index', $class) }}" class="text-blue-500 hover:text-blue-700">Back to Quizzes</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
