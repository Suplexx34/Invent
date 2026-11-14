// Tahap 4b: terima pemberitahuan perubahan barang lewat channel privat toko.
// Realtime hanya pemberitahuan; penentu data tetap kolom version di database.

const root = document.querySelector('[data-realtime-items]');
const tenantId = root?.dataset.tenantId;

if (root && tenantId && window.Echo) {
    const angka = new Intl.NumberFormat('id-ID');
    const rupiah = new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    const banner = document.getElementById('items-realtime-banner');

    document.getElementById('items-realtime-reload')?.addEventListener('click', () => {
        window.location.reload();
    });

    const showBanner = () => {
        if (!banner) return;
        banner.hidden = false;
        banner.classList.add('flex');
    };

    // Teks diisi lewat textContent (bukan innerHTML) supaya aman dari injeksi HTML.
    const setCell = (row, field, text) => {
        const cell = row.querySelector(`[data-field="${field}"]`);
        if (cell) cell.textContent = text;
    };

    const flash = (row) => {
        row.querySelectorAll('td').forEach((td) => {
            td.classList.remove('row-flash');
            void td.offsetWidth; // paksa animasi mulai dari awal
            td.classList.add('row-flash');
            td.addEventListener('animationend', () => td.classList.remove('row-flash'), { once: true });
        });
    };

    const onUpdated = (item) => {
        const row = document.querySelector(`tr[data-item-id="${Number(item.id)}"]`);

        if (!row) return; // barang tidak tampil di halaman ini
        if (Number(item.version) <= Number(row.dataset.version)) return; // pesan lama, abaikan

        setCell(row, 'sku', item.sku);
        setCell(row, 'name', item.name);
        setCell(row, 'quantity', angka.format(item.quantity));
        setCell(row, 'unit_price', rupiah.format(item.unit_price));

        row.dataset.version = String(item.version);
        flash(row);
    };

    window.Echo.private(`tenants.${tenantId}.items`).listen('.item.changed', (e) => {
        if (e.action === 'updated') {
            onUpdated(e.item);
        } else {
            showBanner(); // created atau deleted
        }
    });
}