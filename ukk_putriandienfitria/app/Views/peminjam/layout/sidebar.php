<!-- Sidebar Peminjam -->
<aside id="sidebar" class="fixed top-0 left-0 w-64 h-screen bg-white shadow-lg z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
    <!-- Header Sidebar -->
    <div class="p-6 border-b border-purple-200 bg-gradient-to-r from-purple-50 to-indigo-50">
        <h1 class="text-xl font-bold text-gray-800">Portal Peminjam</h1>
        <p class="text-sm text-gray-600 mt-1">Sistem Peminjaman</p>
    </div>

    <!-- Menu Navigation -->
    <nav class="p-4">
        <ul class="space-y-2">
            <!-- Dashboard -->
            <li>
                <a href="<?= base_url('peminjam/dashboard') ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-purple-50 <?= (uri_string() == 'peminjam/dashboard' || uri_string() == 'peminjam') ? 'bg-gradient-to-r from-purple-500 to-indigo-500 text-white hover:from-purple-600 hover:to-indigo-600' : 'text-gray-700' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>

            <!-- Daftar Alat -->
            <li>
                <a href="<?= base_url('peminjam/alat') ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-purple-50 <?= (strpos(uri_string(), 'peminjam/alat') !== false) ? 'bg-gradient-to-r from-purple-500 to-indigo-500 text-white hover:from-purple-600 hover:to-indigo-600' : 'text-gray-700' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    <span class="font-medium">Daftar Alat</span>
                </a>
            </li>

            <!-- Riwayat Peminjaman -->
            <li>
                <a href="<?= base_url('peminjam/peminjaman') ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-purple-50 <?= (strpos(uri_string(), 'peminjam/peminjaman') !== false) ? 'bg-gradient-to-r from-purple-500 to-indigo-500 text-white hover:from-purple-600 hover:to-indigo-600' : 'text-gray-700' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="font-medium">Riwayat Peminjaman</span>
                </a>
            </li>

            <!-- Pengembalian -->
            <li>
                <a href="<?= base_url('peminjam/pengembalian') ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-purple-50 <?= (strpos(uri_string(), 'peminjam/pengembalian') !== false) ? 'bg-gradient-to-r from-purple-500 to-indigo-500 text-white hover:from-purple-600 hover:to-indigo-600' : 'text-gray-700' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span class="font-medium">Pengembalian</span>
                </a>
            </li>

            <!-- Logout -->
            <li class="mt-4 pt-4 border-t border-purple-200">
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

    <!-- Footer Sidebar (Optional) -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-purple-200 bg-gradient-to-r from-purple-50 to-indigo-50">
        <div class="flex items-center gap-3 px-4 py-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-indigo-500 flex items-center justify-center text-white font-bold">
                <?= strtoupper(substr(session()->get('name') ?? 'U', 0, 1)) ?>
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-800"><?= session()->get('name') ?? 'Peminjam' ?></p>
                <p class="text-xs text-gray-600">User</p>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile Hamburger Button -->
<button id="hamburger" class="lg:hidden fixed top-4 left-4 z-50 p-2 rounded-lg bg-white shadow-md hover:bg-purple-50 transition-colors">
    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
    </svg>
</button>

<!-- Overlay untuk mobile -->
<div id="overlay" class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-30 hidden"></div>

<!-- JavaScript untuk toggle sidebar mobile -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const hamburger = document.getElementById('hamburger');
    const overlay = document.getElementById('overlay');

    // Toggle sidebar
    hamburger.addEventListener('click', function() {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    });

    // Close sidebar saat klik overlay
    overlay.addEventListener('click', function() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    });

    // Close sidebar saat klik link (untuk mobile)
    const sidebarLinks = sidebar.querySelectorAll('a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 1024) { // lg breakpoint
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        });
    });
});
</script>

<!-- Pastikan menambahkan margin-left pada konten utama -->
<!-- <main class="lg:ml-64 p-4 lg:p-8"> -->
<!--     Konten halaman di sini -->
<!-- </main> -->