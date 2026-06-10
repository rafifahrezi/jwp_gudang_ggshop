{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiPersedia') - Sistem Manajemen Persediaan Barang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            font-family: 'Inter', system-ui, sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        {{-- Sidebar --}}
        @include('partials.sidebar')

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col overflow-hidden">

            {{-- Top Navigation --}}
            @include('layouts.navigation')

            {{-- Page Content --}}
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')

                {{-- Breeze Component Support --}}
                {{ $slot ?? '' }}
            </main>
        </div>

        {{-- Notification Overlay --}}
        <div id="notif-overlay" class="hidden fixed inset-0 z-40" onclick="toggleNotifications()"></div>
    </div>

    <script>
        // =========================
        // Sidebar Toggle
        // =========================
        function toggleSidebar() {

            const sidebar = document.getElementById('sidebar');
            const logoText = document.getElementById('logo-text');
            const chevronIcon = document.getElementById('chevron-icon');
            const navLabels = document.querySelectorAll('.nav-label');
            const navBadges = document.querySelectorAll('.nav-badge');
            const userProfile = document.getElementById('user-profile');
            const masterSubmenu = document.getElementById('master-submenu');

            if (!sidebar) return;

            const isOpen = sidebar.style.width === '256px';

            sidebar.style.width = isOpen ? '72px' : '256px';

            if (logoText) {
                logoText.style.display = isOpen ? 'none' : 'block';
            }

            if (chevronIcon) {
                chevronIcon.style.transform = isOpen ?
                    'rotate(180deg)' :
                    'rotate(0deg)';
            }

            navLabels.forEach(label => {
                label.style.display = isOpen ? 'none' : 'block';
            });

            navBadges.forEach(badge => {
                badge.style.display = isOpen ? 'none' : 'block';
            });

            if (userProfile) {
                userProfile.style.display = isOpen ? 'none' : 'flex';
            }

            if (masterSubmenu && isOpen) {
                masterSubmenu.style.display = 'none';
            }

            localStorage.setItem('sidebarOpen', !isOpen);
        }

        // =========================
        // Master Menu Toggle
        // =========================
        function toggleMasterData() {

            const submenu = document.getElementById('master-submenu');
            const chevron = document.getElementById('master-chevron');

            if (!submenu || !chevron) return;

            submenu.style.display =
                submenu.style.display === 'none' ?
                'block' :
                'none';

            chevron.style.transform =
                submenu.style.display === 'none' ?
                'rotate(0deg)' :
                'rotate(90deg)';
        }

        // =========================
        // Notifications Toggle
        // =========================
        function toggleNotifications() {

            const dropdown = document.getElementById('notif-dropdown');
            const overlay = document.getElementById('notif-overlay');

            if (!dropdown || !overlay) return;

            dropdown.classList.toggle('hidden');
            overlay.classList.toggle('hidden');
        }

        // =========================
        // Restore Sidebar State
        // =========================
        window.addEventListener('load', () => {

            const sidebarOpen =
                localStorage.getItem('sidebarOpen') !== 'false';

            if (!sidebarOpen) {
                toggleSidebar();
            }
        });

        // =========================
        // Close Notification Outside Click
        // =========================
        document.addEventListener('click', (e) => {

            const dropdown = document.getElementById('notif-dropdown');
            const overlay = document.getElementById('notif-overlay');

            // Jika dropdown tidak ada, stop
            if (!dropdown || !overlay) return;

            const notifBtn = e.target.closest(
                'button[onclick*="toggleNotifications"]'
            );

            // Jika klik di luar dropdown
            if (!notifBtn && !dropdown.contains(e.target)) {

                dropdown.classList.add('hidden');
                overlay.classList.add('hidden');
            }
        });
    </script>

</body>

</html>
