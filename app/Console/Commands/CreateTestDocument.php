<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Document;

class CreateTestDocument extends Command
{
    protected $signature = 'test:create-document';
    protected $description = 'Crear un documento de prueba PDF';

    public function handle()
    {
        $doc = Document::create([
            'name' => 'Documento de Prueba PDF',
            'description' => 'PDF de prueba para visualizar en el sistema',
            'category_id' => 1,
            'price' => 0,
            'version' => '1.0',
            'file_path' => 'documents/2025/01/documento-prueba.pdf',
            'file_type' => 'application/pdf',
            'file_size' => 598,
            'original_filename' => 'documento-prueba.pdf',
        ]);

        $this->info("✅ Documento de prueba creado:");
        $this->info("   • ID: {$doc->id}");
        $this->info("   • Nombre: {$doc->name}");
        $this->info("   • Precio: " . $doc->price);
        $this->info("   • Tipo: {$doc->getFileTypeLabel()}");
        $this->info("   • Archivo: {$doc->original_filename}");
    }
}
