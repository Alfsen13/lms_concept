@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full border-gray-300 focus:border-blue-400 focus:ring-2 focus:ring-blue-400 focus:ring-offset-0 rounded-lg shadow-sm transition-all duration-200 text-gray-900 placeholder-gray-400']) }}>
