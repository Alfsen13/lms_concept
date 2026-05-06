@props(['title', 'subtitle' => null])

<div class="mb-12">
    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $title }}</h2>
    @if($subtitle)
        <p class="text-lg text-gray-600 max-w-2xl">{{ $subtitle }}</p>
    @endif
</div>
