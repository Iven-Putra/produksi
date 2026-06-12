<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected array $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    protected array $messages = [
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'password.required' => 'Kata sandi wajib diisi.',
        'password.min' => 'Kata sandi minimal 6 karakter.',
    ];

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            request()->session()->regenerate();
            
            // Redirect to dashboard or appropriate initial route
            $user = Auth::user();
            if (in_array($user->role, ['gudang'])) {
                return redirect()->intended(route('gudang.ledger'));
            } elseif (in_array($user->role, ['quality_control'])) {
                return redirect()->intended(route('quality-control'));
            } elseif (in_array($user->role, ['kasir'])) {
                return redirect()->intended(route('sales'));
            } elseif (in_array($user->role, ['staff_produksi'])) {
                return redirect()->intended(route('production.wizard'));
            }
            
            return redirect()->intended(route('dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
        ]);
    }

    #[Layout('components.layouts.auth')] // We will create a clean guest/auth layout
    public function render()
    {
        return view('livewire.auth.login');
    }
}
