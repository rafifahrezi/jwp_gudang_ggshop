@props([
    'sidebarOpen' => true,
    'currentPage' => 'dashboard',
])

<aside class="flex flex-col h-full transition-all duration-300 flex-shrink-0" x-data="sidebarData()"
    
    style="width: {{ $sidebarOpen ? '256px' : '72px' }}; background: linear-gradient(180deg, #0F172A 0%, #1E293B 100%); box-shadow: 4px 0 20px rgba(0,0,0,0.15);">
    {{-- Logo --}}
    <div class="flex items-center gap-3 px-4 py-5 border-b" style="border-color: rgba(255,255,255,0.08);">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
            style="background: linear-gradient(135deg, #0EA5E9, #0284C7);">
            <svg class="w-[18px] h-[18px] text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9-4v4m0 0v4m0-4h4m-4 0H9">
                </path>
            </svg>
        </div>
        {{-- Brand --}}
        @if ($sidebarOpen)
            <div class="flex-1 min-w-0 transition-all duration-300">
                <div class="text-white font-bold truncate" style="font-size: 15px; line-height: 1.2;">
                    SiPersedia
                </div>
                <div class="text-sky-400 truncate" style="font-size: 10px;">
                    Manajemen Barang
                </div>
            </div>
        @endif

        {{-- Toggle Button --}}
        <button @click="toggleSidebar()"
            class="flex items-center justify-center rounded-lg transition-all duration-200 flex-shrink-0 text-slate-400 hover:text-white hover:bg-white/5"
            style="width: 32px; height: 32px;"
            :title="sidebarOpen ? 'Tutup Sidebar' : 'Buka Sidebar'">
            <svg class="w-[18px] h-[18px] transition-transform duration-300"
                :style="`transform: rotate(${sidebarOpen ? '0deg' : '180deg'})`"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
    </div>

    {{-- Nav Items --}}
    <nav class="flex-1 overflow-y-auto py-4 px-2 space-y-1">
        {{-- Main Navigation Items --}}
        @php
            $navItems = [
                [
                    'id' => 'dashboard',
                    'label' => 'Dashboard',
                    'icon' => 'dashboard',
                    'route' => 'dashboard',
                    'badge' => null,
                ],
                [
                    'id' => 'barang-masuk',
                    'label' => 'Barang Masuk',
                    'icon' => 'inbox',
                    'route' => 'pages.masuk',
                    'badge' => null,
                ],
                [
                    'id' => 'barang-keluar',
                    'label' => 'Barang Keluar',
                    'icon' => 'outbox',
                    'route' => 'pages.keluar',
                    'badge' => null,
                ],
                [
                    'id' => 'persediaan',
                    'label' => 'Persediaan Barang',
                    'icon' => 'package',
                    'route' => 'pages.sedia',
                    'badge' => $lowStockCount > 0 ? $lowStockCount : null,
                ],
                [
                    'id' => 'laporan',
                    'label' => 'Laporan',
                    'icon' => 'chart',
                    'route' => 'laporan',
                    'badge' => null,
                ],
            ];
        @endphp

        @foreach ($navItems as $item)
            @php
                $isActive = request()->routeIs($item['route']);
                $bgStyle = $isActive
                    ? 'background: linear-gradient(135deg, rgba(14,165,233,0.2), rgba(2,132,199,0.15)); border: 1px solid rgba(14,165,233,0.3);'
                    : 'background: transparent; border: 1px solid transparent;';
                $iconColor = $isActive ? '#0EA5E9' : '#94A3B8';
                $textColor = $isActive ? '#E2E8F0' : '#94A3B8';
                $fontWeight = $isActive ? 500 : 400;
            @endphp

            <a href="{{ route($item['route']) }}"
                class="flex items-center justify-center rounded-xl transition-all group relative flex-shrink-0"
                style="{{ $bgStyle }}; {{ $sidebarOpen ? 'width: 100%; gap: 12px; padding: 10px 12px;' : 'width: 44px; height: 44px;' }}"
                title="{{ $item['label'] }}">
                {{-- Icon --}}
                @switch($item['icon'])
                    @case('dashboard')
                        <svg class="w-[18px] h-[18px] flex-shrink-0 transition-colors" style="color: {{ $iconColor }};"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 16l4-4m0 0l4 4m-4-4V5">
                            </path>
                        </svg>
                    @break

                    @case('inbox')
                        <svg class="w-[18px] h-[18px] flex-shrink-0 transition-colors" style="color: {{ $iconColor }};"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                            </path>
                        </svg>
                    @break

                    @case('outbox')
                        <svg class="w-[18px] h-[18px] flex-shrink-0 transition-colors" style="color: {{ $iconColor }};"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8">
                            </path>
                        </svg>
                    @break

                    @case('package')
                        <svg class="w-[18px] h-[18px] flex-shrink-0 transition-colors" style="color: {{ $iconColor }};"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9-4v4m0 0v4m0-4h4m-4 0H9">
                            </path>
                        </svg>
                    @break

                    @case('chart')
                        <svg class="w-[18px] h-[18px] flex-shrink-0 transition-colors" style="color: {{ $iconColor }};"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    @break
                @endswitch

                @if ($sidebarOpen)
                    <span class="transition-colors flex-1 text-left"
                        style="font-size: 13.5px; color: {{ $textColor }}; font-weight: {{ $fontWeight }};">
                        {{ $item['label'] }}
                    </span>

                    @if ($item['badge'])
                        <span class="text-white rounded-full px-2 py-0.5"
                            style="font-size: 10px; background: #0EA5E9; font-weight: 600;">
                            {{ $item['badge'] }}
                        </span>
                    @endif
                @elseif($item['badge'])
                    <span class="absolute top-1 right-1 w-2 h-2 rounded-full" style="background: #0EA5E9;"></span>
                @endif
            </a>
        @endforeach

        {{-- Divider --}}
        <div class="my-3 mx-2 border-t" style="border-color: rgba(255,255,255,0.06);"></div>

        {{-- Master Data Expandable --}}
        <button onclick="toggleMasterData()"
            class="flex items-center justify-center rounded-xl transition-all flex-shrink-0"
            style="{{ request()->routeIs('master.*') ? 'background: linear-gradient(135deg, rgba(14,165,233,0.2), rgba(2,132,199,0.15)); border: 1px solid rgba(14,165,233,0.3);' : 'background: transparent; border: 1px solid transparent;' }}; {{ $sidebarOpen ? 'width: 100%; gap: 12px; padding: 10px 12px;' : 'width: 44px; height: 44px;' }}"
            title="Master Data">
            <svg class="w-[18px] h-[18px] flex-shrink-0"
                style="color: {{ request()->routeIs('master.*') ? '#0EA5E9' : '#94A3B8' }};" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 7v10a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-6.586a1 1 0 01-.707-.293l-2.414-2.414A2 2 0 006.586 3H6a2 2 0 00-2 2v2z">
                </path>
            </svg>

            @if ($sidebarOpen)
                <span
                    style="font-size: 13.5px; color: {{ request()->routeIs('master.*') ? '#E2E8F0' : '#94A3B8' }}; font-weight: {{ $currentPage === 'master' ? 500 : 400 }}; flex-1; text-left;">
                    Master Data
                </span>
                <svg id="master-chevron" class="w-[14px] h-[14px] text-slate-400 transition-transform flex-shrink-0"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                    </path>
                </svg>
            @endif
        </button>

        {{-- Master Data Submenu --}}
        @if ($sidebarOpen)
            <div id="master-submenu" class="hidden ml-4 pl-3 border-l space-y-0.5"
                style="border-color: rgba(14,165,233,0.2);">
                @php
                    $masterItems = [
                        ['label' => 'Kategori Data', 'icon' => 'tag', 'route' => 'master.index'],
                        ['label' => 'Daftar Barang', 'icon' => 'list', 'route' => 'master.index'],
                        ['label' => 'Manajemen Pengguna', 'icon' => 'users', 'route' => 'master.index'],
                    ];
                @endphp

                @foreach ($masterItems as $sub)
                    <a href="{{ route($sub['route']) }}"
                        class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-slate-400 hover:text-slate-200 hover:bg-white/5 transition-all"
                        style="font-size: 12.5px;">
                        @switch($sub['icon'])
                            @case('tag')
                                <svg class="w-[14px] h-[14px] flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                    </path>
                                </svg>
                            @break

                            @case('list')
                                <svg class="w-[14px] h-[14px] flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            @break

                            @case('users')
                                <svg class="w-[14px] h-[14px] flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 8.048M12 4.354L8.646 7.708m6.708 0L15.354 7.708M9 20h6a2 2 0 002-2v-1a6 6 0 00-12 0v1a2 2 0 002 2z">
                                    </path>
                                </svg>
                            @break
                        @endswitch
                        {{ $sub['label'] }}
                    </a>
                @endforeach
            </div>
        @endif
    </nav>

    {{-- Logout Section --}}
    <div class="p-3 border-t" style="border-color: rgba(255,255,255,0.08);">
        @if ($sidebarOpen)
            <div class="flex items-center gap-3 px-3 py-2 mb-2 rounded-xl"
                style="background: rgba(255,255,255,0.04);">
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0"
                    style="background: linear-gradient(135deg, #0EA5E9, #0284C7);">
                    <svg class="w-[14px] h-[14px] text-white" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-white truncate" style="font-size: 12px; font-weight: 600;">
                        {{ auth()->user()->name ?? 'Administrator' }}</div>
                    <div class="text-slate-400 truncate" style="font-size: 10px;">
                        {{ auth()->user()->email ?? 'admin@sipersedia.id' }}</div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-all">
                <svg class="w-[16px] h-[16px] flex-shrink-0" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                    </path>
                </svg>
                @if ($sidebarOpen)
                    <span style="font-size: 13px;">Logout</span>
                @endif
            </button>
        </form>
    </div>
</aside>

<script>
    function sidebarData() {
        return {
            sidebarOpen: localStorage.getItem('sidebarOpen') !== 'false',
            masterOpen: false,

            toggleSidebar() {
                this.sidebarOpen = !this.sidebarOpen;
                localStorage.setItem('sidebarOpen', this.sidebarOpen);
            },

            toggleMasterData() {
                this.masterOpen = !this.masterOpen;
            },

            init() {
                // Load sidebar state from localStorage
                const saved = localStorage.getItem('sidebarOpen');
                if (saved !== null) {
                    this.sidebarOpen = saved === 'true';
                }
            }
        }
    }
</script>
