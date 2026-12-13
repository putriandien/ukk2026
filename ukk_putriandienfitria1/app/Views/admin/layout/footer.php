<!-- Main JS -->
<script>
    // Toggle Sidebar on Mobile
    const toggleSidebar = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');

    toggleSidebar.addEventListener('click', function() {
        sidebar.classList.toggle('-translate-x-full');
    });

    // Toggle Submenu Function
    function toggleSubmenu(menuId) {
        const submenu = document.getElementById(menuId + '-submenu');
        const icon = document.getElementById(menuId + '-icon');
        submenu.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const isClickInside = sidebar.contains(event.target) || toggleSidebar.contains(event.target);
        if (!isClickInside && window.innerWidth < 1024) {
            sidebar.classList.add('-translate-x-full');
        }
    });
</script>
</body>
</html>
