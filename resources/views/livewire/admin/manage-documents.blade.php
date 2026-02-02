<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold">Gestionar Documentos</h1>
        <button wire:click="openForm" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + Agregar Documento
        </button>
    </div>

    @if($showForm)
    <div class="bg-white dark:bg-zinc-800 rounded-lg p-6 border border-zinc-200 dark:border-zinc-700">
        <h2 class="text-xl font-semibold mb-4">{{ $editingId ? 'Editar' : 'Nuevo' }} Documento</h2>

        <form wire:submit="save" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nombre del Documento</label>
                <input type="text" wire:model="name" class="w-full px-3 py-2 border border-zinc-300 dark:border-zinc-600 rounded-lg dark:bg-zinc-700">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Descripción</label>
                <textarea wire:model="description" rows="3" class="w-full px-3 py-2 border border-zinc-300 dark:border-zinc-600 rounded-lg dark:bg-zinc-700"></textarea>
                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                

                <div>
                    <label class="block text-sm font-medium mb-1">Precio</label>
                    <input type="number" wire:model="price" step="0.01" class="w-full px-3 py-2 border border-zinc-300 dark:border-zinc-600 rounded-lg dark:bg-zinc-700">
                    @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            @if(!$editingId)
            <div>
                <label class="block text-sm font-medium mb-1">Archivo PDF</label>
                <input type="file" wire:model="file" accept=".pdf,.doc,.docx" class="w-full">
                @error('file') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            @endif

            <div>
                <label class="block text-sm font-medium mb-1">Verison</label>
                <input type="text" wire:model="version" class="w-full px-3 py-2 border border-zinc-300 dark:border-zinc-600 rounded-lg dark:bg-zinc-700">
                @error('version') <span class="text-red-500 text-sm">{{ $message}}</span> @enderror
            </div>
            <div class="flex gap-2 pt-4">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Guardar
                </button>
                <button type="button" wire:click="closeForm" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
    @endif

    <div class="bg-white dark:bg-zinc-800 rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-zinc-100 dark:bg-zinc-700 border-b border-zinc-200 dark:border-zinc-600">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Título</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Descripción</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">version</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Precio</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                <tr class="border-b border-zinc-200 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-700">
                    <td class="px-6 py-3">{{ $doc->name }}</td>
                    <td class="px-6 py-3">{{ $doc->description }}</td>
                    <td class="px-6 py-3">{{ $doc->version }}</td>
                    <td class="px-6 py-3">${{ number_format($doc->price, 2) }}</td>
                    <td class="px-6 py-3 flex gap-2">
                        <button wire:click="edit({{ $doc->id }})" class="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                            Editar
                        </button>
                        <button wire:click="delete({{ $doc->id }})" wire:confirm="¿Estás seguro de eliminar este documento?" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                            Eliminar
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-3 text-center text-zinc-500">No hay documentos</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
