<?php

use Livewire\Component;

new class extends Component {
    public $documents;

    public function mount()
    {
        $this->documents = [
            ['name' => 'ISO 9001', 'version' => '2025', 'category' => 'Calidad', 'icon' => 'mdi:certificate'],
            ['name' => 'ISO 14001', 'version' => '2025', 'category' => 'Medio ambiente', 'icon' => 'mdi:leaf'],
            ['name' => 'ISO 45001', 'version' => '2025', 'category' => 'Seguridad', 'icon' => 'mdi:shield-account'],
        ];
    }
}; ?>

<div class="min-h-screen bg-neutral-50 dark:bg-neutral-950 text-neutral-900 dark:text-neutral-100 font-sans antialiased">
    <nav class="sticky top-0 z-50 w-full border-b border-neutral-200 dark:border-neutral-800 bg-white/90 dark:bg-neutral-950/90 backdrop-blur-xl">
        <div class="w-full px-4 sm:px-6 lg:px-10">
            <div class="flex justify-between items-center h-28"> <div class="flex items-center">
                    <a href="/" wire:navigate class="block transition-transform hover:scale-105">
                        <x-app-logo-icon style="width: 100px !important; height: auto !important; display: block; margin-left: 0;" />
                    </a>
                </div>

                <div class="flex items-center gap-6"> @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-bold rounded-xl text-white bg-blue-600 hover:bg-blue-700 transition shadow-lg" wire:navigate>
                                Ir al Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-base font-semibold text-neutral-600 dark:text-neutral-400 hover:text-black dark:hover:text-white transition" wire:navigate>
                                Iniciar sesión
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-3.5 border border-transparent text-base font-bold rounded-2xl text-white bg-black dark:bg-white dark:text-black hover:opacity-90 transition shadow-xl" wire:navigate>
                                    Registrarse
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>

            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <header class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-neutral-900 dark:text-white mb-6 leading-tight">
                Acceso Digital a Normas <span class="text-blue-600">ISO</span>
            </h1>
            <p class="text-lg text-neutral-600 dark:text-neutral-400">
                Gestione y visualice estándares internacionales con seguridad y rapidez.
            </p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-16 text-center">
            <div class="p-6 bg-white dark:bg-neutral-900 rounded-2xl border border-neutral-100 dark:border-neutral-800 shadow-sm">
                <iconify-icon icon="mdi:shield-check" class="text-3xl text-green-600 mb-2"></iconify-icon>
                <p class="font-semibold text-sm">Seguridad Total</p>
            </div>
            <div class="p-6 bg-white dark:bg-neutral-900 rounded-2xl border border-neutral-100 dark:border-neutral-800 shadow-sm">
                <iconify-icon icon="mdi:refresh" class="text-3xl text-blue-600 mb-2"></iconify-icon>
                <p class="font-semibold text-sm">Actualizado 2025</p>
            </div>
            <div class="p-6 bg-white dark:bg-neutral-900 rounded-2xl border border-neutral-100 dark:border-neutral-800 shadow-sm">
                <iconify-icon icon="mdi:eye-outline" class="text-3xl text-purple-600 mb-2"></iconify-icon>
                <p class="font-semibold text-sm">Vista Previa</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($documents as $doc)
                <div class="group bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 p-6 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300">
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-4 bg-neutral-50 dark:bg-neutral-800 rounded-2xl text-neutral-700 dark:text-neutral-300 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <iconify-icon icon="{{ $doc['icon'] }}" class="text-3xl"></iconify-icon>
                        </div>
                        <span class="text-red-500 bg-red-50 dark:bg-red-900/20 px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1">
                            <iconify-icon icon="mdi:lock"></iconify-icon> Protegido
                        </span>
                    </div>

                    <h3 class="text-xl font-bold mb-1">{{ $doc['name'] }}</h3>
                    <p class="text-sm text-neutral-500 mb-4">{{ $doc['category'] }} • v.{{ $doc['version'] }}</p>

                    <button class="w-full py-3 bg-neutral-100 dark:bg-neutral-800 text-neutral-900 dark:text-white rounded-xl text-sm font-bold hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-all">
                        Ver Detalles
                    </button>
                </div>
            @endforeach
        </div>
    </main>
    <footer class="w-full py-10 border-t border-neutral-200 dark:border-neutral-800 text-center">
        <div class="flex flex-col items-center gap-4">
            <div class="flex flex-wrap justify-center gap-6 text-sm font-medium text-neutral-500 dark:text-neutral-400">
                <a href="#" class="hover:text-blue-600 transition-colors">Términos</a>
                <span class="hidden sm:inline text-neutral-300 dark:text-neutral-700">|</span>
                <a href="#" class="hover:text-blue-600 transition-colors">Política de privacidad</a>
                <span class="hidden sm:inline text-neutral-300 dark:text-neutral-700">|</span>
                <a href="#" class="hover:text-blue-600 transition-colors">Contacto</a>
            </div>
            <p class="text-xs text-neutral-400 dark:text-neutral-600">
                &copy; {{ date('Y') }} UPDS. Todos los derechos reservados.
            </p>
        </div>
    </footer>
</div>