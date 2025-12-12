<x-guest-layout>
    <div class="mb-10">
        <h2 class="text-3xl font-bold text-text-primary text-center mb-2">Iniciar Sesión</h2>
        <p class="text-text-tertiary text-center text-sm">Accede a tu cuenta de biblioteca</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-accent-cyan mb-3">
                Correo Electrónico
            </label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                autofocus 
                autocomplete="username"
                class="input-dark w-full px-5 py-3.5 rounded-xl outline-none text-base font-medium"
                placeholder="tu@email.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-accent-cyan mb-3">
                Contraseña
            </label>
            <input 
                id="password" 
                type="password" 
                name="password" 
                required 
                autocomplete="current-password"
                class="input-dark w-full px-5 py-3.5 rounded-xl outline-none text-base font-medium"
                placeholder="••••••••"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between pt-2">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    name="remember"
                    class="w-4 h-4 text-accent-cyan border-accent-cyan-dark bg-dark-primary rounded focus:ring-accent-cyan focus:ring-2 cursor-pointer"
                />
                <span class="ml-3 text-sm text-text-secondary group-hover:text-text-primary transition-colors font-medium">
                    Recordarme
                </span>
            </label>

            @if (Route::has('password.request'))
                <a 
                    href="{{ route('password.request') }}" 
                    class="link-glow text-sm font-semibold"
                >
                    ¿Olvidaste tu contraseña?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-4">
            <button 
                type="submit" 
                class="btn-gradient w-full py-4 px-6 text-white font-bold text-base rounded-xl focus:outline-none focus:ring-4 focus:ring-accent-cyan focus:ring-opacity-50 shadow-dark-lg"
            >
                INICIAR SESIÓN
            </button>
        </div>
    </form>

    <!-- Additional Links -->
    <div class="mt-8 pt-6 border-t border-gray-700 text-center">
        <p class="text-sm text-text-tertiary">
            ¿No tienes una cuenta? 
            <a href="#" class="link-glow font-semibold ml-1">
                Contacta al administrador
            </a>
        </p>
    </div>
</x-guest-layout>

