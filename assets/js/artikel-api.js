(function () {
    'use strict';

    const container = document.getElementById('daftar-artikel');
    const form = document.getElementById('form-artikel');
    const pesan = document.getElementById('pesan-api');
    const API_URL = container.dataset.api;   // diisi dari PHP (BASE_URL)
    const CSRF = container.dataset.csrf;     // token CSRF dari session

    function tampilPesan(teks, sukses) {
        pesan.textContent = teks;
        pesan.className = sukses ? 'pesan-sukses' : 'pesan-gagal';
    }

    // Semua teks dari server dipasang dengan textContent, bukan innerHTML,
    // sehingga karakter HTML tampil sebagai teks dan tidak dieksekusi.
    function buatItem(artikel) {
        const item = document.createElement('article');
        item.className = 'artikel-item';

        const judul = document.createElement('h3');
        judul.textContent = artikel.judul;

        const meta = document.createElement('small');
        const tag = artikel.tag.length ? ' | Tag: ' + artikel.tag.join(', ') : '';
        meta.textContent = artikel.kategori + ' | ' + artikel.status + tag;

        const isi = document.createElement('p');
        isi.textContent = artikel.isi;

        // Pengayaan: tombol hapus memakai method DELETE
        const hapus = document.createElement('button');
        hapus.type = 'button';
        hapus.className = 'btn-danger';
        hapus.textContent = 'Hapus';
        hapus.addEventListener('click', () => hapusArtikel(artikel.id));

        item.append(judul, meta, isi, hapus);
        return item;
    }

    async function loadArtikel() {
        container.textContent = 'Memuat data...';          // loading state
        try {
            const response = await fetch(API_URL);
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            const result = await response.json();
            if (!result.success) {
                throw new Error(result.message || 'Gagal mengambil data');
            }
            container.replaceChildren();
            if (result.data.length === 0) {
                container.textContent = 'Belum ada artikel.';  // empty state
                return;
            }
            result.data.forEach((artikel) => container.appendChild(buatItem(artikel)));
        } catch (error) {
            container.textContent = 'Gagal memuat data: ' + error.message;  // error state
            console.error(error);
        }
    }

    // POST: kirim data form sebagai JSON tanpa reload halaman
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const payload = {
            judul: document.getElementById('judul').value.trim(),
            kategori_id: document.getElementById('kategori_id').value,
            status: document.getElementById('status').value,
            isi: document.getElementById('isi').value.trim(),
        };
        tampilPesan('Mengirim data...', true);
        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF },
                body: JSON.stringify(payload),
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }
            tampilPesan(result.message, true);
            form.reset();
            await loadArtikel();
        } catch (error) {
            tampilPesan('Gagal: ' + error.message, false);
        }
    });

    // Pengayaan: DELETE
    async function hapusArtikel(id) {
        if (!confirm('Hapus artikel ini?')) return;
        try {
            const response = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-Token': CSRF },
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }
            tampilPesan(result.message, true);
            await loadArtikel();
        } catch (error) {
            tampilPesan('Gagal: ' + error.message, false);
        }
    }

    document.addEventListener('DOMContentLoaded', loadArtikel);
        // Menampilkan <b>...</b> sebagai huruf tebal tanpa innerHTML.
    // Tag lain (misalnya <script>) tetap tampil sebagai teks biasa.
    function isiTeksTebal(elemen, teks) {
        elemen.replaceChildren();
        teks.split(/(<b>.*?<\/b>)/gi).forEach((bagian) => {
            const cocok = bagian.match(/^<b>(.*?)<\/b>$/i);
            if (cocok) {
                const tebal = document.createElement('strong');
                tebal.textContent = cocok[1];
                elemen.appendChild(tebal);
            } else if (bagian !== '') {
                elemen.appendChild(document.createTextNode(bagian));
            }
        });
    }
})();