<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;

Route::get('/auth/login', Login::class)->name('login');
Route::get('/auth/forgot-password', ForgotPassword::class)->name('password-request');
Route::get('/auth/reset/{token}', ResetPassword::class)->name('password.reset');
Route::get('/', function (){
   if (auth()->check()) {
       //TODO add
   }else{
       return redirect()->route('login');
   }
});
