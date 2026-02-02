<x-layouts::app>
    <div class="space-y-6">
        <!-- Header -->
        <div>
            <flux:heading size="xl">{{ __('Historial de Pagos') }}</flux:heading>
            <flux:subheading>{{ __('Visualiza todos tus pagos realizados') }}</flux:subheading>
        </div>

        <!-- Tabla de pagos -->
        <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
            <table class="w-full">
                <thead class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">{{ __('Documento') }}</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">{{ __('Monto') }}</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">{{ __('Fecha') }}</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">{{ __('Estado') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse (auth()->user()->purchases()->latest()->get() as $purchase)
                        <tr class="border-b border-zinc-200 hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-900">
                            <td class="px-6 py-4">
                                <flux:heading size="sm">
                                    {{ $purchase->document->name }}
                                </flux:heading>
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold">
                                ${{ number_format($purchase->amount, 2) }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                {{ $purchase->created_at->format(__('d/m/Y H:i')) }}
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <flux:heading size="sm">{{ __('No hay pagos') }}</flux:heading>
                                <flux:text>{{ __('Aún no has realizado pagos') }}</flux:text>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>
