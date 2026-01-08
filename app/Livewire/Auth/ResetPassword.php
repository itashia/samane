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
            session()->flash('message', 'رمز عبور با موفقیت بازیابی شد وارد شید');
        } else {
            $this->addError('phone', 'اطلاعات وارد شده معتبر نیست');
        }
    }

    public function render()
    {
        return view('livewire.auth.reset-password');
    }
}
