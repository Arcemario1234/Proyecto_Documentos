<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Livewire\Component;

class RegisterAdmin extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;

    public function mount()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
    }

    public function create()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        return redirect('/login');
    }

    public function render()
    {
        return view('livewire.auth.register-admin');
    }
}
