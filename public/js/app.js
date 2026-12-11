/*
|--------------------------------------------------------------------------
| KakTutor - JavaScript kecil untuk interaksi UI (tanpa framework)
|--------------------------------------------------------------------------
*/
document.addEventListener('DOMContentLoaded', function () {
    // 1. Tampilkan semua toast notifikasi (flash message dari session).
    document.querySelectorAll('.toast').forEach(function (el) {
        new bootstrap.Toast(el, { delay: 6000 }).show();
    });

    // 2. Tombol lihat/sembunyikan kata sandi.
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.dataset.togglePassword);
            if (!input) return;

            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', show ? 'true' : 'false');

            var icon = button.querySelector('.bi');
            if (icon) {
                icon.classList.toggle('bi-eye', !show);
                icon.classList.toggle('bi-eye-slash', show);
            }
        });
    });

    // 3. Pratinjau gambar sebelum upload. Pakai: data-preview-target="#id-img".
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.querySelector(input.dataset.previewTarget);
            var file = input.files && input.files[0];
            if (!target || !file || !file.type.startsWith('image/')) return;

            var reader = new FileReader();
            reader.onload = function (e) {
                target.innerHTML = '';
                var img = document.createElement('img');
                img.src = e.target.result;
                img.alt = '';
                target.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });

    // 4. Konfirmasi sebelum submit form berbahaya. Pakai: <form data-confirm="Yakin?">.
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    // 5. Modal konfirmasi hapus. Tombol cukup diberi data-delete-url (+ opsional judul & pesan).
    var deleteModalEl = document.getElementById('confirmDeleteModal');
    if (deleteModalEl) {
        var deleteModal = new bootstrap.Modal(deleteModalEl);
        var deleteForm = document.getElementById('confirmDeleteForm');
        var deleteTitle = document.getElementById('confirmDeleteTitle');
        var deleteMessage = document.getElementById('confirmDeleteMessage');
        var defaultTitle = deleteTitle.textContent;
        var defaultMessage = deleteMessage.textContent;

        document.addEventListener('click', function (event) {
            var trigger = event.target.closest('[data-delete-url]');
            if (!trigger) return;

            event.preventDefault();
            deleteForm.action = trigger.dataset.deleteUrl;
            deleteTitle.textContent = trigger.dataset.deleteTitle || defaultTitle;
            deleteMessage.textContent = trigger.dataset.deleteMessage || defaultMessage;
            deleteForm.querySelectorAll('button[type="submit"]').forEach(function (btn) { btn.disabled = false; });
            deleteModal.show();
        });
    }

    // 5b. Buka modal otomatis (mis. modal berisi form yang gagal validasi). Pakai: <div class="modal" data-show-on-load>.
    document.querySelectorAll('.modal[data-show-on-load]').forEach(function (el) {
        bootstrap.Modal.getOrCreateInstance(el).show();
    });

    // 6. Kirim form filter otomatis saat dropdown filter diganti. Pakai: <select data-auto-submit>.
    document.querySelectorAll('select[data-auto-submit]').forEach(function (select) {
        select.addEventListener('change', function () {
            select.form.submit();
        });
    });

    // 7. Tampilkan bagian form hanya untuk pilihan tertentu.
    //    Pakai: <div data-show-when="teaching_mode" data-show-values="offline,both">.
    document.querySelectorAll('[data-show-when]').forEach(function (section) {
        var inputs = document.querySelectorAll('[name="' + section.dataset.showWhen + '"]');
        var values = section.dataset.showValues.split(',');

        function refresh() {
            var current = '';
            inputs.forEach(function (input) {
                if ((input.type === 'radio' || input.type === 'checkbox') ? input.checked : true) current = input.value;
            });
            section.hidden = values.indexOf(current) === -1;
        }

        inputs.forEach(function (input) { input.addEventListener('change', refresh); });
        refresh();
    });

    // 8. Penghitung karakter textarea. Pakai: <textarea maxlength="2000" data-char-count="id-penampung">.
    document.querySelectorAll('textarea[data-char-count]').forEach(function (textarea) {
        var output = document.getElementById(textarea.dataset.charCount);
        if (!output) return;
        var max = parseInt(textarea.getAttribute('maxlength'), 10);

        function refresh() {
            var length = textarea.value.length;
            output.textContent = length + ' / ' + max;
            output.classList.toggle('is-low', max - length <= 50);
        }

        textarea.addEventListener('input', refresh);
        refresh();
    });

    // 9. Pratinjau jam selesai slot. Pakai: <input type="time" data-end-preview="id-penampung" data-duration="90">.
    document.querySelectorAll('input[data-end-preview]').forEach(function (input) {
        var output = document.getElementById(input.dataset.endPreview);
        if (!output) return;
        var duration = parseInt(input.dataset.duration, 10);

        function refresh() {
            var match = /^(\d{2}):(\d{2})/.exec(input.value);
            if (!match) { output.hidden = true; return; }
            var total = parseInt(match[1], 10) * 60 + parseInt(match[2], 10) + duration;
            var pad = function (n) { return String(n).padStart(2, '0'); };
            output.hidden = false;
            output.querySelector('[data-end-time]').textContent = pad(Math.floor(total / 60) % 24) + ':' + pad(total % 60);
        }

        input.addEventListener('input', refresh);
        refresh();
    });

    // 10. Form booking: hitung jumlah sesi & total harga dari slot yang dicentang.
    document.querySelectorAll('form[data-booking-form]').forEach(function (form) {
        var price = parseInt(form.dataset.price, 10);
        var max = parseInt(form.dataset.max, 10);
        var thousands = form.dataset.thousands;
        var boxes = form.querySelectorAll('input[name="schedules[]"]');
        var countEl = form.querySelector('[data-booking-count]');
        var totalEl = form.querySelector('[data-booking-total]');
        var submit = form.querySelector('[data-booking-submit]');

        function rupiah(amount) {
            return 'Rp' + String(amount).replace(/\B(?=(\d{3})+(?!\d))/g, thousands);
        }

        function refresh() {
            var count = form.querySelectorAll('input[name="schedules[]"]:checked').length;
            countEl.textContent = count;
            totalEl.textContent = rupiah(count * price);
            submit.disabled = count === 0;
            submit.textContent = count === 0
                ? form.dataset.submitLabel
                : form.dataset.submitCount.replace('__COUNT__', count);

            // Batas jumlah sesi per booking: slot lain dinonaktifkan kalau sudah penuh.
            boxes.forEach(function (box) {
                box.disabled = !box.checked && count >= max;
            });
        }

        boxes.forEach(function (box) { box.addEventListener('change', refresh); });
        refresh();
    });

    // 10b. HP: bar "Booking sesi" disembunyikan saat panel booking sudah terlihat.
    var bookBar = document.querySelector('.mobile-book-bar');
    var bookPanel = document.getElementById('booking');
    if (bookBar && bookPanel && 'IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            bookBar.classList.toggle('is-hidden', entries[0].isIntersecting);
        }).observe(bookPanel);
    }

    // 10c. Pilihan rating bintang: tampilkan keterangan rating yang dipilih. Pakai: <x-form.rating>.
    document.querySelectorAll('[data-star-input]').forEach(function (group) {
        var text = group.querySelector('[data-star-text]');
        if (!text) return;

        function checkedLabel() {
            var checked = group.querySelector('input:checked');
            return checked ? checked.dataset.label : '';
        }

        group.addEventListener('change', function () {
            text.textContent = checkedLabel();
            group.classList.remove('is-invalid');
        });
        // Saat bintang di-hover, tampilkan keterangan bintang itu; kembali ke pilihan saat kursor keluar.
        group.querySelectorAll('label').forEach(function (label) {
            label.addEventListener('mouseenter', function () {
                var input = document.getElementById(label.htmlFor);
                if (input) text.textContent = input.dataset.label;
            });
        });
        group.addEventListener('mouseleave', function () {
            text.textContent = checkedLabel();
        });
    });

    // 11. Cegah submit dobel: tombol submit dinonaktifkan setelah diklik.
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (event.defaultPrevented) return;
            form.querySelectorAll('button[type="submit"]').forEach(function (btn) {
                btn.disabled = true;
            });
        });
    });
});

// Kalau user menekan tombol Back browser, aktifkan lagi tombol yang tadi dinonaktifkan.
window.addEventListener('pageshow', function (event) {
    if (!event.persisted) return;
    document.querySelectorAll('button[type="submit"][disabled]').forEach(function (btn) {
        btn.disabled = false;
    });
});
