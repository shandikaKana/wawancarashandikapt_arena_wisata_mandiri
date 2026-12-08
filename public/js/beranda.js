document.addEventListener('DOMContentLoaded', () => {
    // 1. ACCORDION MODUL YANG DIPELAJARI
    const accordionHeaders = document.querySelectorAll('.accordion-header');

    accordionHeaders.forEach(header => {
        header.addEventListener('click', () => {
            const card = header.closest('.accordion-card');
            if (card) {
                card.classList.toggle('active');
            }
        });
    });

    // 2. TAB NAVIGATION SCROLLSPY & CLICK ACTIVE STATE
    const tabLinks = document.querySelectorAll('.tab-link');
    const sections = document.querySelectorAll('.content-section');

    tabLinks.forEach(link => {
        link.addEventListener('click', function () {
            tabLinks.forEach(item => item.classList.remove('active'));
            this.classList.add('active');
        });
    });

    const handleScrollSpy = () => {
        let currentSection = '';
        const scrollPosition = window.scrollY + 150;

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;

            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                currentSection = section.getAttribute('id');
            }
        });

        if (currentSection) {
            tabLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${currentSection}`) {
                    link.classList.add('active');
                }
            });
        }
    };

    window.addEventListener('scroll', handleScrollSpy, { passive: true });
    handleScrollSpy();

    // 3. FORM PENDAFTARAN SUBMIT HANDLER
    const formPendaftaran = document.getElementById('formPendaftaran');
    if (formPendaftaran) {
        formPendaftaran.addEventListener('submit', (e) => {
            e.preventDefault();
            const namaInput = document.getElementById('nama_lengkap');
            const sertifikasiInput = document.getElementById('jenis_sertifikasi');

            const nama = namaInput ? namaInput.value.trim() : 'Peserta';
            const sertifikasi = sertifikasiInput ? sertifikasiInput.value.trim() : 'Pelatihan';

            alert(`Terima kasih, ${nama}! Pendaftaran untuk pelatihan "${sertifikasi}" telah berhasil dikirim.`);
            formPendaftaran.reset();
        });
    }
});