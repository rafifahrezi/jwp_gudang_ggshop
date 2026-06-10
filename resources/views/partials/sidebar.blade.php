@props([
    'currentPage' => 'dashboard',
])

@php
    $user = auth()->user();

    $navItems = [
        [
            'id' => 'dashboard',
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'dashboard',
            'badge' => null,
            'roles' => ['admin', 'owner'],
        ],
        [
            'id' => 'barang-masuk',
            'label' => 'Barang Masuk',
            'route' => 'pages.masuk',
            'icon' => 'inbox',
            'badge' => null,
            'roles' => ['admin', 'owner'],
        ],
        [
            'id' => 'barang-keluar',
            'label' => 'Barang Keluar',
            'route' => 'pages.keluar',
            'icon' => 'outbox',
            'badge' => null,
            'roles' => ['admin', 'owner'],
        ],
        [
            'id' => 'persediaan',
            'label' => 'Persediaan Barang',
            'route' => 'pages.persediaan',
            'icon' => 'package',
            'badge' => $lowStockCount > 0 ? $lowStockCount : null,
            'roles' => ['admin', 'owner'],
        ],

        [
            'id' => 'laporan',
            'label' => 'Laporan',
            'route' => 'laporan',
            'icon' => 'chart',
            'badge' => null,
            'roles' => ['owner'],
        ],
    ];

    $masterItems = [
        [
            'label' => 'Kategori Data',
            'route' => 'master.index',
            'icon' => 'tag',
        ],
        [
            'label' => 'Daftar Barang',
            'route' => 'master.index',
            'icon' => 'list',
        ],
        [
            'label' => 'Manajemen Pengguna',
            'route' => 'master.index',
            'icon' => 'users',
        ],
    ];
@endphp

