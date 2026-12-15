// Cegah tombol Simpan ditekan dua kali. Server tetap menolak kiriman ganda
// lewat idempotency key; ini hanya agar petugas tahu formulir sedang diproses.
document.addEventListener('submit', function (event) {
    var form = event.target;

    if (event.defaultPrevented) {
        return; // dibatalkan oleh validasi lain (mis. pilihan barang kosong)
    }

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


// Dropdown barang yang bisa dicari. <select> asli tetap menjadi sumber nilai yang dikirim
// (dan tetap berfungsi tanpa JavaScript); di atasnya dipasang kolom ketik dengan daftar
// yang tersaring setelah petugas berhenti mengetik sejenak (debounce).
function debounce(fn, wait) {
    var timer;
    return function () {
        var args = arguments, self = this;
        clearTimeout(timer);
        timer = setTimeout(function () { fn.apply(self, args); }, wait);
    };
}

function escapeHtml(text) {
    return text.replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
}

document.querySelectorAll('select[data-searchable]').forEach(function (select, index) {
    var listId = 'combo-list-' + index;
    // Pilihan kosong ("Semua barang") ikut ditampilkan bila select tidak wajib diisi, untuk menghapus saringan.
    var allowEmpty = !select.required;
    var options = Array.prototype.filter.call(select.options, function (o) { return o.value !== '' || allowEmpty; }).map(function (o) {
        return {
            value: o.value,
            label: o.textContent.trim(),
            haystack: o.textContent.trim().toLowerCase(),
            stock: o.dataset.stock === undefined ? null : Number(o.dataset.stock),
            min: Number(o.dataset.min),
            unit: o.dataset.unit || ''
        };
    });

    var wrapper = document.createElement('div');
    wrapper.className = 'combo';
    wrapper.innerHTML =
        '<input type="text" class="combo-input" role="combobox" autocomplete="off" spellcheck="false"' +
        ' aria-autocomplete="list" aria-expanded="false" aria-controls="' + listId + '">' +
        '<span class="combo-caret" aria-hidden="true"></span>' +
        '<ul class="combo-list" role="listbox" id="' + listId + '" hidden></ul>';
    select.parentNode.insertBefore(wrapper, select);
    // Validasi wajib diambil alih di bawah: browser tidak bisa menunjuk <select> yang tersembunyi,
    // sehingga formulir akan gagal terkirim tanpa pesan apa pun.
    var required = select.required;
    select.required = false;
    select.classList.add('combo-native');
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');

    var input = wrapper.querySelector('.combo-input');
    var list = wrapper.querySelector('.combo-list');
    input.id = select.id + '-cari';
    input.placeholder = select.dataset.placeholder || 'Ketik untuk mencari…';
    if (select.classList.contains('is-invalid')) input.classList.add('is-invalid');
    var label = document.querySelector('label[for="' + select.id + '"]');
    if (label) label.htmlFor = input.id;

    var shown = [];
    var active = -1;

    function selectedLabel() {
        var o = select.options[select.selectedIndex];
        return o && (o.value || allowEmpty) ? o.textContent.trim() : '';
    }

    function highlight(text, terms) {
        var html = escapeHtml(text);
        terms.forEach(function (term) {
            if (!term) return;
            var re = new RegExp('(' + escapeHtml(term).replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'ig');
            html = html.replace(re, '<mark>$1</mark>');
        });
        return html;
    }

    function render(query) {
        var terms = query.toLowerCase().split(/\s+/).filter(Boolean);
        shown = options.filter(function (o) {
            return terms.every(function (t) { return o.haystack.indexOf(t) !== -1; });
        });

        if (!shown.length) {
            list.innerHTML = '<li class="combo-empty">Barang "' + escapeHtml(query) + '" tidak ditemukan</li>';
            active = -1;
            return;
        }

        list.innerHTML = shown.map(function (o, i) {
            var badge = '';
            if (o.stock !== null) {
                var cls = o.stock <= 0 ? 'badge-empty' : (o.stock <= o.min ? 'badge-low' : 'badge-ok');
                badge = '<span class="badge ' + cls + '">' + o.stock.toLocaleString('id-ID') + ' ' + escapeHtml(o.unit) + '</span>';
            }
            return '<li role="option" id="' + listId + '-' + i + '" data-index="' + i + '"' +
                (o.value === '' ? ' class="combo-all"' : '') +
                (o.value === select.value ? ' aria-selected="true"' : '') + '>' +
                '<span class="combo-label">' + highlight(o.label, terms) + '</span>' + badge + '</li>';
        }).join('');

        var current = shown.findIndex(function (o) { return o.value === select.value; });
        setActive(current >= 0 ? current : 0);
    }

    function setActive(i) {
        var items = list.querySelectorAll('[role=option]');
        if (!items.length) return;
        active = Math.max(0, Math.min(i, items.length - 1));
        items.forEach(function (el, k) { el.classList.toggle('active', k === active); });
        input.setAttribute('aria-activedescendant', items[active].id);
        items[active].scrollIntoView({ block: 'nearest' });
    }

    function open() {
        if (!list.hidden) return;
        list.hidden = false;
        wrapper.classList.add('open');
        input.setAttribute('aria-expanded', 'true');
        render('');
        input.select(); // ketikan baru langsung menggantikan nama barang yang tampil
    }

    function close() {
        list.hidden = true;
        wrapper.classList.remove('open', 'searching');
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
        input.value = selectedLabel();
    }

    function choose(i) {
        var o = shown[i];
        if (!o) return;
        select.value = o.value;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        input.classList.remove('is-invalid');
        close();
    }

    var search = debounce(function () {
        wrapper.classList.remove('searching');
        render(input.value.trim());
    }, 250);

    input.value = selectedLabel();

    input.addEventListener('focus', open);
    input.addEventListener('click', open);
    input.addEventListener('input', function () {
        if (list.hidden) open();
        wrapper.classList.add('searching');
        search();
    });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowDown') { e.preventDefault(); open(); setActive(active + 1); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); open(); setActive(active - 1); }
        else if (e.key === 'Enter') {
            if (!list.hidden) {
                e.preventDefault(); // Enter memilih barang, bukan mengirim formulir
                // Kalau Enter ditekan sebelum jeda debounce selesai, saring dulu.
                if (wrapper.classList.contains('searching')) { wrapper.classList.remove('searching'); render(input.value.trim()); }
                choose(active);
            }
        }
        else if (e.key === 'Escape') { if (!list.hidden) { e.preventDefault(); close(); } }
        else if (e.key === 'Tab') { close(); }
    });

    // mousedown, bukan click: supaya pilihan tercatat sebelum kolom kehilangan fokus.
    list.addEventListener('mousedown', function (e) {
        var li = e.target.closest('[role=option]');
        e.preventDefault();
        if (li) choose(Number(li.dataset.index));
    });

    document.addEventListener('mousedown', function (e) {
        if (!wrapper.contains(e.target)) close();
    });

    select.addEventListener('change', function () { input.value = selectedLabel(); });

    // Pilihan barang wajib: tampilkan pesan sendiri karena <select> asli tersembunyi.
    if (required) {
        select.closest('form').addEventListener('submit', function (e) {
            if (select.value) return;
            e.preventDefault();
            input.classList.add('is-invalid');
            var msg = wrapper.parentNode.querySelector('.combo-error');
            if (!msg) {
                msg = document.createElement('div');
                msg.className = 'field-error combo-error';
                msg.textContent = select.dataset.requiredMessage || 'Pilih barang terlebih dahulu.';
                wrapper.insertAdjacentElement('afterend', msg);
            }
            input.focus();
        });
        select.addEventListener('change', function () {
            var msg = wrapper.parentNode.querySelector('.combo-error');
            if (msg) msg.remove();
        });
    }
});

