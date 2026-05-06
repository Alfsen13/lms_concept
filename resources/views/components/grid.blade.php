@props(['cols' => '3', 'gap' => '8'])

@php
    $gridClass = match($cols) {
        '1' => 'grid-cols-1',
        '2' => 'md:grid-cols-2',
        '3' => 'md:grid-cols-2 lg:grid-cols-3',
        '4' => 'md:grid-cols-2 lg:grid-cols-4',
        default => 'md:grid-cols-2 lg:grid-cols-3',
    };

    $gapClass = match($gap) {
        '4' => 'gap-4',
        '6' => 'gap-6',
        '8' => 'gap-8',
        '12' => 'gap-12',
        default => 'gap-8',
    };
@endphp

<div class="grid {{ $gridClass }} {{ $gapClass }}">
    {{ $slot }}
</div>
