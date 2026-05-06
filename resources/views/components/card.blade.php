@props(['title', 'subtitle' => null, 'action' => null])

<div class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-blue-100 overflow-hidden transition-all duration-300">
    <div class="p-6">
        @if($title)
            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $title }}</h3>
        @endif
        
        @if($subtitle)
            <p class="text-sm text-gray-600 mb-4">{{ $subtitle }}</p>
        @endif

        <div class="text-gray-700">
            {{ $slot }}
        </div>

        @if($action)
            <div class="mt-6 pt-6 border-t border-gray-100">
                {{ $action }}
            </div>
        @endif
    </div>
</div>
