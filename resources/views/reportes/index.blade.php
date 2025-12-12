<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Reportes del Sistema') }}
            </h2>
            <a href="{{ route('reportes.exportar') }}" class="bg-red-600 hover:bg-red-800 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-file-pdf mr-2"></i>Exportar a PDF
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Libros más prestados -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4 border-b pb-2">Libros Más Prestados</h3>
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th class="text-left py-2">Libro</th>
                                    <th class="text-right py-2">Total Préstamos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($librosMasPrestados as $item)
                                    <tr class="border-t border-gray-100 dark:border-gray-700">
                                        <td class="py-2">{{ $item->libro->titulo }}</td>
                                        <td class="text-right py-2 font-bold">{{ $item->total }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Usuarios más activos -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4 border-b pb-2">Usuarios Más Activos</h3>
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th class="text-left py-2">Usuario</th>
                                    <th class="text-right py-2">Préstamos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($usuariosMasActivos as $item)
                                    <tr class="border-t border-gray-100 dark:border-gray-700">
                                        <td class="py-2">{{ $item->user->name }}</td>
                                        <td class="text-right py-2 font-bold">{{ $item->total }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Préstamos Activos -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4 border-b pb-2">Préstamos Activos</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th class="px-4 py-2 text-left">Libro</th>
                                    <th class="px-4 py-2 text-left">Usuario</th>
                                    <th class="px-4 py-2 text-left">Fecha Préstamo</th>
                                    <th class="px-4 py-2 text-left">Fecha Devolución</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prestamosActivos as $prestamo)
                                    <tr class="border-t border-gray-100 dark:border-gray-700">
                                        <td class="px-4 py-2">{{ $prestamo->libro->titulo }}</td>
                                        <td class="px-4 py-2">{{ $prestamo->user->name }}</td>
                                        <td class="px-4 py-2">{{ $prestamo->fecha_prestamo->format('d/m/Y') }}</td>
                                        <td class="px-4 py-2">{{ $prestamo->fecha_devolucion->format('d/m/Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Préstamos Retrasados -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-red-500">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4 border-b pb-2 text-red-600">Préstamos Retrasados</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-red-50 dark:bg-red-900/20">
                                    <th class="px-4 py-2 text-left">Libro</th>
                                    <th class="px-4 py-2 text-left">Usuario</th>
                                    <th class="px-4 py-2 text-left">Fecha Devolución</th>
                                    <th class="px-4 py-2 text-left">Días de Retraso</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prestamosRetrasados as $prestamo)
                                    <tr class="border-t border-gray-100 dark:border-gray-700">
                                        <td class="px-4 py-2">{{ $prestamo->libro->titulo }}</td>
                                        <td class="px-4 py-2">{{ $prestamo->user->name }}</td>
                                        <td class="px-4 py-2">{{ $prestamo->fecha_devolucion->format('d/m/Y') }}</td>
                                        <td class="px-4 py-2 text-red-600 font-bold">
                                            {{ now()->diffInDays($prestamo->fecha_devolucion) }} días
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
