<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LoginComponent extends Component
{
    public $email, $password;


    public function render()
    {
        return view('livewire.auth.login-component')->extends('components.layouts.login')->section('content');
    }


    public function userLogin()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password, 'is_active' => 1])) {
            return redirect()->route('dashboard');
        } else {
            $this->dispatch('errorLogin',
                message: 'Email or Password Incorrect'
            );
        }
    }
}
