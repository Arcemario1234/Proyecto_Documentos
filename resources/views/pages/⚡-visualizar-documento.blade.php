<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">{{ $purchase->document->name }}</flux:heading>
        </div>
        <a href="{{ route('mis-documentos') }}" wire:navigate class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </a>
    </div>
    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-950">
            <flux:text size="sm" class="mb-1 text-zinc-600 dark:text-zinc-400">
                {{ __('Versión') }}
            </flux:text>
            <flux:heading size="sm">{{ $purchase->document->version ?? __('No especificada') }}</flux:heading>
        </div>
        <div class="rounded-lg bg-green-50 p-4 dark:bg-green-950">
            <flux:text size="sm" class="mb-1 text-zinc-600 dark:text-zinc-400">
                {{ __('Fecha de Compra') }}
            </flux:text>
            <flux:heading size="sm">{{ $purchase->created_at->format(__('d/m/Y')) }}</flux:heading>
        </div>
        <div class="rounded-lg bg-purple-50 p-4 dark:bg-purple-950">
            <flux:text size="sm" class="mb-1 text-zinc-600 dark:text-zinc-400">
                {{ __('Tipo de Archivo') }}
            </flux:text>
            <flux:heading size="sm">{{ $purchase->document->getFileTypeLabel() }}</flux:heading>
        </div>
    </div>
    <div class="flex gap-3 flex-wrap">
        <div class="flex items-center gap-2 rounded-lg border border-zinc-300 bg-white px-4 py-2 dark:border-zinc-600 dark:bg-zinc-900">
            <svg class="w-5 h-5 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
            <span class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Solo lectura') }}</span>
        </div>
    </div>
    @if ($documentExists)
        @if ($purchase->document->isPdf())
            <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="relative bg-zinc-100 dark:bg-zinc-800 rounded-lg overflow-hidden" style="height: 600px;">
                    <iframe
                        src="{{ $this->getDocumentUrl() }}#toolbar=1&navpanes=0"
                        class="w-full h-full"
                        title="{{ $purchase->document->name }}"
                        style="border: none;">
                    </iframe>
                </div>
            </div>
        @endif
        @if ($purchase->document->isWord())
            <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="bg-zinc-100 dark:bg-zinc-800 rounded-lg p-6">
                    <div class="flex items-center justify-center gap-3 text-center">
                        <svg class="w-12 h-12 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"></path></svg>
                        <div>
                            <flux:heading size="sm">{{ __('Documento Word') }}</flux:heading>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if ($purchase->document->isSpreadsheet())
            <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="bg-zinc-100 dark:bg-zinc-800 rounded-lg p-6">
                    <div class="flex items-center justify-center gap-3 text-center">
                        <svg class="w-12 h-12 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"></path></svg>
                        <div>
                            <flux:heading size="sm">{{ __('Hoja de Cálculo') }}</flux:heading>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if ($purchase->document->isPresentation())
            <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="bg-zinc-100 dark:bg-zinc-800 rounded-lg p-6">
                    <div class="flex items-center justify-center gap-3 text-center">
                        <svg class="w-12 h-12 text-orange-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"></path></svg>
                        <div>
                            <flux:heading size="sm">{{ __('Presentación') }}</flux:heading>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if ($purchase->document->isImage())
            <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="bg-zinc-100 dark:bg-zinc-800 rounded-lg overflow-hidden">
                    <img 
                        src="{{ $this->getDocumentUrl() }}" 
                        alt="{{ $purchase->document->name }}"
                        class="w-full h-auto max-h-screen object-contain">
                </div>
            </div>
        @endif
        @if (!$purchase->document->isPdf() && !$purchase->document->isWord() && !$purchase->document->isSpreadsheet() && !$purchase->document->isPresentation() && !$purchase->document->isImage())
            <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="bg-zinc-100 dark:bg-zinc-800 rounded-lg p-6">
                    <div class="flex items-center justify-center gap-3 text-center">
                        <svg class="w-12 h-12 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>
                            <flux:heading size="sm">{{ __('Tipo de archivo no soportado para vista previa') }}</flux:heading>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @else
        <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center justify-center h-64">
                <div class="text-center">
                    <svg class="mx-auto mb-3 w-12 h-12 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <flux:heading size="sm">{{ __('Archivo no disponible') }}</flux:heading>
                    <flux:text>{{ __('El archivo del documento no está disponible en este momento') }}</flux:text>
                </div>
            </div>
        </div>
    @endif
    <div class="rounded-lg border border-green-200 bg-green-50 p-4 dark:border-green-900 dark:bg-green-950">
        <flux:text size="sm" class="text-green-900 dark:text-green-200">
             {{ __('Tienes acceso permitido a este documento') }}
        </flux:text>
    </div>
</div>
