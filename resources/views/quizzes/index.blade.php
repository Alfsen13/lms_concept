<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Quizzes for ') . $class->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($class->teacher_id == auth()->id())
                <a href="{{ route('classes.quizzes.create', $class) }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Create Quiz</a>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @forelse($quizzes as $quiz)
                        <div class="border-b py-4">
                            <h3>{{ $quiz->title }}</h3>
                            <p>{{ $quiz->description }}</p>
                            <a href="{{ route('classes.quizzes.show', [$class, $quiz]) }}" class="text-blue-500">View</a>
                            @if($class->teacher_id == auth()->id())
                                <a href="{{ route('classes.quizzes.questions.index', [$class, $quiz]) }}" class="text-blue-500 ml-2">Manage Questions</a>
                                <a href="{{ route('classes.quizzes.edit', [$class, $quiz]) }}" class="text-blue-500 ml-2">Edit</a>
                                <form action="{{ route('classes.quizzes.destroy', [$class, $quiz]) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 ml-2" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p>No quizzes available.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>