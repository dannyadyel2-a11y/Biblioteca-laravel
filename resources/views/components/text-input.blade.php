@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-dark-primary border-2 border-accent-cyan-dark text-text-primary placeholder-text-tertiary focus:border-accent-cyan focus:ring-4 focus:ring-accent-cyan focus:ring-opacity-30 rounded-lg shadow-sm transition-all duration-200']) }}>
