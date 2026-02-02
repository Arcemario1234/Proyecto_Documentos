<div class="space-y-6">
    <!-- Header -->
    <div>
        <flux:heading size="xl">{{ __('Mis Documentos') }}</flux:heading>
        <flux:subheading>{{ __('Documentos que has comprado y descargado') }}</flux:subheading>
    </div>

    @if ($purchases->count() > 0)
            <!-- Tabla de documentos -->
            <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
                <table class="w-full">
                    <thead class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">{{ __('Documento') }}</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">{{ __('Fecha de Compra') }}</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">{{ __('Estado de Acceso') }}</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">{{ __('Acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($purchases as $purchase)
                            <tr class="border-b border-zinc-200 hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-900">
                                <td class="px-6 py-4">
                                    <flux:heading size="sm">
                                        {{ $purchase->document->name }}
                                    </flux:heading>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    {{ $purchase->created_at->format(__('d/m/Y')) }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($purchase->isApproved())
                                        <flux:badge color="green">
                                            ✅ {{ __('Aprobado') }}
                                        </flux:badge>
                                    @elseif ($purchase->isPending())
                                        <flux:badge color="yellow">
                                            ⏳ {{ __('Pendiente') }}
                                        </flux:badge>
                                    @else
                                        <flux:badge color="red">
                                            ❌ {{ __('Rechazado') }}
                                        </flux:badge>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($purchase->isApproved())
                                        <div class="flex gap-3">
                                            <button 
                                               wire:click="viewDocument({{ $purchase->id }})"
                                               class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-200 cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                {{ __('Ver') }}
                                            </button>
                                        </div>
                                    @else
                                        <flux:text size="sm" class="text-zinc-500">
                                            {{ __('Esperando aprobación...') }}
                                        </flux:text>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $purchases->links() }}
                </div>
            </div>

            <!-- Info -->
            <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-900 dark:bg-blue-950">
                <flux:text size="sm" class="text-blue-900 dark:text-blue-200">
                    {{ __('💡 Acceso permitido solo si el pago fue aprobado') }}
                </flux:text>
            </div>
        @else
            <!-- Estado vacío -->
            <div class="rounded-lg border border-zinc-200 bg-white p-12 text-center dark:border-zinc-700 dark:bg-zinc-900">
                <flux:icon.document-duplicate class="mx-auto mb-4 size-12 text-zinc-400" />
                <flux:heading size="md">{{ __('No tienes documentos aún') }}</flux:heading>
                <flux:text class="mb-6">{{ __('Compra documentos del catálogo para acceder a ellos aquí') }}</flux:text>
                <a href="{{ route('catalogo') }}">
                    <flux:button variant="primary">
                        {{ __('Ir al Catálogo') }}
                    </flux:button>
                </a>
            </div>
        @endif
    </div>

    <!-- Modal para ver documento -->
    @if ($showModal && $selectedPurchase)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
            <div class="relative w-full max-w-4xl max-h-screen overflow-hidden rounded-lg bg-white dark:bg-zinc-900 shadow-2xl">
                <!-- Header del Modal -->
                <div class="flex items-center justify-between border-b border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <div>
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                            {{ $selectedPurchase->document->name ?? 'No disponible' }}
                        </h2>
                        <p class="text-sm text-zinc-600 dark:text-zinc-400">
                            {{ $selectedPurchase->document->getFileTypeLabel() ?? 'Desconocido' }}
                        </p>
                        <p class="text-xs text-zinc-500 mt-2">
                            Ruta: {{ asset('storage/' . $selectedPurchase->document->file_path) }}
                        </p>
                    </div>
                    <button 
                        wire:click="closeModal"
                        class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Contenido del Modal -->
                <div class="overflow-y-auto" style="max-height: calc(100vh - 120px);">
                    @if ($selectedPurchase->document->isPdf())
                        <!-- PDF Viewer -->
                        <div class="bg-zinc-900 p-4">
                            <iframe
                                src="{{ asset('storage/' . $selectedPurchase->document->file_path) }}#toolbar=0&navpanes=0&scrollbar=1"
                                class="w-full"
                                style="height: 600px; border: none;">
                            </iframe>
                        </div>
                    @elseif ($selectedPurchase->document->isImage())
                        <!-- Image Viewer -->
                        <div class="flex items-center justify-center bg-zinc-900 p-4">
                            <img 
                                src="{{ asset('storage/' . $selectedPurchase->document->file_path) }}"
                                alt="{{ $selectedPurchase->document->name }}"
                                class="max-w-full max-h-96 object-contain">
                        </div>
                    @else
                        <!-- Documento no soportado para vista previa -->
                        <div class="flex items-center justify-center bg-zinc-100 p-12 dark:bg-zinc-800">
                            <div class="text-center">
                                <svg class="mx-auto mb-4 w-16 h-16 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h3 class="mt-4 text-lg font-semibold text-zinc-900 dark:text-white">
                                    {{ __('Vista previa no disponible') }}
                                </h3>
                                <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
                                    {{ __('Este tipo de archivo no se puede ver aquí') }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Footer del Modal -->
                <div class="border-t border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <div class="flex items-center justify-end">
                        <button 
                            wire:click="closeModal"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800">
                            {{ __('Cerrar') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
