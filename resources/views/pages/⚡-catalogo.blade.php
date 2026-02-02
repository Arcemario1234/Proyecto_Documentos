<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-4">
        <div>
            <flux:heading size="xl">{{ __('Catálogo de Documentos') }}</flux:heading>
            <flux:subheading>{{ __('Explora y compra documentos de certificación') }}</flux:subheading>
        </div>
    </div>

    <!-- Búsqueda y Filtros -->
    <div class="grid gap-4 md:grid-cols-3">
            <div class="md:col-span-2">
                <flux:input
                    wire:model.live="search"
                    type="text"
                    :placeholder="__('Buscar documentos...')"
                    icon="magnifying-glass"
                />
            </div>
        </div>

        <!-- Grid de Documentos -->
        @if ($documents->count() > 0)
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($documents as $document)
                    <div class="rounded-lg border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                        <!-- Nombre y Categoría -->
                        <div class="mb-4">
                            <flux:heading size="md">{{ $document->name }}</flux:heading>
                        </div>

                        <!-- Descripción -->
                        @if ($document->description)
                            <flux:text size="sm" class="mb-4 line-clamp-2">
                                {{ $document->description }}
                            </flux:text>
                        @endif

                        <!-- Precio -->
                        <div class="mb-4 flex items-baseline gap-2">
                            <span class="text-2xl font-bold text-zinc-900 dark:text-white">
                                ${{ number_format($document->price, 2) }}
                            </span>
                        </div>

                        <!-- Estado y Botón -->
                        <div class="flex gap-2">
                            @if (in_array($document->id, $userPurchases))
                                <flux:badge color="green" class="flex-1 text-center">
                                    ✅ {{ __('Comprado') }}
                                </flux:badge>
                                <a href="{{ route('mis-documentos') }}" class="flex-1">
                                    <flux:button variant="primary" class="w-full">
                                        {{ __('Ver') }}
                                    </flux:button>
                                </a>
                            @else
                                <flux:badge color="gray" class="flex-1 text-center">
                                    🔒 {{ __('No comprado') }}
                                </flux:badge>
                                <a href="{{ route('compra-documento', $document) }}" class="flex-1">
                                    <flux:button variant="primary" class="w-full">
                                        {{ __('Comprar') }}
                                    </flux:button>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Paginación -->
            <div class="mt-8">
                {{ $documents->links() }}
            </div>
        @else
            <div class="rounded-lg border border-zinc-200 bg-white p-12 text-center dark:border-zinc-700 dark:bg-zinc-900">
                <flux:icon.magnifying-glass class="mx-auto mb-4 size-12 text-zinc-400" />
                <flux:heading size="md">{{ __('No se encontraron documentos') }}</flux:heading>
                <flux:text>{{ __('Intenta con otros términos de búsqueda') }}</flux:text>
            </div>
        @endif
    </div>
</div>