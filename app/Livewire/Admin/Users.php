<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class Users extends Component
{
    public function render()
    {
        return view('livewire.admin.users', [
            'users' => User::paginate(10),
        ]);
    }

    public function deactivateUser($userId)
    {
        $user = User::findOrFail($userId);
        
        if ($user->id === auth()->id()) {
            session()->flash('error', __('No puedes desactivar tu propia cuenta'));
            return;
        }

        // No permitir que administradores desactiven a otros administradores
        if ($user->role === 'admin') {
            session()->flash('error', __('No puedes desactivar a otro administrador'));
            return;
        }

        $user->update(['is_active' => false]);
        session()->flash('success', __('Usuario desactivado correctamente'));
    }

    public function reactivateUser($userId)
    {
        $user = User::findOrFail($userId);
        $user->update(['is_active' => true]);
        session()->flash('success', __('Usuario reactivado correctamente'));
    }
}
