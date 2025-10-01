<?php

namespace App\Livewire;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LoginComponent extends Component
{

    public $email, $password;

    public function render()
    {
        return view('livewire.login-component')->layout('components.layouts.login');
    }

    public function proses()
    {
        $credentials = $this->validate(
            [
                'email' => 'required',
                'password' => 'required'
            ],
            [
                'email.required' => 'Email wajib di isi!',
                'password.required' => 'Password wajib di isi!',
            ]
        );

        if (Auth::attempt($credentials)) {
            session()->regenerate();

            return redirect()->route('home');
        }
        return back()->withErrors([
            'email' => 'Email atau Password salah',
        ])->onlyInput('email');
    }

    public function keluar()
    {
        Auth::logout();

        session()->invalidate();

        session()->regenerateToken();
        return redirect()->route('login');
    }
}