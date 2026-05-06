<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Question') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('classes.quizzes.questions.update', [$class, $quiz, $question]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-6">
                            <label for="question_text" class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                            <textarea name="question_text" id="question_text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 @error('question_text') border-red-500 @enderror" rows="3" required>{{ old('question_text', $question->question_text) }}</textarea>
                            @error('question_text')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Question Type *</label>
                            <p class="mt-2 text-gray-700 font-medium">{{ ucfirst(str_replace('_', ' ', $question->type)) }}</p>
                            <p class="text-sm text-gray-500">Note: Type cannot be changed after creation</p>
                        </div>

                        @if($question->type === 'multiple_choice')
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Options</label>
                                <p class="text-sm text-gray-500 mb-3">Current options cannot be modified in the edit form. Delete and recreate the question to change options.</p>
                                
                                <div class="space-y-2 ml-4">
                                    @foreach($question->options as $option)
                                        <div class="flex items-center text-sm">
                                            <span class="{{ $option->is_correct ? 'text-green-600 font-semibold' : 'text-gray-600' }}">
                                                {{ $option->option_text }}
                                                @if($option->is_correct)
                                                    <span class="ml-1 text-green-600">(Correct Answer)</span>
                                                @endif
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @elseif($question->type === 'essay')
                            <div class="mb-6 p-3 bg-blue-50 rounded">
                                <p class="text-sm text-gray-600">This is an essay question. Students will provide a text response.</p>
                            </div>
                        @endif

                        <div class="flex gap-2">
                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update Question</button>
                            <a href="{{ route('classes.quizzes.questions.index', [$class, $quiz]) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
