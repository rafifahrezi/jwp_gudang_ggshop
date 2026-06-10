<nav x-data="{ open: false }"
    class="bg-white border-b border-slate-200 shadow-sm">

    {{-- Top Navigation --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- Left Section --}}
            <div class="flex items-center gap-8">
                {{-- Breadcrumb --}}
                <div class="hidden md:flex items-center gap-2">

                    @php
                        $segments = request()->segments();
                    @endphp

                    <span class="text-slate-400 text-[13px]">
                        Home
                    </span>

                    @foreach ($segments as $segment)
                        <svg class="w-3.5 h-3.5 text-slate-300"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5l7 7-7 7" />
                        </svg>

                        <span
                            class="{{ $loop->last ? 'text-slate-900 font-semibold' : 'text-slate-400' }}"
                            style="font-size: 13px;">
                            {{ ucfirst(str_replace('-', ' ', $segment)) }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Right Section --}}
            <div class="hidden sm:flex sm:items-center gap-4">

                {{-- Dashboard Link --}}
                <x-nav-link
                    :href="route('dashboard')"
                    :active="request()->routeIs('dashboard')"
                    class="text-sm dark:text-black">
                    Dashboard
                </x-nav-link>

                {{-- User Dropdown --}}
                <x-dropdown align="right" width="56">

                    <x-slot name="trigger">
                        <button
                            class="flex items-center gap-3 px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition">

                            {{-- Avatar --}}
                            <div
                                class="w-9 h-9 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center font-semibold text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            {{-- User Info --}}
                            <div class="text-left hidden lg:block">
                                <div class="text-sm font-semibold text-slate-700">
                                    {{ Auth::user()->name }}
                                </div>
                                <div class="text-[11px] text-slate-400">
                                    {{ Auth::user()->email }}
                                </div>
                            </div>

                            {{-- Arrow --}}
                            <svg class="w-4 h-4 text-slate-400"
                                fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        {{-- Profile --}}
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>

                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Mobile Hamburger --}}
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition">

                    <svg class="h-6 w-6"
                        stroke="currentColor"
                        fill="none"
                        viewBox="0 0 24 24">

                        <path
                            :class="{ 'hidden': open, 'inline-flex': !open }"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />

                        <path
                            :class="{ 'hidden': !open, 'inline-flex': open }"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div :class="{ 'block': open, 'hidden': !open }"
        class="hidden sm:hidden border-t border-slate-100 bg-white">

        {{-- Mobile Links --}}
        <div class="pt-2 pb-3 space-y-1 px-4">

            <x-responsive-nav-link
                :href="route('dashboard')"
                :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('profile.edit')">
                Profile
            </x-responsive-nav-link>

        </div>

        {{-- User Info --}}
        <div class="border-t border-slate-100 px-4 py-4">

            <div class="flex items-center gap-3 mb-4">

                <div
                    class="w-10 h-10 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center font-semibold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div>
                    <div class="text-sm font-semibold text-slate-800">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="text-xs text-slate-400">
                        {{ Auth::user()->email }}
                    </div>
                </div>
            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-responsive-nav-link
                    :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    Log Out
                </x-responsive-nav-link>
            </form>

        </div>
    </div>
</nav>