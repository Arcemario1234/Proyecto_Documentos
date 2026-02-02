<x-layouts::auth>
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Inicia sesión en tu Cuenta')" :description="__('Ingrese su correo electrónico y contraseña a continuación para iniciar sesión')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <!-- Error Message -->
        @if ($errors->any())
            <div class="rounded-lg bg-red-50 p-4 dark:bg-red-950">
                <flux:text size="sm" class="text-red-900 dark:text-red-200">
                    {{ $errors->first() }}
                </flux:text>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Correo Electronico')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@gmail.com"
                :error="$errors->has('email')"
            />
            @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Contraseña')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Contraseña')"
                    viewable
                    :error="$errors->has('password')"
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-sm end-0" :href="route('password.request')" wire:navigate>
                        {{ __('Olvidaste tu Contraseña?') }}
                    </flux:link>
                @endif
            </div>
            @error('password')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror

            <!-- Remember Me -->
            <flux:checkbox name="remember" :label="__('Recordar')" :checked="old('remember')" />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                    {{ __('Iniciar Sesion') }}
                </flux:button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
                <span>{{ __('¿No tienes una cuenta?') }}</span>
                <flux:link :href="route('register')" wire:navigate>{{ __('Registrate') }}</flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>
