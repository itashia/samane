<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Services\SmsService;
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

        if (!$user) {
            $this->addError('phone', 'کاربری با این شماره تلفن یافت نشد');
            $this->loading = false;
            return;
        }

        if ($user->is_banned) {
            $this->addError('phone', 'حساب کاربری شما مسدود شده است');
            $this->loading = false;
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
            $this->loading = false;
            return;
        }

        $token = app('auth.password.broker')->createToken($user);

        $url = url(route('password.reset', [
            'token' => $token,
            'phone' => $this->phone,
        ], false));

        $smsService = new SmsService();
        $smsSent = $smsService->sendResetPasswordLink($this->phone, $url);

        if ($smsSent) {
            $this->success = true;
        } else {
            $this->addError('phone', 'خطا در ارسال پیامک، لطفاً مجدداً تلاش کنید');
        }

        $this->loading = false;
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
