<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">{{ __('Crear Nuevo Administrador') }}</h1>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">
            <form wire:submit="createAdmin" class="space-y-6">
                <!-- Nombre -->
                <div>
                    <label class="block text-sm font-medium text-zinc-900 dark:text-white mb-2">
                        {{ __('Nombre Completo') }}
                    </label>
                    <input 
                        type="text" 
                        wire:model="name"
                        class="w-full px-4 py-2 border border-zinc-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required
                    />
                    @error('name')
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-zinc-900 dark:text-white mb-2">
                        {{ __('Correo Electrónico') }}
                    </label>
                    <input 
                        type="email" 
                        wire:model="email"
                        class="w-full px-4 py-2 border border-zinc-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required
                    />
                    @error('email')
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div>
                    <label class="block text-sm font-medium text-zinc-900 dark:text-white mb-2">
                        {{ __('Contraseña') }}
                    </label>
                    <input 
                        type="password" 
                        wire:model="password"
                        class="w-full px-4 py-2 border border-zinc-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required
                    />
                    @error('password')
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirmar Contraseña -->
                <div>
                    <label class="block text-sm font-medium text-zinc-900 dark:text-white mb-2">
                        {{ __('Confirmar Contraseña') }}
                    </label>
                    <input 
                        type="password" 
                        wire:model="password_confirmation"
                        class="w-full px-4 py-2 border border-zinc-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required
                    />
                    @error('password_confirmation')
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Botones -->
                <div class="flex gap-3 pt-4">
                    <button 
                        type="submit"
                        class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition font-medium">
                        {{ __('Crear Administrador') }}
                    </button>
                    <a 
                        href="{{ route('admin.dashboard') }}"
                        class="flex-1 px-4 py-2 bg-zinc-300 dark:bg-zinc-700 hover:bg-zinc-400 dark:hover:bg-zinc-600 text-zinc-900 dark:text-white rounded-lg transition font-medium text-center">
                        {{ __('Cancelar') }}
                    </a>
                </div>
            </form>

            <!-- Mensaje de éxito -->
            @if(session()->has('success'))
                <div class="mt-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-900 dark:text-green-200 dark:border-green-700">
                    {{ session('success') }}
                </div>
            @endif
        </div>
    </div>
</div>
