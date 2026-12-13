<!-- Overlay untuk Mobile -->
<div id="overlay-sidebar" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden lg:hidden"></div>

<!-- Sidebar Admin -->
<aside id="sidebar-admin" class="fixed top-0 left-0 w-64 h-screen bg-white shadow-lg z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
    <!-- Header Sidebar -->
    <div class="p-6 border-b border-cyan-100 bg-cyan-50">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-800">SIPERAL</h1>
                <p class="text-sm text-gray-600 mt-1">Sistem Peminjaman Peralatan</p>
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
                <a href="<?= base_url('admin/dashboard') ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-cyan-50 group <?= (uri_string() == 'admin/dashboard') ? 'bg-cyan-500 text-white hover:bg-cyan-600' : 'text-gray-700' ?>">
                    <svg class="w-5 h-5 <?= (uri_string() == 'admin/dashboard') ? 'text-white' : 'text-cyan-500 group-hover:text-cyan-600' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>

            <!-- Data Master -->
            <li>
                <button type="button" 
                        onclick="toggleSubmenu('dataMaster')"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-cyan-50 text-gray-700 w-full group">
                    <svg class="w-5 h-5 text-cyan-500 group-hover:text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                    </svg>
                    <span class="font-medium flex-1 text-left">Data Master</span>
                    <svg id="dataMaster-icon" class="w-4 h-4 transition-transform text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <ul id="dataMaster-submenu" class="hidden mt-2 space-y-1">
                    <li>
                        <a href="<?= base_url('admin/user') ?>" 
                           class="flex items-center gap-3 px-4 py-2 ml-8 rounded-lg transition-all group <?= (strpos(uri_string(), 'admin/user') !== false) ? 'bg-cyan-50 border-l-4 border-cyan-500 text-cyan-700' : 'hover:bg-cyan-50 text-gray-600 hover:text-cyan-600' ?>">
                            <svg class="w-4 h-4 <?= (strpos(uri_string(), 'admin/user') !== false) ? 'text-cyan-600' : 'text-gray-500 group-hover:text-cyan-600' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span class="text-sm font-medium">User</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/alat') ?>" 
                           class="flex items-center gap-3 px-4 py-2 ml-8 rounded-lg transition-all group <?= (strpos(uri_string(), 'admin/alat') !== false) ? 'bg-cyan-50 border-l-4 border-cyan-500 text-cyan-700' : 'hover:bg-cyan-50 text-gray-600 hover:text-cyan-600' ?>">
                            <svg class="w-4 h-4 <?= (strpos(uri_string(), 'admin/alat') !== false) ? 'text-cyan-600' : 'text-gray-500 group-hover:text-cyan-600' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-sm font-medium">Alat</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/kategori') ?>" 
                           class="flex items-center gap-3 px-4 py-2 ml-8 rounded-lg transition-all group <?= (strpos(uri_string(), 'admin/kategori') !== false) ? 'bg-cyan-50 border-l-4 border-cyan-500 text-cyan-700' : 'hover:bg-cyan-50 text-gray-600 hover:text-cyan-600' ?>">
                            <svg class="w-4 h-4 <?= (strpos(uri_string(), 'admin/kategori') !== false) ? 'text-cyan-600' : 'text-gray-500 group-hover:text-cyan-600' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            <span class="text-sm font-medium">Kategori</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Transaksi -->
            <li>
                <button type="button" 
                        onclick="toggleSubmenu('transaksi')"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-cyan-50 text-gray-700 w-full group">
                    <svg class="w-5 h-5 text-cyan-500 group-hover:text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                    <span class="font-medium flex-1 text-left">Transaksi</span>
                    <svg id="transaksi-icon" class="w-4 h-4 transition-transform text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <ul id="transaksi-submenu" class="hidden mt-2 space-y-1">
                    <li>
                        <a href="<?= base_url('admin/peminjaman') ?>" 
                           class="flex items-center gap-3 px-4 py-2 ml-8 rounded-lg transition-all group <?= (strpos(uri_string(), 'admin/peminjaman') !== false) ? 'bg-cyan-50 border-l-4 border-cyan-500 text-cyan-700' : 'hover:bg-cyan-50 text-gray-600 hover:text-cyan-600' ?>">
                            <svg class="w-4 h-4 <?= (strpos(uri_string(), 'admin/peminjaman') !== false) ? 'text-cyan-600' : 'text-gray-500 group-hover:text-cyan-600' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <span class="text-sm font-medium">Peminjaman</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/pengembalian') ?>" 
                           class="flex items-center gap-3 px-4 py-2 ml-8 rounded-lg transition-all group <?= (strpos(uri_string(), 'admin/pengembalian') !== false) ? 'bg-cyan-50 border-l-4 border-cyan-500 text-cyan-700' : 'hover:bg-cyan-50 text-gray-600 hover:text-cyan-600' ?>">
                            <svg class="w-4 h-4 <?= (strpos(uri_string(), 'admin/pengembalian') !== false) ? 'text-cyan-600' : 'text-gray-500 group-hover:text-cyan-600' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            <span class="text-sm font-medium">Pengembalian</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Log Aktivitas -->
            <li>
                <a href="<?= base_url('admin/log-aktivitas') ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-cyan-50 group <?= (uri_string() == 'admin/log-aktivitas') ? 'bg-cyan-500 text-white hover:bg-cyan-600' : 'text-gray-700' ?>">
                    <svg class="w-5 h-5 <?= (uri_string() == 'admin/log-aktivitas') ? 'text-white' : 'text-cyan-500 group-hover:text-cyan-600' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium">Log Aktivitas</span>
                </a>
            </li>

            <!-- Logout -->
            <li class="mt-4 pt-4 border-t border-cyan-100">
                <a href="<?= base_url('logout') ?>" 
                   onclick="return confirm('Apakah Anda yakin ingin keluar?')"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-red-50 text-red-600 hover:bg-red-100 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="font-medium">Keluar</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Footer Sidebar -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-cyan-100 bg-cyan-50">
        <div class="flex items-center gap-3 px-4 py-3">
            <div class="w-10 h-10 rounded-full bg-cyan-500 flex items-center justify-center text-white font-bold">A</div>
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-800">Administrator</p>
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
        <h1 class="text-lg font-bold text-gray-800">SIPERAL</h1>
        <div class="w-6"></div> <!-- Spacer -->
    </div>
</nav>

<script>
    // Toggle Submenu Function
    function toggleSubmenu(menuId) {
        const submenu = document.getElementById(menuId + '-submenu');
        const icon = document.getElementById(menuId + '-icon');
        if (submenu && icon) {
            submenu.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }
    }

    // Keep submenu open based on current URL
    document.addEventListener('DOMContentLoaded', function() {
        const currentUrl = window.location.pathname;
        
        // Check if current page is under Data Master
        if (currentUrl.includes('/admin/user') || 
            currentUrl.includes('/admin/alat') || 
            currentUrl.includes('/admin/kategori')) {
            toggleSubmenu('dataMaster');
        }
        
        // Check if current page is under Transaksi
        if (currentUrl.includes('/admin/peminjaman') || 
            currentUrl.includes('/admin/pengembalian')) {
            toggleSubmenu('transaksi');
        }

        // Hamburger Menu Functionality
        const hamburger = document.getElementById('hamburger-menu');
        const sidebar = document.getElementById('sidebar-admin');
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