<?php

namespace App\Livewire\Auth;

use App\Enums\User\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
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

        $user = User::where('phone', $this->phone)->first();

        if (!$user) {
            $this->addError('phone', 'شماره تلفن یا رمز عبور اشتباه است');
            return;
        }

        if ($user->is_banned) {
            $this->addError('phone', 'حساب کاربری شما مسدود شده است');
            return;
        }

        $hasAllowedRole = false;
        foreach (UserRole::cases() as $role) {
            if ($user->hasRole($role)) {
                $hasAllowedRole = true;
                break;
            }
        }

        if (!$hasAllowedRole) {
            $this->addError('phone', 'شما دسترسی لازم برای ورود به سیستم را ندارید');
            return;
        }

        if (!Auth::attempt(['phone' => $this->phone, 'password' => $this->password], $this->remember)) {
            $this->addError('phone', 'شماره تلفن یا رمز عبور اشتباه است');
            return;
        }

        return redirect()->intended('/');
    }

    static function logout()
    {
        Auth::guard('web')->logout();

        session()->invalidate();

        session()->regenerateToken();

        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
