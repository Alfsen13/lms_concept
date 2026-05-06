@props(['title', 'description', 'icon' => '📦'])

<div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-300 group cursor-pointer">
    <div class="w-14 h-14 bg-blue-50 rounded-lg flex items-center justify-center text-2xl mb-4 group-hover:bg-blue-100 group-hover:scale-105 transition-all duration-300">
        {{ $icon }}
    </div>
    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $title }}</h3>
    <p class="text-gray-600 text-sm leading-relaxed">
        {{ $description }}
    </p>
</div>
