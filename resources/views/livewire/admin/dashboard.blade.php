<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">{{ __('Panel de Administración') }}</h1>
            <p class="text-zinc-600 dark:text-zinc-400 mt-2">{{ __('Bienvenido al panel administrativo') }}</p>
        </div>

        <!-- Indicadores -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Usuarios Activos -->
            <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-zinc-600 dark:text-zinc-400 text-sm">{{ __('Usuarios Activos') }}</p>
                        <p class="text-3xl font-bold text-zinc-900 dark:text-white mt-2">{{ $activeUsers }}</p>
                    </div>
                    <div class="bg-blue-100 dark:bg-blue-900 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Documentos Vendidos -->
            <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-zinc-600 dark:text-zinc-400 text-sm">{{ __('Documentos Vendidos') }}</p>
                        <p class="text-3xl font-bold text-zinc-900 dark:text-white mt-2">{{ $totalDocumentsSold }}</p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pagos Pendientes -->
            <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-zinc-600 dark:text-zinc-400 text-sm">{{ __('Pagos Pendientes') }}</p>
                        <p class="text-3xl font-bold text-zinc-900 dark:text-white mt-2">{{ $pendingPayments }}</p>
                    </div>
                    <div class="bg-yellow-100 dark:bg-yellow-900 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Accesos Totales -->
            <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-zinc-600 dark:text-zinc-400 text-sm">{{ __('Accesos Totales') }}</p>
                        <p class="text-3xl font-bold text-zinc-900 dark:text-white mt-2">{{ $totalAccess }}</p>
                    </div>
                    <div class="bg-purple-100 dark:bg-purple-900 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Acceso a Secciones -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Gestión de Usuarios -->
            <a href="{{ route('admin.users') }}" class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-2">{{ __('Gestión de Usuarios') }}</h3>
                <p class="text-zinc-600 dark:text-zinc-400 mb-4">{{ __('Administrar usuarios y sus permisos') }}</p>
                <div class="flex items-center text-blue-600 dark:text-blue-400">
                    {{ __('Ir a Usuarios') }}
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>

            <!-- Verificación de Pagos -->
            <a href="{{ route('admin.payments') }}" class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-2">{{ __('Verificación de Pagos') }}</h3>
                <p class="text-zinc-600 dark:text-zinc-400 mb-4">{{ __('Revisar y aprobar pagos') }}</p>
                <div class="flex items-center text-green-600 dark:text-green-400">
                    {{ __('Ir a Pagos') }}
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>

            <!-- Gestión de Accesos -->
            <a href="{{ route('admin.access') }}" class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-2">{{ __('Gestión de Accesos') }}</h3>
                <p class="text-zinc-600 dark:text-zinc-400 mb-4">{{ __('Controlar acceso a documentos') }}</p>
                <div class="flex items-center text-purple-600 dark:text-purple-400">
                    {{ __('Ir a Accesos') }}
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
        </div>
    </div>
</div>
