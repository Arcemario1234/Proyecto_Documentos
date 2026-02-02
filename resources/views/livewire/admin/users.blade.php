<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-8">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 dark:text-blue-400 hover:underline mb-4 inline-block">
                ← {{ __('Volver al Dashboard') }}
            </a>
            <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">{{ __('Gestión de Usuarios') }}</h1>
        </div>

        <!-- Tabla de Usuarios -->
        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-zinc-50 dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Nombre') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Correo') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Rol') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Estado') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse($users as $user)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800">
                                <td class="px-6 py-4 text-sm text-zinc-900 dark:text-white">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-sm text-zinc-600 dark:text-zinc-400">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200' : 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200' }}">
                                        {{ __($user->role === 'admin' ? 'Administrador' : 'Usuario') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $user->is_active ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200' }}">
                                        {{ $user->is_active ? __('Activo') : __('Inactivo') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    @if($user->is_active)
                                        @if($user->role === 'admin')
                                            <button disabled class="px-3 py-1 bg-gray-400 text-white rounded" title="{{ __('No se puede desactivar a un administrador') }}">
                                                {{ __('No disponible') }}
                                            </button>
                                        @else
                                            <button 
                                                wire:click="deactivateUser({{ $user->id }})"
                                                class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded transition">
                                                {{ __('Dar de Baja') }}
                                            </button>
                                        @endif
                                    @else
                                        <button 
                                            wire:click="reactivateUser({{ $user->id }})"
                                            class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded transition">
                                            {{ __('Reactivar') }}
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-zinc-600 dark:text-zinc-400">
                                    {{ __('No hay usuarios registrados') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            @if($users->hasPages())
                <div class="bg-zinc-50 dark:bg-zinc-800 px-6 py-4 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <!-- Mensajes de sesión -->
        @if(session()->has('success'))
            <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-900 dark:text-green-200 dark:border-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session()->has('error'))
            <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative dark:bg-red-900 dark:text-red-200 dark:border-red-700">
                {{ session('error') }}
            </div>
        @endif
    </div>
</div>
