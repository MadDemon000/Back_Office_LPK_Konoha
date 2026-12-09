// Interaksi halaman Kelas & Jadwal (digerakkan oleh atribut data-*)

function fillForm(form, values) {
    Object.entries(values).forEach(([name, value]) => {
        if (Array.isArray(value)) {
            form.querySelectorAll(`[name="${name}[]"]`).forEach((box) => {
                box.checked = value.map(String).includes(box.value);
            });
            return;
        }

        const field = form.querySelector(`[name="${name}"]:not([type="hidden"])`);
        if (field) field.value = value ?? '';
    });
}

// Pencarian & filter di dalam satu area [data-filter-scope]
function initFilters() {
    document.querySelectorAll('[data-filter-scope]').forEach((scope) => {
        const search = scope.querySelector('[data-filter-search]');
        const selects = scope.querySelectorAll('[data-filter]');
        const rows = scope.querySelectorAll('[data-filter-row]');

        const apply = () => {
            const keyword = search ? search.value.trim().toLowerCase() : '';
            let visible = 0;

            rows.forEach((row) => {
                const show =
                    (row.dataset.search || '').includes(keyword) &&
                    [...selects].every((s) => !s.value || row.getAttribute(`data-${s.dataset.filter}`) === s.value);

                row.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            scope.querySelector('[data-filter-empty]')?.classList.toggle('hidden', visible > 0);
            const count = scope.querySelector('[data-filter-count]');
            if (count) count.textContent = visible;
        };

        search?.addEventListener('input', apply);
        selects.forEach((s) => s.addEventListener('change', apply));
    });
}

// Tombol pembuka modal: atur action form, isi field, dan ganti teks konfirmasi
function initTriggers() {
    document.querySelectorAll('[data-form]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = document.querySelector(button.dataset.form);
            if (!form) return;

            if (button.dataset.action) {
                form.action = button.dataset.action;
                const hidden = form.querySelector('[name="_action"]');
                if (hidden) hidden.value = button.dataset.action;
            }

            if (button.dataset.fill) fillForm(form, JSON.parse(button.dataset.fill));

            if (button.dataset.title) {
                document.getElementById('hapus-judul').textContent = button.dataset.title;
                document.getElementById('hapus-pesan').textContent = button.dataset.message;
            }
        });
    });
}

// Jika validasi gagal, buka lagi modal terakhir beserta isian sebelumnya
function reopenModal() {
    const state = document.getElementById('reopen-modal');
    if (!state) return;

    const { modal, action, old } = JSON.parse(state.dataset.state);
    const trigger = document.querySelector(`[data-modal-toggle="${modal}"]`);
    if (!trigger) return;

    trigger.click();

    const form = document.querySelector(`#${modal} form`);
    if (action) {
        form.action = action;
        const hidden = form.querySelector('[name="_action"]');
        if (hidden) hidden.value = action;
    }
    fillForm(form, old);
}

document.addEventListener('DOMContentLoaded', () => {
    initFilters();
    initTriggers();
});

// Dijalankan setelah Flowbite selesai memasang event modal
window.addEventListener('load', () => setTimeout(reopenModal, 50));
