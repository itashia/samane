<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $phone;
    public $password;
    public $remember = false;

    protected $rules = [
        'phone' => 'required|regex:/^09[0-9]{9}$/',
        'password' => 'required|min:6',
    ];

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['phone' => $this->phone, 'password' => $this->password], $this->remember)) {
            return redirect()->intended('/');
        }

        $this->addError('password', 'شماره تلفن یا رمز عبور اشتباه است');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
