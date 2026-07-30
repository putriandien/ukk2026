<!-- Overlay untuk Mobile -->
<div id="overlay-sidebar" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden lg:hidden"></div>

<!-- Sidebar Petugas -->
<aside id="sidebar-petugas" class="fixed top-0 left-0 w-64 h-screen bg-white shadow-lg z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
    <!-- Header Sidebar -->
    <div class="p-6 border-b border-pink-200 bg-pink-50">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Portal Petugas</h1>
                <p class="text-sm text-gray-600 mt-1">Sistem Peminjaman</p>
            </div>
            <!-- Close Button (Mobile Only) -->
            <button id="close-sidebar" class="lg:hidden text-gray-600 hover:text-gray-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Menu Navigation -->
    <nav class="p-4 overflow-y-auto h-[calc(100vh-220px)]">
        <ul class="space-y-2">
            <!-- Dashboard -->
            <li>
                <a href="<?= base_url('petugas/dashboard') ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-pink-50 <?= (uri_string() == 'petugas/dashboard') ? 'bg-pink-500 text-white hover:bg-pink-600' : 'text-gray-700' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>

            <!-- Daftar Peminjaman Masuk -->
            <li>
                <a href="<?= base_url('petugas/peminjaman') ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-pink-50 <?= (uri_string() == 'petugas/peminjaman') ? 'bg-pink-500 text-white hover:bg-pink-600' : 'text-gray-700' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <span class="font-medium">Daftar Peminjaman Masuk</span>
                </a>
            </li>

            <!-- Daftar Pengembalian -->
            <li>
                <a href="<?= base_url('petugas/pengembalian') ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-pink-50 <?= (uri_string() == 'petugas/pengembalian') ? 'bg-pink-500 text-white hover:bg-pink-600' : 'text-gray-700' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span class="font-medium">Daftar Pengembalian</span>
                </a>
            </li>

            <!-- Laporan -->
            <li>
                <a href="<?= base_url('petugas/laporan') ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-pink-50 <?= (uri_string() == 'petugas/laporan') ? 'bg-pink-500 text-white hover:bg-pink-600' : 'text-gray-700' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="font-medium">Laporan</span>
                </a>
            </li>

            <!-- Logout -->
            <li class="mt-4 pt-4 border-t border-pink-200">
                <a href="<?= base_url('auth/logout') ?>" 
                   onclick="return confirm('Apakah Anda yakin ingin keluar?')"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-red-50 text-red-600 hover:bg-red-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="font-medium">Keluar</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Footer Sidebar -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-pink-200 bg-pink-50">
        <div class="flex items-center gap-3 px-4 py-3">
            <div class="w-10 h-10 rounded-full bg-pink-500 flex items-center justify-center text-white font-bold">P</div>
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-800">Petugas</p>
                <p class="text-xs text-gray-600">Admin</p>
            </div>
        </div>
    </div>
</aside>

<!-- Top Navigation Bar (Mobile) - Hamburger Menu -->
<nav class="lg:hidden bg-white shadow-md fixed top-0 left-0 right-0 z-20">
    <div class="flex items-center justify-between p-4">
        <!-- Hamburger Menu Button -->
        <button id="hamburger-menu" class="text-gray-600 hover:text-gray-800">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800">Portal Petugas</h1>
        <div class="w-6"></div> <!-- Spacer -->
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hamburger Menu Functionality
        const hamburger = document.getElementById('hamburger-menu');
        const sidebar = document.getElementById('sidebar-petugas');
        const overlay = document.getElementById('overlay-sidebar');
        const closeBtn = document.getElementById('close-sidebar');

        // Open sidebar
        hamburger?.addEventListener('click', function() {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        });

        // Close sidebar
        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        closeBtn?.addEventListener('click', closeSidebar);
        overlay?.addEventListener('click', closeSidebar);

        // Close on window resize to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                closeSidebar();
            }
        });
    });
</script>

<!-- Pastikan menambahkan margin pada konten utama -->
<!-- <main class="lg:ml-64 mt-16 lg:mt-0 p-4 lg:p-8"> -->
<!--     Konten halaman di sini -->
<!-- </main> -->