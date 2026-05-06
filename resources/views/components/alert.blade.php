@props(['type' => 'info', 'dismissible' => false])

@php
    $classes = match($type) {
        'success' => 'bg-green-50 border-green-200 text-green-800',
        'error' => 'bg-red-50 border-red-200 text-red-800',
        'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-800',
        default => 'bg-blue-50 border-blue-200 text-blue-800',
    };

    $icon = match($type) {
        'success' => '✓',
        'error' => '✕',
        'warning' => '!',
        default => 'ℹ',
    };
@endphp

<div class="rounded-lg border p-4 {{ $classes }} flex items-start gap-4" role="alert">
    <span class="text-lg font-bold flex-shrink-0">{{ $icon }}</span>
    <div class="flex-1">
        {{ $slot }}
    </div>
    @if($dismissible)
        <button class="flex-shrink-0 opacity-70 hover:opacity-100 transition-opacity" onclick="this.parentElement.remove()">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
    @endif
</div>
