<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Purchase;

class CreateTestPurchase extends Command
{
    protected $signature = 'test:create-purchase';
    protected $description = 'Crear una compra de prueba aprobada';

    public function handle()
    {
        // Obtener el último documento y el usuario actual
        $document = \App\Models\Document::orderBy('id', 'desc')->first();
        $user = \App\Models\User::first();

        if (!$document || !$user) {
            $this->error("❌ No hay documento o usuario en la BD");
            return;
        }

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'document_id' => $document->id,
            'amount' => $document->price,
            'status' => 'approved',
            'payment_code' => 'TEST-' . strtoupper(bin2hex(random_bytes(5))),
            'approved_at' => now(),
        ]);

        $this->info("✅ Compra de prueba creada:");
        $this->info("   • ID: {$purchase->id}");
        $this->info("   • Usuario: {$user->name} ({$user->email})");
        $this->info("   • Documento: {$document->name}");
        $this->info("   • Monto: \${$purchase->amount}");
        $this->info("   • Código de Pago: {$purchase->payment_code}");
        $this->info("   • Estado: APROBADO ✅");
        $this->info("");
        $this->info("🎯 Ahora puedes:");
        $this->info("   1. Ver el documento en: /mis-documentos");
        $this->info("   2. Visualizar en: /documento/{$purchase->id}/visualizar");
    }
}
