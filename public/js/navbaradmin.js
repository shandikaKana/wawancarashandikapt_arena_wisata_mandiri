document.addEventListener('DOMContentLoaded', function () {
    const notifToggle = document.getElementById('notifDropdownToggle');
    const notifMenu = document.getElementById('notifDropdownMenu');
    
    const profileToggle = document.getElementById('profileDropdownToggle');
    const profileMenu = document.getElementById('profileDropdownMenu');

    // Toggle Dropdown Notifikasi
    if (notifToggle && notifMenu) {
        notifToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            if (profileMenu) profileMenu.classList.remove('show');
            notifMenu.classList.toggle('show');
        });
    }

    // Toggle Dropdown Profil
    if (profileToggle && profileMenu) {
        profileToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            if (notifMenu) notifMenu.classList.remove('show');
            profileMenu.classList.toggle('show');
        });
    }

    // Tutup Dropdown jika klik di luar
    document.addEventListener('click', function (e) {
        if (notifMenu && !notifMenu.contains(e.target) && !notifToggle.contains(e.target)) {
            notifMenu.classList.remove('show');
        }
        if (profileMenu && !profileMenu.contains(e.target) && !profileToggle.contains(e.target)) {
            profileMenu.classList.remove('show');
        }
    });
});