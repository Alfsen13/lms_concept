<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Videos for ') . $class->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($class->teacher_id == auth()->id())
                <a href="{{ route('classes.videos.create', $class) }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Upload Video</a>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @forelse($videos as $video)
                        <div class="border-b py-4">
                            <h3 class="text-lg font-semibold">{{ $video->title }}</h3>
                            <p class="text-sm text-gray-600">{{ $video->description }}</p>
                            <a href="{{ route('classes.videos.show', [$class, $video]) }}" class="text-blue-500">View</a>
                        </div>
                    @empty
                        <p>No videos uploaded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
