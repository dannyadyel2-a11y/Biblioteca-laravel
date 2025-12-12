<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Registrar Nuevo Préstamo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('prestamos.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Usuario -->
                            <div>
                                <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Estudiante</label>
                                <select name="user_id" id="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" required>
                                    <option value="">Seleccione un estudiante</option>
                                    @foreach($usuarios as $usuario)
                                        <option value="{{ $usuario->id }}" {{ old('user_id') == $usuario->id ? 'selected' : '' }}>
                                            {{ $usuario->name }} ({{ $usuario->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Libro -->
                            <div>
                                <label for="libro_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Libro</label>
                                <select name="libro_id" id="libro_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" required>
                                    <option value="">Seleccione un libro</option>
                                    @foreach($libros as $libro)
                                        <option value="{{ $libro->id }}" {{ (old('libro_id') == $libro->id || request('libro_id') == $libro->id) ? 'selected' : '' }}>
                                            {{ $libro->titulo }} (Stock: {{ $libro->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Fecha Préstamo -->
                            <div>
                                <label for="fecha_prestamo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha de Préstamo</label>
                                <input type="date" name="fecha_prestamo" id="fecha_prestamo" value="{{ old('fecha_prestamo', date('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" required>
                            </div>

                            <!-- Fecha Devolución -->
                            <div>
                                <label for="fecha_devolucion" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha de Devolución Estimada</label>
                                <input type="date" name="fecha_devolucion" id="fecha_devolucion" value="{{ old('fecha_devolucion', date('Y-m-d', strtotime('+7 days'))) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" required>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('prestamos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Cancelar
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Registrar Préstamo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
