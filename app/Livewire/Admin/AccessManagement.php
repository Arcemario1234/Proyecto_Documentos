<?php

namespace App\Livewire\Admin;

use App\Models\Purchase;
use Livewire\Component;

class AccessManagement extends Component
{
    public function render()
    {
        return view('livewire.admin.access-management', [
            // Mostrar accesos activos y revocados para poder restaurarlos
            'accesses' => Purchase::whereIn('status', ['approved', 'revoked'])
                ->with('user', 'document')
                ->paginate(10),
        ]);
    }

    public function revokeAccess($purchaseId)
    {
        $purchase = Purchase::findOrFail($purchaseId);
        $purchase->update([
            'status' => 'revoked',
            'approved_at' => null,
        ]);

        session()->flash('success', __('Acceso revocado correctamente'));
    }

    public function restoreAccess($purchaseId)
    {
        $purchase = Purchase::findOrFail($purchaseId);
        $purchase->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        session()->flash('success', __('Acceso restaurado correctamente'));
    }
}
