<?php

namespace App\Livewire\Pages;

use App\Models\Document;
use App\Models\Purchase;
use Livewire\Component;
use Livewire\WithFileUploads;

class CompraDocumento extends Component
{
    use WithFileUploads;

    public Document $document;
    public $receipt;
    public $isSubmitting = false;

    public function mount(Document $document)
    {
        $this->document = $document;

        $purchase = Purchase::where('user_id', auth()->id())
            ->where('document_id', $document->id)
            ->first();

        if ($purchase && $purchase->isApproved()) {
            return redirect()->route('mis-documentos')
                ->with('success', __('Ya tienes acceso a este documento'));
        }
    }

    public function submitPayment()
    {
        $this->validate([
            'receipt' => 'required|image|max:5120',
        ]);

        $this->isSubmitting = true;

        $receiptPath = $this->receipt->store('receipts', 'public');
        $purchase = Purchase::create([
            'user_id' => auth()->id(),
            'document_id' => $this->document->id,
            'amount' => $this->document->price,
            'receipt_path' => $receiptPath,
            'status' => 'pending',
        ]);

        $this->isSubmitting = false;

        return redirect()->route('mis-documentos')
            ->with('success', __('Comprobante enviado. Pendiente de verificación'));
    }

    public function generatePaymentQR()
    {
        $paymentCode = 'PAY-' . $this->document->id . '-' . auth()->id() . '-' . time();
        // Usar API de qrserver.com para generar QR
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($paymentCode);
        return $qrUrl;
    }

    public function render()
    {
        return view('pages.⚡-compra-documento');
    }
}
