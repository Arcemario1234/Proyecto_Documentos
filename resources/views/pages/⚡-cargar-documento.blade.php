<div class="space-y-6">
    <!-- Header -->
    <div>
        <flux:heading size="xl">{{ __('Cargar Documento') }}</flux:heading>
        <flux:subheading>{{ __('Sube un nuevo documento al catálogo') }}</flux:subheading>
    </div>

    @if ($successMessage)
        <flux:card class="bg-green-50 border border-green-200 dark:bg-green-950 dark:border-green-900">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <div>
                    <flux:heading size="sm" class="text-green-900 dark:text-green-200">{{ __('Éxito') }}</flux:heading>
                    <flux:text class="text-green-800 dark:text-green-300">{{ $successMessage }}</flux:text>
                </div>
            </div>
        </flux:card>
    @endif

    @if ($errorMessage)
        <flux:card class="bg-red-50 border border-red-200 dark:bg-red-950 dark:border-red-900">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                <div>
                    <flux:heading size="sm" class="text-red-900 dark:text-red-200">{{ __('Error') }}</flux:heading>
                    <flux:text class="text-red-800 dark:text-red-300">{{ $errorMessage }}</flux:text>
                </div>
            </div>
        </flux:card>
    @endif

    <flux:card class="space-y-6">
        <form wire:submit="uploadDocument" class="space-y-6">
            <!-- Información Básica -->
            <div class="space-y-3">
                <flux:heading size="sm">{{ __('Información Básica') }}</flux:heading>
                
                <flux:field>
                    <flux:label>{{ __('Nombre del Documento') }}</flux:label>
                    <flux:input 
                        wire:model="name"
                        type="text"
                        placeholder="ej: ISO 27001:2022"
                        class="w-full" />
                    @error('name')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Descripción') }}</flux:label>
                    <textarea 
                        wire:model="description"
                        placeholder="{{ __('Describe el contenido del documento') }}"
                        rows="4"
                        class="w-full px-3 py-2 border border-zinc-300 rounded-lg dark:border-zinc-600 dark:bg-zinc-900 dark:text-white"></textarea>
                    @error('description')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <flux:field>
                        <flux:label>{{ __('Categoría') }}</flux:label>
                        <select 
                            wire:model="category_id"
                            class="w-full px-3 py-2 border border-zinc-300 rounded-lg dark:border-zinc-600 dark:bg-zinc-900 dark:text-white">
                            <option value="">{{ __('Selecciona una categoría') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </flux:field>

                    <flux:field>
                        <flux:label>{{ __('Precio') }}</flux:label>
                        <flux:input 
                            wire:model="price"
                            type="number"
                            step="0.01"
                            placeholder="0.00"
                            class="w-full" />
                        @error('price')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </flux:field>

                    <flux:field>
                        <flux:label>{{ __('Versión') }}</flux:label>
                        <flux:input 
                            wire:model="version"
                            type="text"
                            placeholder="ej: 1.0"
                            class="w-full" />
                        @error('version')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </flux:field>
                </div>
            </div>

            <!-- Subida de Archivo -->
            <div class="space-y-3">
                <flux:heading size="sm">{{ __('Archivo del Documento') }}</flux:heading>
                
                <div class="border-2 border-dashed border-zinc-300 dark:border-zinc-600 rounded-lg p-6">
                    <input 
                        type="file"
                        wire:model="document_file"
                        class="hidden"
                        id="document-input"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.jpg,.jpeg,.png">
                    
                    <label for="document-input" class="flex flex-col items-center justify-center cursor-pointer">
                        @if ($document_file)
                            <svg class="w-12 h-12 text-green-600 dark:text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-green-600 dark:text-green-400 font-medium">
                                {{ $document_file->getClientOriginalName() }}
                            </span>
                            <span class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                                {{ $document_file->getSize() / 1024 . ' KB' }}
                            </span>
                        @else
                            <svg class="w-12 h-12 text-zinc-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <span class="text-lg font-medium text-zinc-700 dark:text-zinc-300">
                                {{ __('Arrastra tu archivo aquí') }}
                            </span>
                            <span class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                                {{ __('o haz clic para seleccionar') }}
                            </span>
                            <span class="text-xs text-zinc-400 dark:text-zinc-500 mt-3">
                                PDF, Word, Excel, PowerPoint, Imágenes (Max 100MB)
                            </span>
                        @endif
                    </label>
                </div>

                @error('document_file')
                    <flux:error>{{ $message }}</flux:error>
                @enderror
            </div>

            <!-- Botón Submit -->
            <div class="flex gap-3 pt-4">
                <button 
                    type="submit"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    
                    <span wire:loading.remove>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    </span>
                    <span wire:loading>
                        <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </span>
                    {{ $isLoading ? __('Cargando...') : __('Cargar Documento') }}
                </button>
            </div>
        </form>
    </flux:card>

    <!-- Información -->
    <flux:card class="space-y-3">
        <flux:heading size="sm">{{ __('Formatos Soportados') }}</flux:heading>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"></path></svg>
                <span class="text-sm">PDF</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"></path></svg>
                <span class="text-sm">Word (.doc, .docx)</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"></path></svg>
                <span class="text-sm">Excel (.xls, .xlsx)</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-orange-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"></path></svg>
                <span class="text-sm">PowerPoint (.ppt, .pptx)</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"></path></svg>
                <span class="text-sm">Texto (.txt, .csv)</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"></path></svg>
                <span class="text-sm">Imágenes (.jpg, .png)</span>
            </div>
        </div>
    </flux:card>
</div>
