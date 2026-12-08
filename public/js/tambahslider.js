document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('image');
    const previewWrapper = document.getElementById('previewWrapper');
    const previewImg = document.getElementById('img-preview');
    const activeSwitch = document.getElementById('is_active');
    const activeStatusText = document.getElementById('activeStatusText');
    const form = document.getElementById('sliderCreateForm');
    const submitBtn = document.getElementById('submitBtn');

    if (imageInput && previewImg && previewWrapper) {
        imageInput.addEventListener('change', function (event) {
            const file = event.target.files && event.target.files[0];
            if (!file) {
                previewImg.src = '';
                previewWrapper.style.display = 'none';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewWrapper.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    if (activeSwitch && activeStatusText) {
        activeSwitch.addEventListener('change', function () {
            activeStatusText.textContent = this.checked ? 'Aktif' : 'Nonaktif';
        });
    }

    if (form && submitBtn) {
        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...';
        });
    }
});