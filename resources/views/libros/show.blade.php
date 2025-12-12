<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detalles del Libro') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="md:flex md:space-x-8">
                        <!-- Portada -->
                        <div class="md:w-1/3 mb-6 md:mb-0">
                            @if($libro->portada)
                                <img src="{{ asset('storage/' . $libro->portada) }}" alt="{{ $libro->titulo }}" class="w-full rounded-lg shadow-lg">
                            @else
                                <div class="w-full h-96 bg-gray-200 flex items-center justify-center rounded-lg shadow-lg">
                                    <i class="fas fa-book text-6xl text-gray-400"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Detalles -->
                        <div class="md:w-2/3 space-y-4">
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $libro->titulo }}</h1>
                            
                            <div class="flex items-center space-x-4">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                    {{ $libro->categoria->nombre }}
                                </span>
                                <span class="text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-calendar-alt mr-1"></i> {{ $libro->anio }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 py-4 border-t border-b border-gray-200 dark:border-gray-700">
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Autor</p>
                                    <p class="font-semibold">{{ $libro->autor }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">ISBN</p>
                                    <p class="font-semibold">{{ $libro->isbn }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Stock Disponible</p>
                                    <p class="font-semibold {{ $libro->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $libro->stock }} ejemplares
                                    </p>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-semibold mb-2">Descripción</h3>
                                <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                    {{ $libro->descripcion ?: 'Sin descripción disponible.' }}
                                </p>
                            </div>

                            <div class="pt-6 flex space-x-3">
                                <a href="{{ route('libros.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    <i class="fas fa-arrow-left mr-2"></i>Volver
                                </a>
                                
                                @can('update', $libro)
                                    <a href="{{ route('libros.edit', $libro) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                        <i class="fas fa-edit mr-2"></i>Editar
                                    </a>
                                @endcan

                                @if($libro->stock > 0 && auth()->user()->role?->nombre === 'ADMIN')
                                    <a href="{{ route('prestamos.create', ['libro_id' => $libro->id]) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                        <i class="fas fa-hand-holding mr-2"></i>Prestar
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
