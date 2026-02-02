<?php

namespace App\Livewire\Admin;

use App\Models\Purchase;
use Livewire\Component;

class PaymentVerification extends Component
{
    public $selectedPurchaseId = null;
    public $showModal = false;

    public function render()
    {
        return view('livewire.admin.payment-verification', [
            'pendingPayments' => Purchase::where('status', 'pending')
                ->with('user', 'document')
                ->paginate(10),
        ]);
    }

    public function viewPayment($purchaseId)
    {
        $this->selectedPurchaseId = $purchaseId;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedPurchaseId = null;
    }

    public function approvePayment($purchaseId)
    {
        $purchase = Purchase::findOrFail($purchaseId);
        $purchase->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        session()->flash('success', __('Pago aprobado correctamente'));
        $this->closeModal();
    }

    public function rejectPayment($purchaseId)
    {
        $purchase = Purchase::findOrFail($purchaseId);
        $purchase->update(['status' => 'rejected']);

        session()->flash('success', __('Pago rechazado'));
        $this->closeModal();
    }
}
