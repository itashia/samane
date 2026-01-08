<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Livewire\Component;

class ResetPassword extends Component
{
    public $token;
    public $phone;
    public $password;
    public $password_confirmation;
    public $success = false;

    protected $rules = [
        'phone' => 'required|regex:/^09[0-9]{9}$/',
        'password' => 'required|min:6|confirmed',
    ];

    public function mount($token)
    {
        $this->token = $token;
    }

    public function resetPassword()
    {
        $this->validate();

        $user = User::where('phone', $this->phone)->first();

        if (!$user) {
            $this->addError('phone', 'کاربری با این شماره تلفن یافت نشد');
            return;
        }

        if ($user->is_banned) {
            $this->addError('phone', 'حساب کاربری شما مسدود شده است');
            return;
        }

        $allowedRoles = [
            'super_admin',
            'content_creator',
            'operator',
            'marketer',
            'reservation_agent',
            'supervisor',
            'accountant',
            'instructor',
            'student_relations'
        ];

        $hasAllowedRole = false;
        foreach ($allowedRoles as $role) {
            if ($user->hasRole($role)) {
                $hasAllowedRole = true;
                break;
            }
        }

        if (!$hasAllowedRole) {
            $this->addError('phone', 'شما دسترسی لازم برای ورود به سیستم را ندارید');
            return;
        }

        $status = Password::reset(
            [
                'phone' => $this->phone,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
                'token' => $this->token,
            ],
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            $this->success = true;
            session()->flash('message', 'رمز عبور با موفقیت بازیابی شد');
        } else {
            $this->addError('phone', 'اطلاعات وارد شده معتبر نیست');
        }
    }

    public function render()
    {
        return view('livewire.auth.reset-password');
    }
}
