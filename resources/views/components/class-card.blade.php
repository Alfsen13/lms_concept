@props(['class' => null, 'instructor' => null, 'description' => null])

<div class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg hover:border-blue-100 overflow-hidden group transition-all duration-300">
    <!-- Header -->
    <div class="h-40 bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center text-4xl group-hover:scale-105 transition-transform duration-300">
        🎓
    </div>

    <!-- Content -->
    <div class="p-5">
        @if($class)
            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ $class->name ?? $class }}</h3>
            
            @if($instructor || $class->teacher)
                <p class="text-sm text-gray-600 mb-3">
                    <span class="font-semibold">Instructor:</span> {{ $instructor ?? $class->teacher->name ?? 'N/A' }}
                </p>
            @endif

            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                {{ $description ?? $class->description ?? 'Interactive learning class' }}
            </p>

            @auth
                <a href="{{ route('classes.show', $class->id) }}" class="block w-full px-4 py-2.5 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors duration-200 text-center font-semibold text-sm">
                    View Class
                </a>
            @else
                <a href="{{ route('login') }}" class="block w-full px-4 py-2.5 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors duration-200 text-center font-semibold text-sm">
                    Login to View
                </a>
            @endauth
        @else
            {{ $slot }}
        @endif
    </div>
</div>
