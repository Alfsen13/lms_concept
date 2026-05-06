@props(['type' => 'primary'])

@php
    $classes = match($type) {
        'success' => 'bg-green-100 text-green-700',
        'warning' => 'bg-yellow-100 text-yellow-700',
        'danger' => 'bg-red-100 text-red-700',
        'secondary' => 'bg-gray-100 text-gray-700',
        default => 'bg-blue-100 text-blue-700',
    };
@endphp

<span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $classes }}">
    {{ $slot }}
</span>
