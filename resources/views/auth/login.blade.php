<x-guest-layout>
    <div class="min-h-screen w-full flex items-center justify-center relative overflow-hidden"
        style="font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #0c1a2e 0%, #0f2d4a 40%, #1a4a72 100%);">

        {{-- Animated background shapes --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            {{-- Radial gradients --}}
            <div class="absolute -top-20 -left-20 w-96 h-96 rounded-full opacity-10"
                style="background: radial-gradient(circle, #0EA5E9, transparent);"></div>
            <div class="absolute top-1/3 -right-20 w-80 h-80 rounded-full opacity-10"
                style="background: radial-gradient(circle, #38BDF8, transparent);"></div>
            <div class="absolute -bottom-20 left-1/3 w-72 h-72 rounded-full opacity-10"
                style="background: radial-gradient(circle, #0EA5E9, transparent);"></div>

            {{-- Warehouse grid lines --}}
            <svg class="absolute inset-0 w-full h-full opacity-5" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="grid" width="60" height="60" patternUnits="userSpaceOnUse">
                        <path d="M 60 0 L 0 0 0 60" fill="none" stroke="#0EA5E9" stroke-width="1" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
            </svg>

            {{-- Floating icons --}}
            <div class="absolute top-16 left-16 opacity-20 text-sky-400">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m0 0v10l8 4"></path>
                </svg>
            </div>
            <div class="absolute top-32 right-24 opacity-20 text-sky-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="absolute bottom-24 left-32 opacity-20 text-sky-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m0 0v10l8 4"></path>
                </svg>
            </div>
        </div>

        {{-- Login Card --}}
        <div class="relative z-10 w-full max-w-md mx-4">
            <div class="rounded-2xl p-8 shadow-2xl"
                style="background: rgba(255,255,255,0.07); backdrop-filter: blur(24px); border: 1px solid rgba(255,255,255,0.15);">

                {{-- Logo & Company --}}
                <div class="flex flex-col items-center mb-8">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-4 shadow-lg"
                        style="background: linear-gradient(135deg, #0EA5E9, #0284C7);">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m0 0v10l8 4"></path>
                        </svg>
                    </div>
                    <h1 class="text-white text-center mb-1" style="font-size: 22px; font-weight: 700;">Good Gaming Dashboard
                    </h1>
                    <p class="text-sky-300 text-center" style="font-size: 13px;">Sistem Manajemen Persediaan Barang
                    </p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status class="mb-4" :status="session('status')" />

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Username/Email --}}
                    <div>
                        <label for="email" class="block text-sky-200 mb-2"
                            style="font-size: 13px; font-weight: 500;">Username</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-sky-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <input id="email" type="email" name="email" :value="old('email')" required autofocus
                                autocomplete="username" placeholder="Masukkan username"
                                class="w-full pl-10 pr-4 py-3 rounded-xl text-white placeholder-sky-400/60 outline-none transition-all"
                                style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); font-size: 14px;"
                                @focus="$event.target.style.border = '1px solid #0EA5E9'"
                                @blur="$event.target.style.border = '1px solid rgba(255,255,255,0.15)'" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sky-200 mb-2"
                            style="font-size: 13px; font-weight: 500;">Password</label>
                        <div class="relative" x-data="{ showPassword: false }">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-sky-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required
                                autocomplete="current-password" placeholder="Masukkan password"
                                class="w-full pl-10 pr-10 py-3 rounded-xl text-white placeholder-sky-400/60 outline-none transition-all"
                                style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); font-size: 14px;"
                                @focus="$event.target.style.border = '1px solid #0EA5E9'"
                                @blur="$event.target.style.border = '1px solid rgba(255,255,255,0.15)'" />
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-sky-400 hover:text-sky-200 transition-colors">
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                <svg x-show="showPassword" class="w-4 h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-4.803m5.596-3.856a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.172 9.172L21 21m-12-12l.001-.001M21 21L9 9m12 12l-.001-.001M9 9l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        {{-- <x-input-error :messages="$errors->get('password')" class="mt-2" /> --}}
                    </div>

                    {{-- Error Messages --}}
                    @if ($errors->any())
                        <div class="rounded-lg px-4 py-3"
                            style="background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3);">
                            <p class="text-red-400" style="font-size: 13px;">
                                @foreach ($errors->all() as $error)
                                    {{ $error }}<br>
                                @endforeach
                            </p>
                        </div>
                    @endif

                    {{-- Remember Me & Forgot Password --}}
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="w-4 h-4 rounded accent-sky-500" />
                            <span class="text-sky-200" style="font-size: 13px;">Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sky-400 hover:text-sky-200 transition-colors"
                                style="font-size: 13px;">Lupa password?</a>
                        @endif
                    </div>

                    {{-- Login Button --}}
                    <button type="submit"
                        class="w-full py-3 rounded-xl text-white font-semibold transition-all hover:opacity-90 active:scale-95 disabled:opacity-70"
                        style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 15px; box-shadow: 0 4px 20px rgba(14,165,233,0.35);">
                        Masuk
                    </button>
                </form>
            </div>

            {{-- Footer --}}
            <p class="text-center text-sky-400/40 mt-4" style="font-size: 11px;">
                © 2026 Good Gaming Dashboard. All rights reserved.
            </p>
        </div>
    </div>

    {{-- Alpine.js untuk toggle password --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</x-guest-layout>