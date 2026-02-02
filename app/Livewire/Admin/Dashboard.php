<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Document;
use App\Models\Purchase;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'activeUsers' => User::where('is_active', true)->count(),
            'totalDocumentsSold' => Purchase::where('status', 'approved')->count(),
            'pendingPayments' => Purchase::where('status', 'pending')->count(),
            'totalAccess' => Purchase::where('status', 'approved')->count(),
        ]);
    }
}
