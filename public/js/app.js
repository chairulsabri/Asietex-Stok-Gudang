// Cegah tombol Simpan ditekan dua kali. Server tetap menolak kiriman ganda
// lewat idempotency key; ini hanya agar petugas tahu formulir sedang diproses.
document.addEventListener('submit', function (event) {
    var form = event.target;

    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
        return;
    }

    if (form.dataset.submitting === '1') {
        event.preventDefault();
        return;
    }

    form.dataset.submitting = '1';
    form.querySelectorAll('button[type=submit]').forEach(function (button) {
        button.disabled = true;
        button.dataset.label = button.textContent;
        button.textContent = 'Menyimpan…';
    });
});

// Saat kembali ke halaman lewat tombol Back, aktifkan lagi tombolnya.
window.addEventListener('pageshow', function () {
    document.querySelectorAll('form[data-submitting="1"]').forEach(function (form) {
        form.dataset.submitting = '';
        form.querySelectorAll('button[type=submit]').forEach(function (button) {
            button.disabled = false;
            if (button.dataset.label) button.textContent = button.dataset.label;
        });
    });
});

// Tampilkan stok & satuan barang yang dipilih di formulir transaksi.
document.querySelectorAll('[data-item-select]').forEach(function (select) {
    var info = document.querySelector(select.dataset.itemSelect);
    var units = document.querySelectorAll('[data-unit-label]');

    function update() {
        var option = select.options[select.selectedIndex];
        if (!option || !option.value) {
            if (info) info.innerHTML = '';
            units.forEach(function (el) { el.textContent = 'satuan'; });
            return;
        }
        var stock = Number(option.dataset.stock);
        var min = Number(option.dataset.min);
        var unit = option.dataset.unit;
        units.forEach(function (el) { el.textContent = unit; });
        if (info) {
            var cls = stock <= 0 ? 'badge-empty' : (stock <= min ? 'badge-low' : 'badge-ok');
            info.innerHTML = 'Stok saat ini: <span class="badge ' + cls + '">' +
                stock.toLocaleString('id-ID') + ' ' + unit + '</span>' +
                (stock <= min ? ' <span class="muted">(stok minimum ' + min.toLocaleString('id-ID') + ')</span>' : '');
        }
    }

    select.addEventListener('change', update);
    update();
});

// Stock opname: tampilkan selisih langsung saat hasil hitung diketik, dan saring daftar barang.
document.querySelectorAll('[data-opname-input]').forEach(function (input) {
    var target = document.getElementById(input.dataset.opnameInput);
    var system = Number(input.dataset.system);

    function update() {
        if (input.value === '') { target.textContent = ''; target.className = 'num'; return; }
        var diff = Number(input.value) - system;
        target.textContent = (diff > 0 ? '+' : '') + diff.toLocaleString('id-ID');
        target.className = 'num ' + (diff > 0 ? 'plus' : diff < 0 ? 'minus' : 'muted');
    }

    input.addEventListener('input', update);
    update();
});

document.querySelectorAll('[data-filter-rows]').forEach(function (search) {
    var rows = document.querySelectorAll(search.dataset.filterRows);
    search.addEventListener('input', function () {
        var term = search.value.trim().toLowerCase();
        rows.forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().indexOf(term) === -1 ? 'none' : '';
        });
    });
});

// Sidebar: di layar lebar diciutkan jadi ikon (diingat di browser), di HP jadi laci.
(function () {
    var root = document.documentElement;
    var mobile = window.matchMedia('(max-width: 992px)');

    document.querySelectorAll('[data-sidebar-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (mobile.matches) {
                root.classList.toggle('sb-open');
                return;
            }
            var collapsed = root.classList.toggle('sb-collapsed');
            localStorage.setItem('sidebar', collapsed ? 'collapsed' : 'open');
        });
    });

    document.querySelectorAll('[data-sidebar-close]').forEach(function (el) {
        el.addEventListener('click', function () { root.classList.remove('sb-open'); });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') root.classList.remove('sb-open');
    });
})();
