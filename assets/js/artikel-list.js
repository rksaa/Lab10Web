const input = document.getElementById('keyword');
const list = document.getElementById('article-list');
const nav = document.getElementById('pagination');
const statusEl = document.getElementById('status');
const base = list.dataset.base;
let timer, lastRequest = 0;

async function load(page = 1) {
  const requestId = ++lastRequest;
  statusEl.textContent = 'Memuat data...';
  try {
    const params = new URLSearchParams({ q: input.value.trim(), page });
    const res = await fetch(`${base}/api/artikel-list.php?${params}`);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const { data, pagination: p } = await res.json();
    if (requestId !== lastRequest) return; // abaikan respons lama
    if (p.total_pages > 0 && page > p.total_pages) return load(p.total_pages);
    render(data, p);
    statusEl.textContent = p.total ? `${p.total} data ditemukan.` : 'Data tidak ditemukan.';
  } catch (err) {
    if (requestId !== lastRequest) return;
    list.replaceChildren();
    nav.replaceChildren();
    statusEl.textContent = 'Data gagal dimuat.';
    console.error(err);
  }
}

function render(items, p) {
  list.replaceChildren();
  items.forEach((a, i) => {
    const tr = list.insertRow();
    const no = (p.current_page - 1) * p.per_page + i + 1;
    [no, a.judul, a.kategori, a.status, (a.tag || '').replaceAll(',', ', '), a.dibuat.slice(0, 10)]
      .forEach(v => tr.insertCell().textContent = v);

    // Badge status
    const badge = document.createElement('span');
    badge.className = `badge ${a.status}`;
    badge.textContent = a.status;
    tr.cells[3].replaceChildren(badge);

    const aksi = tr.insertCell();
    aksi.className = 'aksi';
    const ubah = document.createElement('a');
    ubah.className = 'btn btn-warn';
    ubah.href = `${base}/artikel/ubah?id=${a.id}`;
    ubah.textContent = 'Ubah';
    const hapus = document.getElementById('tpl-hapus').content.cloneNode(true);
    hapus.querySelector('[name=id]').value = a.id;
    aksi.append(ubah, ' ', hapus);
  });
  
  nav.replaceChildren();
  if (p.total_pages <= 1) return;
  const button = (text, target, disabled) => {
    const b = document.createElement('button');
    b.textContent = text;
    b.disabled = disabled;
    b.onclick = () => load(target);
    return b;
  };
  nav.append(
    button('Sebelumnya', p.current_page - 1, p.current_page <= 1),
    ` Halaman ${p.current_page} dari ${p.total_pages} `,
    button('Berikutnya', p.current_page + 1, p.current_page >= p.total_pages)
  );
}

input.addEventListener('input', () => {
  clearTimeout(timer);
  timer = setTimeout(() => load(1), 350);
});
load();