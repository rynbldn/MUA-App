const rupiah = (n) => 'Rp' + Math.max(0, Math.round(n)).toLocaleString('id-ID');

// Form Booking: baris Layanan dinamis, isi harga otomatis, hitung total dan DP minimal.
const form = document.querySelector('[data-form-booking]');
if (form) {
    const daftar = form.querySelector('[data-daftar-layanan]');
    const pilihKlien = form.querySelector('[data-pilih-klien]');
    const klienBaru = form.querySelector('[data-klien-baru]');

    const aturKlien = () => klienBaru.classList.toggle('hidden', pilihKlien.value !== '');
    pilihKlien.addEventListener('change', aturKlien);
    aturKlien();

    const hitung = () => {
        let total = 0;
        daftar.querySelectorAll('[data-baris-layanan]').forEach((baris) => {
            total += (+baris.querySelector('[data-input-harga]').value || 0) * (+baris.querySelector('[data-jumlah]').value || 0);
        });
        total += +form.querySelector('[data-transport]').value || 0;
        total -= +form.querySelector('[data-diskon]').value || 0;
        form.querySelector('[data-total]').textContent = rupiah(total);
        form.querySelector('[data-dp]').textContent = rupiah(Math.ceil(Math.max(0, total) / 2));
    };

    const nomoriUlang = () => {
        daftar.querySelectorAll('[data-baris-layanan]').forEach((baris, i) => {
            baris.querySelectorAll('[name^="layanan["]').forEach((el) => {
                el.name = el.name.replace(/^layanan\[\d+\]/, `layanan[${i}]`);
            });
        });
    };

    form.addEventListener('input', hitung);
    form.addEventListener('change', (e) => {
        if (e.target.matches('[data-pilih-layanan]')) {
            const harga = e.target.selectedOptions[0]?.dataset.harga;
            if (harga) e.target.closest('[data-baris-layanan]').querySelector('[data-input-harga]').value = harga;
            hitung();
        }
    });

    form.querySelector('[data-tambah-baris]').addEventListener('click', () => {
        const baru = daftar.querySelector('[data-baris-layanan]').cloneNode(true);
        baru.querySelectorAll('select').forEach((s) => (s.value = ''));
        baru.querySelector('[data-input-harga]').value = '';
        baru.querySelector('[data-jumlah]').value = 1;
        daftar.append(baru);
        nomoriUlang();
        hitung();
    });

    daftar.addEventListener('click', (e) => {
        if (!e.target.matches('[data-hapus-baris]')) return;
        if (daftar.querySelectorAll('[data-baris-layanan]').length > 1) e.target.closest('[data-baris-layanan]').remove();
        nomoriUlang();
        hitung();
    });

    hitung();
}
