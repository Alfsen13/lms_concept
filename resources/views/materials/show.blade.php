<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $material->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2>{{ $material->title }}</h2>
                    <p>Type: {{ $material->type }}</p>
                    <p>Access: {{ $material->access_level }}</p>
                    <div class="mt-4">
                        @if($material->type == 'text')
                            <p>{{ $material->content }}</p>
                        @elseif($material->type == 'video')
                            <video controls class="w-full">
                                <source src="{{ $material->content }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @elseif($material->type == 'pdf')
                            <iframe src="{{ $material->content }}" width="100%" height="600px" class="border"></iframe>
                        @else
                            <div>{{ $material->content }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>