// Pencarian langsung: formulir GET dengan data-live-search="#blok" mengambil halaman hasil
// pencarian setelah pengguna berhenti mengetik sejenak (debounce), lalu hanya mengganti isi
// blok itu. Tanpa JavaScript, formulir tetap bekerja seperti biasa lewat tombol Cari.
document.querySelectorAll('form[data-live-search]').forEach(function (form) {
    var target = document.querySelector(form.dataset.liveSearch);
    if (!target) return;
    var request = null;
    var last = null;

    function url() {
        var params = new URLSearchParams();
        new FormData(form).forEach(function (value, key) {
            if (String(value).trim() !== '') params.append(key, String(value).trim());
        });
        var query = params.toString();
        return (form.getAttribute('action') || window.location.pathname) + (query ? '?' + query : '');
    }

    var search = debounce(function () {
        var next = url();
        if (next === last) return;
        last = next;
        if (request) request.abort();
        request = new AbortController();
        target.classList.add('is-loading');

        fetch(next, { signal: request.signal, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (response) {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.text();
            })
            .then(function (html) {
                var fresh = new DOMParser().parseFromString(html, 'text/html').querySelector(form.dataset.liveSearch);
                if (!fresh) throw new Error('Blok hasil tidak ditemukan');
                target.innerHTML = fresh.innerHTML;
                target.classList.remove('is-loading');
                window.history.replaceState(null, '', next);
            })
            .catch(function (error) {
                if (error.name === 'AbortError') return;
                window.location.href = next; // misalnya sesi habis: buka halamannya biasa
            });
    }, 300);

    form.querySelectorAll('input[type=search]').forEach(function (input) {
        input.addEventListener('input', search);
    });
});

// Modal dengan elemen <dialog>. Tombol [data-dialog-open="#id"] membuka modal, [data-dialog-close]
// menutupnya. Keduanya berupa tautan biasa, sehingga tanpa JavaScript tetap bisa dipakai.
(function () {
    function focusField(dialog) {
        var target = dialog.querySelector('.is-invalid, [name=confirm_duplicate]')
            || Array.prototype.find.call(dialog.querySelectorAll('.combo-input, input[type=number], input[type=text], textarea'), function (el) {
                return el.offsetParent !== null && !el.value;
            });
        if (target) target.focus();
    }

    function show(dialog) {
        if (dialog.open) dialog.close();
        dialog.showModal();
        focusField(dialog);
    }

    document.querySelectorAll('dialog.modal').forEach(function (dialog) {
        if (typeof dialog.showModal !== 'function') return; // browser lama: tetap tampil di halaman

        // Dibuka dari server (atribut open) karena diminta atau ada yang perlu diperbaiki: jadikan modal.
        if (dialog.hasAttribute('open')) show(dialog);

        dialog.querySelectorAll('[data-dialog-close]').forEach(function (el) {
            el.addEventListener('click', function (event) {
                event.preventDefault();
                dialog.close();
            });
        });

        dialog.addEventListener('close', function () {
            // Supaya modal tidak terbuka lagi saat halaman dimuat ulang.
            var url = new URL(window.location.href);
            if (['baru', 'item', 'ubah'].some(function (k) { return url.searchParams.has(k); })) {
                ['baru', 'item', 'ubah'].forEach(function (k) { url.searchParams.delete(k); });
                window.history.replaceState(null, '', url.pathname + url.search);
            }
        });
    });

    document.querySelectorAll('[data-dialog-open]').forEach(function (trigger) {
        var dialog = document.querySelector(trigger.dataset.dialogOpen);
        if (!dialog || typeof dialog.showModal !== 'function') return;
        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            show(dialog);
        });
    });
})();
