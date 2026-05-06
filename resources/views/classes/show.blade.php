<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $class->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2>{{ $class->title }}</h2>
                    <p>{{ $class->description }}</p>
                    <p>Teacher: {{ $class->teacher->name }}</p>
                    <h3 class="mt-4">Enrolled Students:</h3>
                    <ul class="list-disc list-inside">
                        @forelse($class->students as $student)
                            <li>{{ $student->name }}</li>
                        @empty
                            <li>No students enrolled yet.</li>
                        @endforelse
                    </ul>
                    <a href="{{ route('classes.materials.index', $class) }}" class="bg-blue-500 text-white px-4 py-2 rounded mt-4 inline-block">View Materials</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>