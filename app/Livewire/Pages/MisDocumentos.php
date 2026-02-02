<?php

namespace App\Livewire\Pages;

use App\Models\Purchase;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Livewire\WithPagination;
class MisDocumentos extends Component
{
    use WithPagination;
    public $selectedPurchaseId = null;
    public $showModal = false;

    public function render()
    {
        $purchases = Purchase::where('user_id', auth()->id())
            ->with('document')
            ->latest()
            ->paginate(10);

        $selectedPurchase = null;
        if ($this->showModal && $this->selectedPurchaseId) {
            $selectedPurchase = Purchase::with('document')->find($this->selectedPurchaseId);
        }

        return view('livewire.pages.mis-documentos', [
            'purchases' => $purchases,
            'selectedPurchase' => $selectedPurchase,
        ]);
    }

    

    public function viewDocument($purchaseId)
    {
        $purchase = Purchase::findOrFail($purchaseId);
        
        if ($purchase->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$purchase->isApproved()) {
            abort(403, 'Tu pago aún no ha sido aprobado');
        }

        $this->selectedPurchaseId = $purchaseId;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedPurchaseId = null;
    }

    public function downloadDocument(Purchase $purchase)
    {
        if ($purchase->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$purchase->isApproved()) {
            abort(403, 'Tu pago aún no ha sido aprobado');
        }

        return response()->download(
            Storage::disk('public')->path($purchase->document->file_path),
            $purchase->document->original_filename ?? $purchase->document->name . '.' . $purchase->document->getFileExtension()
        );
    }
}
