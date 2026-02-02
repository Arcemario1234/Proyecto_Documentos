<div class="bg-background flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
    <div class="flex w-full max-w-sm flex-col gap-2">
        <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-medium mb-4" wire:navigate>
            <span class="flex h-auto w-auto items-center justify-center rounded-md">
                <x-app-logo-icon class="size-32 fill-current text-black dark:text-white" />
            </span>
        </a>
        <div class="flex flex-col gap-6">
            <div>
                <h2 class="text-2xl font-bold">Registrar Administrador</h2>
                <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-2">Ingrese sus datos a continuación para crear su cuenta de administrador</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form wire:submit="create" class="flex flex-col gap-6">
                <flux:input
                    wire:model="name"
                    label="Nombre"
                    type="text"
                    required
                    autofocus
                    placeholder="Nombre completo"
                />

                <flux:input
                    wire:model="email"
                    label="Correo Electrónico"
                    type="email"
                    required
                    placeholder="email@gmail.com"
                />

                <flux:input
                    wire:model="password"
                    label="Contraseña"
                    type="password"
                    required
                    placeholder="Contraseña"
                    viewable
                />

                <flux:input
                    wire:model="password_confirmation"
                    label="Confirmar Contraseña"
                    type="password"
                    required
                    placeholder="Confirmar contraseña"
                    viewable
                />

                <div class="flex items-center justify-end">
                    <flux:button type="submit" variant="primary" class="w-full">
                        Crear cuenta
                    </flux:button>
                </div>
            </form>

            <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
                <span>¿Ya tienes una cuenta?</span>
                <flux:link :href="route('login')" wire:navigate>Inicia sesión</flux:link>
            </div>
        </div>
    </div>
    @fluxScripts
</div>
