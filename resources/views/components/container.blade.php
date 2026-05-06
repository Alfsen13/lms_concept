@props(['py' => '12', 'px' => '6'])

@php
    $pyClass = match($py) {
        '6' => 'py-6',
        '8' => 'py-8',
        '12' => 'py-12',
        '20' => 'py-20',
        '28' => 'py-28',
        default => 'py-12',
    };

    $pxClass = match($px) {
        '4' => 'px-4',
        '6' => 'px-6',
        '8' => 'px-8',
        default => 'px-6',
    };
@endphp

<div class="max-w-7xl mx-auto {{ $pyClass }} {{ $pxClass }}">
    {{ $slot }}
</div>
