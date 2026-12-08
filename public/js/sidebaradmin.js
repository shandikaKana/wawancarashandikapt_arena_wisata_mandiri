document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    // Toggle Buka/Tutup Sidebar
    function openSidebar() {
        if (window.innerWidth < 992) {
            document.body.classList.add('sidebar-open');
            if (sidebarOverlay) sidebarOverlay.classList.add('show');
        } else {
            document.body.classList.remove('sidebar-closed');
        }
    }

    function closeSidebar() {
        if (window.innerWidth < 992) {
            document.body.classList.remove('sidebar-open');
            if (sidebarOverlay) sidebarOverlay.classList.remove('show');
        } else {
            document.body.classList.add('sidebar-closed');
        }
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            if (window.innerWidth < 992) {
                if (document.body.classList.contains('sidebar-open')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            } else {
                document.body.classList.toggle('sidebar-closed');
            }
        });
    }

    if (sidebarCloseBtn) {
        sidebarCloseBtn.addEventListener('click', closeSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    // Toggle Dropdown Submenu di Sidebar
    const dropdownBtns = document.querySelectorAll('.dropdown-toggle-btn');
    dropdownBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const parentItem = this.closest('.sidebar-menu-item');
            
            // Tutup dropdown lain jika hanya ingin 1 yang terbuka sekaligus (Opsional)
            document.querySelectorAll('.sidebar-menu-item.has-dropdown').forEach(item => {
                if (item !== parentItem) {
                    item.classList.remove('open');
                }
            });

            parentItem.classList.toggle('open');
        });
    });
});