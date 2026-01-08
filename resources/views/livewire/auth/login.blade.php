<!-- resources/views/livewire/auth/login.blade.php -->
<div class="w-full max-w-md relative z-10">
    <div class="absolute -inset-4 bg-gradient-to-r from-blue-500/10 to-purple-500/10 blur-3xl rounded-3xl -z-10"></div>

    <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl shadow-blue-500/10 p-8 border border-white/20 transform transition-all duration-500 hover:shadow-2xl hover:shadow-blue-500/20">
        <div class="text-center mb-10">
            <div class="mb-6">
                <div class="mx-auto h-14 w-auto text-blue-600 flex items-center justify-center">
                    <span class="text-2xl font-bold mr-2">لوگو دلتا قرار میگیره</span>
                </div>
            </div>

            <div class="space-y-3">
                <h1 class="text-2xl font-bold text-gray-900">
                    خوش برگشتید 🎯
                </h1>
                <p class="text-gray-600 text-sm leading-relaxed">
                    برای ورود به مرکز فرماندهی دلتاکنکور لطفا اطلاعات خودت رو وارد کن
                </p>
            </div>
        </div>

        <form wire:submit="login" class="space-y-6">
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
                <div class="flex items-center justify-between mb-2">
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        رمز عبور
                    </label>
                    <a href="{{ route('password-request') }}" class="text-sm text-blue-500 hover:text-blue-600 transition-colors duration-300 hover:underline flex items-center gap-1">
                        <span>🔐</span>
                        رمز رو فراموش کردی؟
                    </a>
                </div>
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

            <div class="flex items-center">
                <input
                    wire:model="remember"
                    id="remember"
                    type="checkbox"
                    class="h-4 w-4 text-blue-500 rounded border-gray-300 focus:ring-blue-500/30 focus:ring-offset-0 transition"
                />
                <label for="remember" class="mr-2 block text-sm text-gray-700 cursor-pointer select-none">
                    مرا به خاطر بسپار
                </label>
            </div>

            <button
                type="submit"
                class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-3.5 px-4 rounded-xl transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:ring-offset-2 shadow-lg shadow-blue-500/20 hover:shadow-xl hover:shadow-blue-500/30 active:scale-[0.98] group"
            >
                <span class="flex items-center justify-center gap-2">
                    @if($this->getErrorBag()->hasAny())
                        دوباره تلاش کن
                    @else
                        ورود
                    @endif
                </span>
            </button>
        </form>
    </div>
</div>
