<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">{{ __('Gestión de Accesos') }}</h1>
        </div>

        <!-- Tabla de Accesos -->
        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-zinc-50 dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Usuario') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Documento') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Fecha de Compra') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Estado del Acceso') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse($accesses as $access)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800">
                                <td class="px-6 py-4 text-sm text-zinc-900 dark:text-white">{{ $access->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-zinc-600 dark:text-zinc-400">{{ $access->document->name }}</td>
                                <td class="px-6 py-4 text-sm text-zinc-600 dark:text-zinc-400">{{ $access->approved_at?->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if($access->status === 'approved')
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                            {{ __('Activo') }}
                                        </span>
                                    @elseif($access->status === 'revoked')
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200">
                                            {{ __('Revocado') }}
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200">
                                            {{ __(ucfirst($access->status)) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($access->status === 'approved')
                                        <button 
                                            wire:click="revokeAccess({{ $access->id }})"
                                            class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded transition">
                                            {{ __('Revocar') }}
                                        </button>
                                    @elseif($access->status === 'revoked')
                                        <button 
                                            wire:click="restoreAccess({{ $access->id }})"
                                            class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded transition">
                                            {{ __('Restaurar') }}
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-zinc-600 dark:text-zinc-400">
                                    {{ __('No hay accesos registrados') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            @if($accesses->hasPages())
                <div class="bg-zinc-50 dark:bg-zinc-800 px-6 py-4 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $accesses->links() }}
                </div>
            @endif
        </div>

        <!-- Mensajes de sesión -->
        @if(session()->has('success'))
            <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-900 dark:text-green-200 dark:border-green-700">
                {{ session('success') }}
            </div>
        @endif
    </div>
</div>
