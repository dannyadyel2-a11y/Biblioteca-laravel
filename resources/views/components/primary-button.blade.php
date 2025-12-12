<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-3 bg-gradient-to-r from-accent-cyan via-accent-blue to-accent-magenta border border-transparent rounded-lg font-bold text-sm text-white uppercase tracking-wide hover:shadow-glow-cyan focus:shadow-glow-magenta active:scale-95 focus:outline-none focus:ring-4 focus:ring-accent-cyan focus:ring-opacity-50 transition-all duration-300 ease-in-out']) }}>
    {{ $slot }}
</button>
