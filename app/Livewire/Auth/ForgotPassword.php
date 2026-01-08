<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Livewire\Component;

class ForgotPassword extends Component
{
    public $phone;
    public $loading = false;
    public $success = false;

    protected $rules = [
        'phone' => 'required|regex:/^09[0-9]{9}$/',
    ];

    public function sendResetLink()
    {
        $this->validate();
        $this->loading = true;

        $user = User::where('phone', $this->phone)->first();

        if ($user) {
            $token = app('auth.password.broker')->createToken($user);
            $user->sendPasswordResetNotification($token);
        }

        $this->success = true;
        $this->loading = false;
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
