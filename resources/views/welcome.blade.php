<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biblioteca</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2306B6D4'%3E%3Cpath d='M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z'/%3E%3C/svg%3E">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-4xl w-full">
        <!-- Main Welcome Card -->
        <div class="bg-slate-800/50 backdrop-blur-lg rounded-2xl shadow-2xl border border-slate-700/50 overflow-hidden">
            <div class="p-8 md:p-12 lg:p-16">
                <!-- Logo Section -->
                <div class="flex justify-center mb-8">
                    <div
                        class="bg-gradient-to-br from-cyan-500 to-blue-600 p-6 rounded-2xl shadow-lg transform hover:scale-105 transition-transform duration-300">
                        <img src="{{ asset('images/library-logo.png') }}" alt="Logo Biblioteca"
                            class="w-24 h-24 md:w-32 md:h-32 object-contain">
                    </div>
                </div>

                <!-- Title Section -->
                <div class="text-center mb-8">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 tracking-tight">
                        Biblioteca Digital
                    </h1>
                    <h2 class="text-2xl md:text-3xl font-semibold text-cyan-400 mb-6">
                        Instituto Público Pedro P. Díaz
                    </h2>
                    <div class="max-w-2xl mx-auto">
                        <p class="text-lg md:text-xl text-slate-300 leading-relaxed">
                            Bienvenido al sistema de gestión bibliotecaria. Accede a nuestro catálogo digital,
                            solicita préstamos de libros y gestiona tus recursos educativos de manera eficiente.
                        </p>
                    </div>
                </div>

                <!-- Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <div
                        class="bg-slate-700/30 rounded-xl p-6 border border-slate-600/30 hover:border-cyan-500/50 transition-all duration-300">
                        <div class="text-cyan-400 mb-3">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-white font-semibold text-lg mb-2">Catálogo Digital</h3>
                        <p class="text-slate-400 text-sm">Explora nuestra amplia colección de libros disponibles</p>
                    </div>

                    <div
                        class="bg-slate-700/30 rounded-xl p-6 border border-slate-600/30 hover:border-cyan-500/50 transition-all duration-300">
                        <div class="text-cyan-400 mb-3">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-white font-semibold text-lg mb-2">Préstamos Fáciles</h3>
                        <p class="text-slate-400 text-sm">Solicita y gestiona tus préstamos en línea</p>
                    </div>

                    <div
                        class="bg-slate-700/30 rounded-xl p-6 border border-slate-600/30 hover:border-cyan-500/50 transition-all duration-300">
                        <div class="text-cyan-400 mb-3">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-white font-semibold text-lg mb-2">Disponibilidad 24/7</h3>
                        <p class="text-slate-400 text-sm">Accede al sistema en cualquier momento</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="{{ route('register') }}"
                        class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-cyan-500/50 hover:scale-105 transform transition-all duration-300 text-center text-lg">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                </path>
                            </svg>
                            Registrarse
                        </span>
                    </a>

                    <a href="{{ route('login') }}"
                        class="w-full sm:w-auto px-8 py-4 bg-slate-700 text-white font-semibold rounded-xl shadow-lg hover:bg-slate-600 hover:shadow-slate-500/50 hover:scale-105 transform transition-all duration-300 text-center text-lg border border-slate-600">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Ingresar
                        </span>
                    </a>
                </div>

                <!-- Footer Info -->
                <div class="mt-10 pt-8 border-t border-slate-700/50 text-center">
                    <p class="text-slate-400 text-sm">
                        ¿Necesitas ayuda? Contacta con la administración de la biblioteca
                    </p>
                </div>
            </div>
        </div>

        <!-- Bottom Credits -->
        <div class="text-center mt-6">
            <p class="text-slate-500 text-sm">
                © {{ date('Y') }} Instituto Público Pedro P. Díaz - Sistema de Biblioteca Digital
            </p>
        </div>
    </div>
</body>

</html>