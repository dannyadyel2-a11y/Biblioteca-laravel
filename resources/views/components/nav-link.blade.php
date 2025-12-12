@props(['active'])

@php
    $classes = ($active ?? false)
        ? 'flex items-center px-4 py-3 bg-dark-tertiary dark:bg-dark-tertiary bg-gray-200 border-l-4 border-accent-cyan text-text-primary dark:text-text-primary text-gray-900 font-semibold rounded-lg shadow-glow-cyan dark:shadow-glow-cyan shadow-md transition-all duration-200'
        : 'flex items-center px-4 py-3 border-l-4 border-transparent text-text-secondary dark:text-text-secondary text-gray-600 hover:text-text-primary dark:hover:text-text-primary hover:text-gray-900 hover:bg-dark-tertiary dark:hover:bg-dark-tertiary hover:bg-gray-200 hover:border-accent-cyan-dark rounded-lg transition-all duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>