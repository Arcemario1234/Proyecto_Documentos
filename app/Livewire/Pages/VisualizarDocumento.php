<?php

namespace App\Livewire\Pages;

use App\Models\Purchase;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;

class VisualizarDocumento extends Component
{
    public Purchase $purchase;
    public $isReadOnly = true;
    public $documentExists = false;

    public function mount(Purchase $purchase)
    {
        // Verificar que el usuario sea el propietario y el pago esté aprobado
        if ($purchase->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$purchase->isApproved()) {
            abort(403, __('Tu pago aún no ha sido aprobado'));
        }

        $this->purchase = $purchase;
        $this->documentExists = $this->checkFileExists();
    }


    private function checkFileExists(): bool
    {
        if (!$this->purchase->document->file_path) {
            return false;
        }

        return Storage::disk('public')->exists($this->purchase->document->file_path);
    }

    public function getDocumentUrl(): string
    {
        return Storage::disk('public')->url($this->purchase->document->file_path);
    }

    public function downloadDocument()
    {
        if (!$this->purchase->isApproved()) {
            abort(403, __('Tu pago aún no ha sido aprobado'));
        }

        if (!Storage::disk('public')->exists($this->purchase->document->file_path)) {
            abort(404, __('El archivo no existe'));
        }

        return Storage::disk('public')->download(
            $this->purchase->document->file_path,
            $this->purchase->document->original_filename ?? $this->purchase->document->name . '.' . $this->purchase->document->getFileExtension()
        );
    }

    public function render()
    {
        return view('pages.⚡-visualizar-documento');
    }
}
