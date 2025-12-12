<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Biblioteca</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2306B6D4'%3E%3Cpath d='M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z'/%3E%3C/svg%3E">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased" style="font-family: 'Inter', sans-serif;" x-data="{ 
        sidebarOpen: false,
        isDesktop: window.innerWidth >= 1024,
        init() {
            this.checkScreenSize();
            window.addEventListener('resize', () => this.checkScreenSize());
        },
        checkScreenSize() {
            this.isDesktop = window.innerWidth >= 1024;
        }
    }">
    <div class="min-h-screen bg-dark-primary dark:bg-dark-primary bg-light-secondary flex">

        <!-- Overlay para móvil -->
        <div x-show="sidebarOpen && !isDesktop" @click="sidebarOpen = false"
            x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/70 z-40 lg:hidden">
        </div>

        <!-- Sidebar -->
        <aside
            class="w-64 bg-dark-secondary dark:bg-dark-secondary bg-gray-100 border-r-2 border-accent-cyan-dark dark:border-accent-cyan-dark border-gray-300 fixed inset-y-0 left-0 z-50 transform transition-transform duration-300 ease-in-out lg:transform-none lg:translate-x-0 shadow-glow-cyan dark:shadow-glow-cyan shadow-lg"
            :class="{ '-translate-x-full': !sidebarOpen && !isDesktop, 'translate-x-0': sidebarOpen || isDesktop }"
            x-show="sidebarOpen || isDesktop">

            <!-- Contenido de la sidebar -->
            <div class="w-64 h-screen flex flex-col bg-dark-secondary dark:bg-dark-secondary bg-gray-100">
                <!-- Header -->
                <div
                    class="p-6 flex items-center justify-between border-b-2 border-accent-cyan-dark dark:border-accent-cyan-dark border-gray-300 flex-shrink-0">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center space-x-3 text-xl font-black text-text-primary dark:text-text-primary text-light-text-primary">
                        <i class="fas fa-book-reader text-accent-cyan"
                            style="filter: drop-shadow(0 0 8px rgba(6, 182, 212, 0.6));"></i>
                        <span
                            class="bg-gradient-to-r from-accent-cyan to-accent-blue bg-clip-text text-transparent">BIBLIOTECA</span>
                    </a>
                </div>

                <!-- Navigation Links (con scroll) -->
                <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                        <i class="fas fa-tachometer-alt w-6"></i>
                        <span>Dashboard</span>
                    </x-nav-link>

                    <x-nav-link :href="route('libros.index')" :active="request()->routeIs('libros.*')"
                        class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                        <i class="fas fa-book w-6"></i>
                        <span>Libros</span>
                    </x-nav-link>

                    <x-nav-link :href="route('prestamos.index')" :active="request()->routeIs('prestamos.*')"
                        class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                        <i class="fas fa-hand-holding w-6"></i>
                        <span>Préstamos</span>
                    </x-nav-link>

                    @if(auth()->user()->role?->nombre === 'ADMIN')
                        <div class="pt-4 pb-2 px-4 text-xs font-bold text-accent-cyan uppercase tracking-widest">
                            ADMINISTRACIÓN
                        </div>

                        <x-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.*')"
                            class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                            <i class="fas fa-users w-6"></i>
                            <span>Usuarios</span>
                        </x-nav-link>
                    @endif

                    @if(in_array(auth()->user()->role?->nombre, ['ADMIN', 'BIBLIOTECARIO']))
                        <x-nav-link :href="route('solicitudes.index')" :active="request()->routeIs('solicitudes.*')"
                            class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                            <i class="fas fa-clipboard-list w-6"></i>
                            <span>Solicitudes</span>
                            @php
                                $pendientesCount = \App\Models\Prestamo::where('estado', 'pendiente')->count();
                            @endphp
                            @if($pendientesCount > 0)
                                <span
                                    class="ml-auto bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                                    {{ $pendientesCount }}
                                </span>
                            @endif
                        </x-nav-link>

                        <x-nav-link :href="route('reportes.index')" :active="request()->routeIs('reportes.*')"
                            class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                            <i class="fas fa-chart-bar w-6"></i>
                            <span>Reportes</span>
                        </x-nav-link>
                    @endif
                </nav>

                <!-- User Section (fija al fondo) -->
                <div
                    class="border-t-2 border-accent-cyan-dark dark:border-accent-cyan-dark border-gray-300 flex-shrink-0 bg-dark-primary dark:bg-dark-primary bg-gray-200">
                    <div class="p-4">
                        <div class="flex items-center space-x-3 mb-3">
                            <div class="flex-shrink-0">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-accent-cyan to-accent-magenta flex items-center justify-center shadow-glow-cyan">
                                    <span
                                        class="text-white font-black text-lg">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p
                                    class="text-sm font-bold text-text-primary dark:text-text-primary text-gray-900 truncate">
                                    {{ Auth::user()->name }}
                                </p>
                                <p class="text-xs text-accent-cyan truncate font-semibold">
                                    {{ Auth::user()->role?->nombre }}
                                </p>
                            </div>
                        </div>

                        <!-- User Actions -->
                        <div class="space-y-2">
                            <a href="{{ route('profile.edit') }}"
                                class="flex items-center space-x-3 px-3 py-2.5 text-sm text-text-secondary hover:text-text-primary hover:bg-dark-tertiary rounded-lg transition-all font-medium">
                                <i class="fas fa-user-circle w-5 text-accent-cyan"></i>
                                <span>Perfil</span>
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center space-x-3 px-3 py-2.5 text-sm text-accent-red hover:text-accent-red-light hover:bg-accent-red/10 rounded-lg transition-all font-medium">
                                    <i class="fas fa-sign-out-alt w-5"></i>
                                    <span>Cerrar Sesión</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col lg:ml-64">
            <!-- Page Heading -->
            @isset($header)
                <header
                    class="sticky top-0 z-30 bg-dark-secondary dark:bg-dark-secondary bg-white border-b-2 border-accent-cyan-dark dark:border-accent-cyan-dark border-light-border shadow-dark-lg">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center gap-4">
                        <!-- Toggle button (solo móvil) -->
                        <button @click="sidebarOpen = !sidebarOpen"
                            class="lg:hidden p-2 rounded-lg hover:bg-dark-tertiary dark:hover:bg-dark-tertiary hover:bg-light-tertiary transition-colors">
                            <svg class="w-6 h-6 text-accent-cyan" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>

                        <!-- Header content -->
                        <div class="flex-1">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1 p-6 bg-dark-primary dark:bg-dark-primary bg-light-secondary">
                @if(session('success'))
                    <div class="bg-success/20 border-2 border-success text-success-medium px-5 py-4 rounded-lg relative mb-4 shadow-glow-cyan"
                        role="alert">
                        <span class="block sm:inline font-semibold">{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-danger/20 border-2 border-danger text-danger-medium px-5 py-4 rounded-lg relative mb-4 shadow-glow-red"
                        role="alert">
                        <span class="block sm:inline font-semibold">{{ session('error') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div
                        class="bg-danger/20 border-2 border-danger text-danger-medium px-5 py-4 rounded-lg relative mb-4 shadow-glow-red">
                        <ul class="font-semibold">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>