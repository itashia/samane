<div class="w-full max-w-md relative z-10">
    <div class="absolute -inset-4 bg-gradient-to-r from-blue-500/10 to-purple-500/10 blur-3xl rounded-3xl -z-10"></div>

    <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl shadow-blue-500/10 p-8 border border-white/20">
        <div class="text-center mb-10">
            <div class="mb-6">
                <div class="mx-auto h-14 w-auto text-blue-600 flex items-center justify-center">
                    <span class="text-2xl font-bold mr-2">لوگو دلتا قرار میگیره</span>
                </div>
            </div>

            <div class="space-y-3">
                <h1 class="text-2xl font-bold text-gray-900">
                    بازیابی رمز عبور 🔐
                </h1>
                <p class="text-gray-600 text-sm leading-relaxed">
                    شماره تلفن خود را وارد کنید تا لینک بازیابی رمز عبور ارسال شود
                </p>
            </div>
        </div>

        @if(!$success)
            <form wire:submit="sendResetLink" class="space-y-6">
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

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-3.5 px-4 rounded-xl transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:ring-offset-2 shadow-lg shadow-blue-500/20 hover:shadow-xl hover:shadow-blue-500/30 active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span class="flex items-center justify-center gap-2">
                        @if($loading)
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            در حال ارسال...
                        @else
                            ارسال لینک بازیابی
                        @endif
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
                    ارسال شد! ✅
                </h3>

                <p class="text-gray-600">
                    لینک بازیابی رمز عبور به شماره <span class="font-bold">{{ $phone }}</span> ارسال شد.
                    لطفا پیامک های خود را بررسی کنید.
                </p>

                <div class="pt-4">
                    <a href="{{ route('login') }}" class="text-blue-500 hover:text-blue-600 transition-colors duration-300 hover:underline flex items-center justify-center gap-1">
                        <span>↩️</span>
                        بازگشت به صفحه ورود
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
