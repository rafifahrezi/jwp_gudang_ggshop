{{-- resources/views/layouts/guest.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SiPersedia') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            * {
                font-family: 'Inter', sans-serif;
            }

            body {
                margin: 0;
                padding: 0;
            }

            /* Smooth transitions */
            input, button, select, textarea {
                transition: all 0.3s ease;
            }

            /* Custom scrollbar */
            ::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }

            ::-webkit-scrollbar-track {
                background: rgba(255, 255, 255, 0.1);
            }

            ::-webkit-scrollbar-thumb {
                background: rgba(14, 165, 233, 0.5);
                border-radius: 4px;
            }

            ::-webkit-scrollbar-thumb:hover {
                background: rgba(14, 165, 233, 0.8);
            }
        </style>
    </head>
    <body class="antialiased" style="background: linear-gradient(135deg, #0c1a2e 0%, #0f2d4a 40%, #1a4a72 100%); min-height: 100vh; margin: 0; padding: 0;">
        {{-- Animated background shapes --}}
        <div class="fixed inset-0 overflow-hidden pointer-events-none" style="z-index: 0;">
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

        {{-- Main Content --}}
        <div class="relative z-10 min-h-screen flex flex-col items-center justify-center px-4 py-6 sm:py-0">
            {{-- Logo Section (Optional - dapat dihapus jika tidak perlu) --}}
            @if (false)
                <div class="mb-6">
                    <a href="/">
                        <x-application-logo class="w-16 h-16 fill-current text-sky-400" />
                    </a>
                </div>
            @endif

            {{-- Content Slot --}}
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </div>

        {{-- Alpine.js --}}
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </body>
</html>