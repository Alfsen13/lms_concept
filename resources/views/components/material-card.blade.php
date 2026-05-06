@props(['material', 'showViewButton' => true])

<div class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg hover:border-blue-100 overflow-hidden group transition-all duration-300">
    <!-- Thumbnail -->
    <div class="h-40 bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center text-4xl group-hover:scale-105 transition-transform duration-300">
        📄
    </div>

    <!-- Content -->
    <div class="p-5">
        <!-- Type Badge -->
        <div class="flex items-center gap-2 mb-3">
            <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                {{ ucfirst($material->type ?? 'material') }}
            </span>
        </div>

        <!-- Title -->
        <h3 class="text-base font-bold text-gray-900 mb-2 line-clamp-2">{{ $material->title }}</h3>

        <!-- Description -->
        <p class="text-gray-600 text-sm mb-4 line-clamp-2">
            {{ $material->description ?? 'Materi pembelajaran interaktif' }}
        </p>

        <!-- Action Button -->
        @if($showViewButton)
            @auth
                <a href="{{ route('materials.show', $material->id) }}" class="block w-full px-4 py-2.5 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors duration-200 text-center font-semibold text-sm">
                    View Details
                </a>
            @else
                <button onclick="alert('Login untuk akses penuh ke materi pembelajaran.')" class="w-full px-4 py-2.5 rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 text-center font-semibold text-sm transition-colors duration-200">
                    View Details
                </button>
            @endauth
        @endif
    </div>
</div>
</div>
