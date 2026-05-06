<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Question for ') . $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('classes.quizzes.questions.store', [$class, $quiz]) }}" method="POST" id="questionForm">
                        @csrf
                        
                        <div class="mb-6">
                            <label for="question_text" class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                            <textarea name="question_text" id="question_text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 @error('question_text') border-red-500 @enderror" rows="3" required>{{ old('question_text') }}</textarea>
                            @error('question_text')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Question Type *</label>
                            <select name="type" id="type" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 @error('type') border-red-500 @enderror" required onchange="toggleOptions()">
                                <option value="">-- Select Type --</option>
                                <option value="multiple_choice" @if(old('type') === 'multiple_choice') selected @endif>Multiple Choice</option>
                                <option value="essay" @if(old('type') === 'essay') selected @endif>Essay</option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Multiple Choice Options Section -->
                        <div id="multipleChoiceSection" class="mb-6 hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Options (2-4 required) *</label>
                            
                            <div id="optionsContainer" class="space-y-3">
                                @php
                                    $oldOptions = old('options', ['', '', '']);
                                    $oldCorrect = old('correct_option', 0);
                                @endphp
                                
                                @for($i = 0; $i < count($oldOptions); $i++)
                                    <div class="flex gap-2 items-center" id="option-{{ $i }}">
                                        <div class="flex-1">
                                            <input type="text" name="options[]" placeholder="Option {{ $i + 1 }}" value="{{ $oldOptions[$i] }}" class="w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 @error('options.' . $i) border-red-500 @enderror">
                                            @error('options.' . $i)
                                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <input type="radio" name="correct_option" value="{{ $i }}" id="correct_{{ $i }}" @if($i == $oldCorrect) checked @endif class="h-4 w-4" onchange="checkRadio({{ $i }})">
                                            <label for="correct_{{ $i }}" class="text-sm text-gray-600 whitespace-nowrap">Correct?</label>
                                        </div>
                                        <button type="button" class="text-red-500 hover:text-red-700" onclick="removeOption({{ $i }})" id="btn-remove-{{ $i }}" @if($i < 2) style="display:none;" @endif>Remove</button>
                                    </div>
                                @endfor
                            </div>

                            <button type="button" class="mt-3 bg-gray-500 text-white px-4 py-2 rounded text-sm" onclick="addOption()" id="addOptionBtn">+ Add Option</button>
                            
                            @error('options')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                            @error('correct_option')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Create Question</button>
                            <a href="{{ route('classes.quizzes.questions.index', [$class, $quiz]) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let optionCount = {{ count(old('options', ['', '', ''])) }};

        function toggleOptions() {
            const type = document.getElementById('type').value;
            const section = document.getElementById('multipleChoiceSection');
            
            if (type === 'multiple_choice') {
                section.classList.remove('hidden');
                // Set required attribute on options
                document.querySelectorAll('input[name="options[]"]').forEach(input => {
                    input.required = true;
                });
                document.querySelector('input[name="correct_option"]').required = true;
            } else {
                section.classList.add('hidden');
                // Remove required attribute
                document.querySelectorAll('input[name="options[]"]').forEach(input => {
                    input.required = false;
                });
            }
        }

        function addOption() {
            if (optionCount >= 4) {
                alert('Maximum 4 options allowed');
                return;
            }

            const container = document.getElementById('optionsContainer');
            const newOption = document.createElement('div');
            newOption.className = 'flex gap-2 items-center';
            newOption.id = 'option-' + optionCount;
            newOption.innerHTML = `
                <div class="flex-1">
                    <input type="text" name="options[]" placeholder="Option ${optionCount + 1}" class="w-full border border-gray-300 rounded-md shadow-sm px-3 py-2" required>
                </div>
                <div class="flex items-center gap-2">
                    <input type="radio" name="correct_option" value="${optionCount}" id="correct_${optionCount}" class="h-4 w-4" onchange="checkRadio(${optionCount})">
                    <label for="correct_${optionCount}" class="text-sm text-gray-600 whitespace-nowrap">Correct?</label>
                </div>
                <button type="button" class="text-red-500 hover:text-red-700" onclick="removeOption(${optionCount})" id="btn-remove-${optionCount}">Remove</button>
            `;
            container.appendChild(newOption);
            optionCount++;
            updateAddButton();
        }

        function removeOption(index) {
            const option = document.getElementById('option-' + index);
            if (option) {
                option.remove();
            }
            updateAddButton();
        }

        function updateAddButton() {
            const btn = document.getElementById('addOptionBtn');
            btn.style.display = optionCount >= 4 ? 'none' : 'block';
        }

        function checkRadio(index) {
            // This is just for tracking which option is marked as correct
            document.getElementById('correct_' + index).checked = true;
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleOptions();
            updateAddButton();
        });
    </script>
</x-app-layout>
