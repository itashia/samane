<!-- resources/views/livewire/auth/password-reset.blade.php -->
<div class="w-full max-w-md relative z-10">
    <div class="absolute -inset-4 bg-gradient-to-r from-blue-500/10 to-purple-500/10 blur-3xl rounded-3xl -z-10"></div>

    <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl shadow-blue-500/10 p-8 border border-white/20">
        @if(session()->has('message'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200">
                <p class="text-green-700 flex items-center gap-2">
                    <span>✅</span> {{ session('message') }}
                </p>
            </div>
        @endif

        <div class="text-center mb-10">
            <div class="mb-6">
                <div class="mx-auto h-14 w-auto text-blue-600 flex items-center justify-center">
                    <span class="text-2xl font-bold mr-2">لوگو دلتا قرار میگیره</span>
                </div>
            </div>

            <div class="space-y-3">
                <h1 class="text-2xl font-bold text-gray-900">
                    تنظیم رمز عبور جدید 🔑
                </h1>
                <p class="text-gray-600 text-sm leading-relaxed">
                    رمز عبور جدید خود را وارد کنید
                </p>
            </div>
        </div>

        @if(!$success)
            <form wire:submit="resetPassword" class="space-y-6">
                <div class="group">
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        شماره تلفن
                    </label>
                    <div class="relative">
                        <input
                            wire:model="phone"
                            id="phone"
                            type="tel"
                            class="w-full px-4 py-3.5 rounded-xl border border-gray-200 bg-white/50 text-gray-900 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 transition-all duration-300 placeholder:text-gray-400 group-hover:border-gray-300"
                            placeholder="09123456789"
                        />
                    </div>
                    @error('phone')
                    <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                        <span>⚠️</span> {{ $message }}
                    </p>
                    @enderror
                </div>

                <div class="group">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        رمز عبور جدید
                    </label>
                    <input
                        wire:model="password"
                        id="password"
                        type="password"
                        class="w-full px-4 py-3.5 rounded-xl border border-gray-200 bg-white/50 text-gray-900 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 transition-all duration-300 placeholder:text-gray-400 group-hover:border-gray-300"
                        placeholder="••••••••"
                    />
                    @error('password')
                    <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                        <span>⚠️</span> {{ $message }}
                    </p>
                    @enderror
                </div>

                <div class="group">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        تکرار رمز عبور جدید
                    </label>
                    <input
                        wire:model="password_confirmation"
                        id="password_confirmation"
                        type="password"
                        class="w-full px-4 py-3.5 rounded-xl border border-gray-200 bg-white/50 text-gray-900 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 transition-all duration-300 placeholder:text-gray-400 group-hover:border-gray-300"
                        placeholder="••••••••"
                    />
                </div>

                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-3.5 px-4 rounded-xl transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:ring-offset-2 shadow-lg shadow-blue-500/20 hover:shadow-xl hover:shadow-blue-500/30 active:scale-[0.98]"
                >
                    <span class="flex items-center justify-center gap-2">
                        بازیابی رمز عبور
                    </span>
                </button>
            </form>
        @else
            <div class="text-center space-y-6">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-600 mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-gray-900">
                    موفقیت آمیز بود! 🎉
                </h3>

                <p class="text-gray-600">
                    رمز عبور شما با موفقیت تغییر کرد. اکنون میتوانید با رمز عبور جدید وارد شوید.
                </p>

                <div class="pt-4">
                    <a href="{{ route('login') }}" class="inline-flex w-full justify-center items-center px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold rounded-xl transition-all duration-300 shadow-lg shadow-blue-500/20 hover:shadow-xl hover:shadow-blue-500/30">
                        ورود به حساب کاربری
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
