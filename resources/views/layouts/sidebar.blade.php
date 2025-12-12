<!-- Sidebar -->
<aside class="w-64 bg-white dark:bg-gray-800 border-r border-gray-100 dark:border-gray-700 lg:block"
       :class="{ 'hidden': !sidebarOpen }"
       x-show="sidebarOpen || window.innerWidth >= 1024">
    
    <!-- Contenido fijo de la sidebar -->
    <div class="fixed w-64 h-screen flex flex-col bg-white dark:bg-gray-800 border-r border-gray-100 dark:border-gray-700 z-40">
        
        <!-- Header con botón cerrar (solo móvil) -->
        <div class="p-6 flex items-center justify-between border-b border-gray-100 dark:border-gray-700 flex-shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 text-xl font-bold text-gray-800 dark:text-white">
                <i class="fas fa-book-reader text-indigo-600"></i>
                <span>Biblioteca</span>
            </a>
            <button @click="sidebarOpen = false" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors lg:hidden">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Navigation Links (con scroll) -->
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                <i class="fas fa-tachometer-alt w-6"></i>
                <span>Dashboard</span>
            </x-nav-link>

            <x-nav-link :href="route('libros.index')" :active="request()->routeIs('libros.*')" class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                <i class="fas fa-book w-6"></i>
                <span>Libros</span>
            </x-nav-link>

            <x-nav-link :href="route('prestamos.index')" :active="request()->routeIs('prestamos.*')" class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                <i class="fas fa-hand-holding w-6"></i>
                <span>Préstamos</span>
            </x-nav-link>

            @if(auth()->user()->role?->nombre === 'ADMIN')
                <div class="pt-4 pb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    Administración
                </div>

                <x-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.*')" class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                    <i class="fas fa-users w-6"></i>
                    <span>Usuarios</span>
                </x-nav-link>
            @endif

            @if(in_array(auth()->user()->role?->nombre, ['ADMIN', 'BIBLIOTECARIO']))
                <x-nav-link :href="route('solicitudes.index')" :active="request()->routeIs('solicitudes.*')" class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                    <i class="fas fa-clipboard-list w-6"></i>
                    <span>Solicitudes</span>
                    @php
                        $pendientesCount = \App\Models\Prestamo::where('estado', 'pendiente')->count();
                    @endphp
                    @if($pendientesCount > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                            {{ $pendientesCount }}
                        </span>
                    @endif
                </x-nav-link>
                
                <x-nav-link :href="route('reportes.index')" :active="request()->routeIs('reportes.*')" class="w-full flex items-center space-x-2 px-4 py-2 rounded-lg">
                    <i class="fas fa-chart-bar w-6"></i>
                    <span>Reportes</span>
                </x-nav-link>
            @endif
        </nav>
        
        <!-- User Section (fija al fondo) -->
        <div class="border-t border-gray-100 dark:border-gray-700 flex-shrink-0">
            <div class="p-4">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center">
                            <span class="text-white font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                            {{ Auth::user()->role?->nombre }}
                        </p>
                    </div>
                </div>
                
                <!-- User Actions -->
                <div class="space-y-1">
                    <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2 px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-user-circle w-5"></i>
                        <span>Perfil</span>
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-2 px-3 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                            <i class="fas fa-sign-out-alt w-5"></i>
                            <span>Cerrar Sesión</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</aside>
