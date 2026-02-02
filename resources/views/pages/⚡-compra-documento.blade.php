<div class="max-w-2xl space-y-8">
    <!-- Encabezado -->
    <div>
        <flux:heading size="xl">{{ $document->name }}</flux:heading>
    </div>

    <div class="grid gap-8 md:grid-cols-2">
            <!-- Lado izquierdo: Info del documento -->
            <div class="space-y-6">
                <!-- Precio -->
                <div class="rounded-lg bg-blue-50 p-6 dark:bg-blue-950">
                    <flux:text size="sm" class="mb-2 text-zinc-600 dark:text-zinc-400">
                        {{ __('Precio') }}
                    </flux:text>
                    <div class="text-3xl font-bold text-zinc-900 dark:text-white">
                        ${{ number_format($document->price, 2) }}
                    </div>
                </div>

                <!-- Descripción -->
                @if ($document->description)
                    <div>
                        <flux:heading size="sm">{{ __('Descripción') }}</flux:heading>
                        <flux:text>{{ $document->description }}</flux:text>
                    </div>
                @endif

                <!-- Estado -->
                <div class="rounded-lg bg-yellow-50 p-4 dark:bg-yellow-950">
                    <flux:text size="sm" class="text-yellow-900 dark:text-yellow-200">
                        ⏳ {{ __('Pago pendiente de verificación') }}
                    </flux:text>
                </div>
            </div>

            <!-- Lado derecho: Código de pago y formulario -->
            <div class="space-y-6">
                <!-- Código QR -->
                <div class="rounded-lg border border-zinc-200 bg-white p-6 text-center dark:border-zinc-700 dark:bg-zinc-900">
                    <flux:heading size="sm" class="mb-4">{{ __('Código QR de Pago') }}</flux:heading>
                    
                    <div class="flex justify-center mb-4">
                        <img src="{{ $this->generatePaymentQR() }}" alt="QR Code" class="w-64 h-64">
                    </div>

                    <flux:text size="sm" class="text-zinc-600 dark:text-zinc-400">
                        {{ __('Escanea este código QR con tu aplicación de pago') }}
                    </flux:text>
                </div>

                <!-- Formulario de comprobante -->
                <form wire:submit.prevent="submitPayment" class="space-y-4">
                    <div>
                        <flux:heading size="sm" class="mb-2">{{ __('Subir Comprobante') }}</flux:heading>
                        <input
                            type="file"
                            wire:model="receipt"
                            accept="image/*"
                            class="block w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-600 dark:bg-zinc-900"
                        />
                        @error('receipt')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <flux:button
                        type="submit"
                        variant="primary"
                        class="w-full"
                        :disabled="$isSubmitting"
                    >
                        @if ($isSubmitting)
                            {{ __('Enviando...') }}
                        @else
                            {{ __('Enviar Pago') }}
                        @endif
                    </flux:button>
                </form>

                <flux:text size="sm" class="text-center text-zinc-600 dark:text-zinc-400">
                    {{ __('Se te notificará cuando tu pago sea verificado') }}
                </flux:text>
            </div>
        </div>

        <!-- Instrucciones -->
        <div class="rounded-lg border border-blue-200 bg-blue-50 p-6 dark:border-blue-900 dark:bg-blue-950">
            <flux:heading size="sm" class="mb-2">{{ __('Instrucciones') }}</flux:heading>
            <ol class="list-inside list-decimal space-y-2 text-sm text-zinc-700 dark:text-zinc-300">
                <li>{{ __('Escanea el código QR con tu app de pago favorita') }}</li>
                <li>{{ __('Realiza el pago de $' . number_format($document->price, 2)) }}</li>
                <li>{{ __('Sube una captura de pantalla del comprobante') }}</li>
                <li>{{ __('Espera a que verifiquemos tu pago (máximo 24 horas)') }}</li>
                <li>{{ __('¡Descarga tu documento una vez aprobado!') }}</li>
            </ol>
        </div>
    </div>
</div>