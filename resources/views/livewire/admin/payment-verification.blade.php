
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-8">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 dark:text-blue-400 hover:underline mb-4 inline-block">
                ← {{ __('Volver al Dashboard') }}
            </a>
            <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">{{ __('Verificación de Pagos') }}</h1>
        </div>
        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-zinc-50 dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Usuario') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Documento') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Fecha') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Comprobante') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-600 dark:text-zinc-400 uppercase">{{ __('Acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse($pendingPayments as $payment)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800">
                                <td class="px-6 py-4 text-sm text-zinc-900 dark:text-white">{{ $payment->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-zinc-600 dark:text-zinc-400">{{ $payment->document->name }}</td>
                                <td class="px-6 py-4 text-sm text-zinc-600 dark:text-zinc-400">{{ $payment->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if($payment->receipt_path)
                                        <button 
                                            wire:click="viewPayment({{ $payment->id }})"
                                            class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded transition">
                                            {{ __('Ver') }}
                                        </button>
                                    @else
                                        <span class="text-zinc-400">{{ __('No disponible') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <button 
                                        wire:click="approvePayment({{ $payment->id }})"
                                        class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded transition">
                                        {{ __('✓ Aprobar') }}
                                    </button>
                                    <button 
                                        wire:click="rejectPayment({{ $payment->id }})"
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded transition">
                                        {{ __('✕ Rechazar') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-zinc-600 dark:text-zinc-400">
                                    {{ __('No hay pagos pendientes') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Modal para ver comprobante -->
            @if($showModal && $selectedPurchaseId)
                @php
                    $selectedPurchase = \App\Models\Purchase::find($selectedPurchaseId);
                @endphp
                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                    <div class="bg-white dark:bg-zinc-900 rounded-lg shadow-lg max-w-lg w-full p-6 relative">
                        <button wire:click="closeModal" class="absolute top-2 right-2 text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                        <h2 class="text-lg font-semibold mb-4 text-zinc-900 dark:text-white">{{ __('Comprobante de Pago') }}</h2>
                        @if($selectedPurchase && $selectedPurchase->receipt_path)
                            <div class="flex items-center justify-center">
                                <img src="{{ asset('storage/' . $selectedPurchase->receipt_path) }}" alt="Comprobante" class="max-h-96 rounded shadow">
                            </div>
                        @else
                            <div class="text-zinc-500 dark:text-zinc-400">{{ __('No se encontró el comprobante.') }}</div>
                        @endif
                    </div>
                </div>
            @endif
            <!-- Paginación -->
            @if($pendingPayments->hasPages())
                <div class="bg-zinc-50 dark:bg-zinc-800 px-6 py-4 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $pendingPayments->links() }}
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