<aside x-data="sidebarData()"
    x-init="init()"
    class="flex flex-col h-full flex-shrink-0 transition-all duration-300"
    :style="{
        width: sidebarOpen ? '256px' : '72px',
        background: 'linear-gradient(180deg, #0F172A 0%, #1E293B 100%)',
        boxShadow: '4px 0 20px rgba(0,0,0,0.15)'
    }">

    {{-- Logo --}}
    <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10">

        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
            style="background: linear-gradient(135deg, #0EA5E9, #0284C7);">

            <svg class="w-[18px] h-[18px] text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9-4v4m0 0v4m0-4h4m-4 0H9">
                </path>

            </svg>
        </div>

        <template x-if="sidebarOpen">
            <div class="flex-1 min-w-0">
                <div class="text-white font-bold truncate text-[15px]">
                    SiPersedia
                </div>

                <div class="text-sky-400 truncate text-[10px]">
                    Manajemen Barang
                </div>
            </div>
        </template>

        {{-- Toggle --}}
        <button @click="toggleSidebar()"
            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/5 transition-all">

            <svg class="w-[18px] h-[18px] transition-transform duration-300"
                :style="`transform: rotate(${sidebarOpen ? '0deg' : '180deg'})`"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 19l-7-7 7-7">
                </path>

            </svg>

        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-4 px-2 space-y-1">
        @foreach ($navItems as $item)
            @if (in_array($user->role, $item['roles']))
                @php
                    $isActive = request()->routeIs($item['route']);
                @endphp

                <a href="{{ route($item['route']) }}"
                    class="group relative flex items-center rounded-xl transition-all duration-200"
                    :class="sidebarOpen
                        ? 'w-full gap-3 px-3 py-2.5 justify-start'
                        : 'w-11 h-11 justify-center mx-auto'"
                    style="{{ $isActive
                        ? 'background: linear-gradient(135deg, rgba(14,165,233,0.2), rgba(2,132,199,0.15)); border:1px solid rgba(14,165,233,0.3);'
                        : 'border:1px solid transparent;' }}">

                    {{-- ICON --}}
                    <div class="flex-shrink-0">
                        @if ($item['icon'] === 'dashboard')
                            <svg class="w-[18px] h-[18px] flex-shrink-0 transition-colors"
                            style="color: {{ $isActive ? '#0EA5E9' : '#94A3B8' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 16l4-4m0 0l4 4m-4-4V5">
                            </path>
                        </svg>
                        @elseif($item['icon'] === 'inbox')
                            <svg class="w-[18px] h-[18px] flex-shrink-0 transition-colors"
                            style="color: {{ $isActive ? '#0EA5E9' : '#94A3B8' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                            </path>
                        </svg>
                        @elseif($item['icon'] === 'outbox')
                            <svg class="w-[18px] h-[18px] flex-shrink-0 transition-colors"
                            style="color: {{ $isActive ? '#0EA5E9' : '#94A3B8' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8">
                            </path>
                        </svg>
                        @elseif($item['icon'] === 'package')
                            <svg class="w-[18px] h-[18px] flex-shrink-0 transition-colors"
                            style="color: {{ $isActive ? '#0EA5E9' : '#94A3B8' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9-4v4m0 0v4m0-4h4m-4 0H9">
                            </path>
                        </svg>
                        @elseif($item['icon'] === 'chart')
                            <svg class="w-[18px] h-[18px] flex-shrink-0 transition-colors"
                            style="color: {{ $isActive ? '#0EA5E9' : '#94A3B8' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                        @endif
                    </div>

                    {{-- Label --}}
                    <template x-if="sidebarOpen">
                        <div class="flex items-center justify-between flex-1 min-w-0">

                            <span class="truncate"
                                style="
                                    font-size: 13.5px;
                                    color: {{ $isActive ? '#E2E8F0' : '#94A3B8' }};
                                    font-weight: {{ $isActive ? '600' : '400' }};
                                ">
                                {{ $item['label'] }}
                            </span>

                            @if ($item['badge'])
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold text-white bg-sky-500">
                                    {{ $item['badge'] }}
                                </span>
                            @endif

                        </div>
                    </template>

                    {{-- Badge Mini --}}
                    @if ($item['badge'])
                        <template x-if="!sidebarOpen">
                            <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-sky-500"></span>
                        </template>
                    @endif

                </a>
            @endif
        @endforeach

        {{-- Divider --}}
        <div class="my-3 border-t border-white/10"></div>

        {{-- Master Menu --}}
        <div>
            <button @click="masterOpen = !masterOpen"
                class="w-full flex items-center rounded-xl transition-all duration-200"
                :class="sidebarOpen
                    ? 'gap-3 px-3 py-2.5 justify-start'
                    : 'w-11 h-11 justify-center mx-auto'"
                style="{{ request()->routeIs('master.*')
                    ? 'background: linear-gradient(135deg, rgba(14,165,233,0.2), rgba(2,132,199,0.15)); border:1px solid rgba(14,165,233,0.3);'
                    : 'border:1px solid transparent;' }}">

                <svg class="w-[18px] h-[18px]"
                    style="color: {{ request()->routeIs('master.*') ? '#0EA5E9' : '#94A3B8' }}"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 7v10a2 2 0 002 2h12a2 2 0 002-2V9">
                    </path>

                </svg>

                <template x-if="sidebarOpen">
                    <div class="flex items-center justify-between flex-1">

                        <span class="text-[13.5px]"
                            style="color: {{ request()->routeIs('master.*') ? '#E2E8F0' : '#94A3B8' }}">
                            Master Data
                        </span>

                        <svg class="w-4 h-4 text-slate-400 transition-transform"
                            :class="masterOpen ? 'rotate-90' : ''"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5l7 7-7 7">
                            </path>

                        </svg>

                    </div>
                </template>
            </button>

            {{-- Submenu --}}
            <div x-show="masterOpen && sidebarOpen"
                x-transition
                class="mt-2 ml-4 pl-3 border-l border-sky-500/20 space-y-1">

                @foreach ($masterItems as $sub)
                    <a href="{{ route($sub['route']) }}"
                        class="flex items-center gap-2 px-3 py-2 rounded-lg text-slate-400 hover:text-slate-200 hover:bg-white/5 transition-all text-[12.5px]">

                        {{ $sub['label'] }}

                    </a>
                @endforeach

            </div>
        </div>

    </nav>

    {{-- Footer --}}
    <div class="p-3 border-t border-white/10">

        <template x-if="sidebarOpen">
            <div class="flex items-center gap-3 px-3 py-2 mb-2 rounded-xl bg-white/5">
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0"
                    style="background: linear-gradient(135deg, #0EA5E9, #0284C7);">
                    <svg class="w-[14px] h-[14px] text-white" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-white text-[12px] font-semibold truncate">
                        {{ $user->name }}
                    </div>

                    <div class="text-slate-400 text-[10px] truncate">
                        {{ $user->email }}
                    </div>
                </div>

            </div>
        </template>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-all">

                <svg class="w-[16px] h-[16px]"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7">
                    </path>

                </svg>

                <template x-if="sidebarOpen">
                    <span class="text-[13px]">
                        Logout
                    </span>
                </template>

            </button>
        </form>

    </div>

</aside>

<script>
    function sidebarData() {
        return {
            sidebarOpen: true,
            masterOpen: false,

            init() {
                const savedSidebar = localStorage.getItem('sidebarOpen');

                if (savedSidebar !== null) {
                    this.sidebarOpen = savedSidebar === 'true';
                }

                if (window.location.pathname.includes('/master')) {
                    this.masterOpen = true;
                }
            },

            toggleSidebar() {
                this.sidebarOpen = !this.sidebarOpen;
                localStorage.setItem('sidebarOpen', this.sidebarOpen);
            },
        }
    }
</script>