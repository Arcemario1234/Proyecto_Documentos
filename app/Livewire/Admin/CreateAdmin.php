<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class CreateAdmin extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';

    public function render()
    {
        return view('livewire.admin.create-admin');
    }

    public function createAdmin()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        session()->flash('success', __('Administrador creado correctamente'));
        $this->reset();
    }
}
