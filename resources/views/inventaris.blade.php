<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Inventaris Elektronik</title>
    <style>
        :root {
            --bg: #f3f5f9;
            --panel: #ffffff;
            --text: #172033;
            --muted: #6b7280;
            --border: #e5e7eb;
            --primary: #2563eb;
            --primary-soft: #e8f0ff;
            --success: #16a34a;
            --warning: #f59e0b;
            --danger: #dc2626;
            --accent: #7c3aed;
            --accent-soft: #f5f3ff;
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #f8fbff 0%, #eef4ff 45%, #f5f7ff 100%);
            color: var(--text);
        }
        .container { max-width: 1280px; margin: 18px auto; padding: 16px; }
        .panel {
            background: var(--panel);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            overflow: hidden;
            border: 1px solid var(--border);
        }
        .hero {
            background: linear-gradient(120deg, #0f172a 0%, #1d4ed8 45%, #7c3aed 100%);
            color: white;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            border-bottom: 1px solid var(--border);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.18);
        }
        .hero h1 { margin: 0 0 4px; font-size: 22px; font-weight: 700; }
        .hero .sub { margin: 0; color: rgba(255,255,255,0.8); font-size: 14px; }
        .pill {
            display: inline-block;
            background: rgba(255,255,255,0.16);
            color: white;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 0.02em;
            backdrop-filter: blur(6px);
        }
        .content { padding: 20px; }
        .summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 16px; }
        .summary-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 13px 14px;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.04);
        }
        .summary-card:nth-child(1) {
            background: linear-gradient(135deg, #eef6ff 0%, #dbeafe 100%);
            border-left: 4px solid var(--primary);
        }
        .summary-card:nth-child(2) {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border-left: 4px solid var(--success);
        }
        .summary-card:nth-child(3) {
            background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
            border-left: 4px solid var(--warning);
        }
        .summary-card:nth-child(4) {
            background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
            border-left: 4px solid var(--accent);
        }
        .summary-card .label { color: var(--muted); font-size: 13px; }
        .summary-card strong { display: block; font-size: 20px; margin-top: 4px; font-weight: 700; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .card {
            border: 1px solid var(--border);
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            background: #fff;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.03);
            border-top: 3px solid #3b82f6;
        }
        .card h2 { margin: 0 0 6px; font-size: 16px; font-weight: 700; }
        .card .card-sub { color: var(--muted); font-size: 13px; margin: 0 0 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { padding: 10px 8px; border-bottom: 1px solid var(--border); text-align: left; font-size: 14px; }
        th { color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: 0.02em; }
        tbody tr:hover { background: #f8fbff; }
        .table-actions button { padding: 6px 10px; font-size: 12px; margin-right: 6px; }
        .table-actions .edit { background: var(--warning); }
        .table-actions .delete { background: var(--danger); }
        .history-list { display: flex; flex-direction: column; gap: 8px; margin-top: 8px; }
        .history-item { border: 1px solid var(--border); border-radius: 10px; padding: 9px 10px; background: #fafcff; }
        form { display: flex; flex-direction: column; gap: 8px; }
        input, select, button {
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }
        input:focus, select:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(31,78,216,0.12); }
        button {
            background: linear-gradient(135deg, var(--primary) 0%, #3b82f6 100%);
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.18);
        }
        button.secondary { background: linear-gradient(135deg, var(--success) 0%, #22c55e 100%); }
        button.ghost {
            background: #f3f4f6;
            color: var(--text);
            border: 1px solid #d1d5db;
        }
        .status { color: var(--success); font-weight: 600; }
        .error { color: var(--danger); font-weight: 600; }
        .small { color: var(--muted); font-size: 13px; }
        .row { display: flex; gap: 8px; }
        .row > * { flex: 1; }
        .actions { display: flex; gap: 8px; margin-top: 8px; }
        .meta { color: #6b7280; font-size: 13px; }

        @media (max-width: 900px) {
            .summary-grid { grid-template-columns: 1fr 1fr; }
            .grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .container { padding: 10px; }
            .content { padding: 14px; }
            .hero { flex-direction: column; align-items: flex-start; }
            .summary-grid { grid-template-columns: 1fr; }
            .row { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="panel">
            <div class="hero">
                <div>
                    <span class="pill">● Dashboard Inventaris</span>
                    <h1>Inventaris Elektronik</h1>
                    <p class="sub">Pantau stok, barang masuk/keluar, penjualan, dan laporan harian.</p>
                </div>
                <div class="actions">
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="ghost" type="submit">Logout</button>
                    </form>
                    <a href="http://127.0.0.1:8004/laporan/pdf" target="_blank">
                        <button type="button">Unduh PDF</button>
                    </a>
                </div>
            </div>

            <div class="content">
                <div class="small" style="margin-bottom: 12px;">Halo, {{ session('admin_name', 'Admin') }}</div>

                <div class="summary-grid">
                    <div class="summary-card">
                        <div class="small">Total Barang</div>
                        <strong id="summaryTotalBarang">0</strong>
                    </div>
                    <div class="summary-card">
                        <div class="small">Total Stok</div>
                        <strong id="summaryTotalStok">0</strong>
                    </div>
                    <div class="summary-card">
                        <div class="small">Nilai Jual</div>
                        <strong id="summaryNilaiJual">Rp 0</strong>
                    </div>
                    <div class="summary-card">
                        <div class="small">Stok Rendah</div>
                        <strong id="summaryLowStock">0</strong>
                    </div>
                </div>

                <div class="grid">
                    <div class="card">
                        <h2>Tambah Barang Elektronik</h2>
                        <form id="barangForm">
                            <input id="kode_barang" placeholder="Kode otomatis" readonly required>
                            <input id="nama_barang" placeholder="Contoh: Laptop ASUS" required>
                            <div class="row">
                                <input id="harga_beli" type="number" step="0.01" placeholder="Rp 12.000.000" required>
                                <input id="harga_jual" type="number" step="0.01" placeholder="Rp 14.500.000" required>
                            </div>
                            <input id="stok" type="number" placeholder="Stok awal" required>
                            <input id="editBarangId" type="hidden">
                            <div class="actions">
                                <button type="submit">Simpan Barang</button>
                            </div>
                        </form>
                        <div id="barangMessage"></div>
                    </div>

                    <div class="card">
                        <h2>Catat Stok</h2>
                        <form id="transaksiForm">
                            <select id="barangSelect"></select>
                            <select id="jenisTransaksi">
                                <option value="in">Masuk</option>
                                <option value="out">Keluar</option>
                            </select>
                            <input id="jumlah" type="number" placeholder="Jumlah" required>
                            <input id="keterangan" placeholder="Keterangan">
                            <div class="actions">
                                <button class="secondary" type="submit">Proses</button>
                            </div>
                        </form>
                        <div id="transaksiMessage"></div>
                    </div>
                </div>

                <div class="card">
                    <h2>Catat Penjualan</h2>
                    <form id="penjualanForm">
                        <select id="barangPenjualan"></select>
                        <div class="row">
                            <input id="jumlahJual" type="number" placeholder="Jumlah terjual" required>
                            <input id="totalPenjualan" type="text" placeholder="Total penjualan otomatis" readonly>
                            <input id="totalPenjualanRaw" type="hidden">
                        </div>
                        <input id="pelanggan" placeholder="Pelanggan">
                        <div class="actions">
                            <button type="submit">Simpan Penjualan</button>
                        </div>
                    </form>
                    <div id="penjualanMessage"></div>
                </div>

                <div class="card">
                    <h2>Daftar Barang Elektronik</h2>
                    <div id="barangTableWrap"></div>
                </div>

                <div class="card">
                    <h2>Riwayat Stok</h2>
                    <div id="transaksiHistory" class="history-list"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const apiBase = 'http://127.0.0.1:8004';
        const barangForm = document.getElementById('barangForm');
        const transaksiForm = document.getElementById('transaksiForm');
        const penjualanForm = document.getElementById('penjualanForm');
        const barangTableWrap = document.getElementById('barangTableWrap');
        const barangSelect = document.getElementById('barangSelect');
        const barangPenjualan = document.getElementById('barangPenjualan');
        const jumlahJualInput = document.getElementById('jumlahJual');
        const totalPenjualanInput = document.getElementById('totalPenjualan');
        const transaksiHistory = document.getElementById('transaksiHistory');
        const totalPenjualanRawInput = document.getElementById('totalPenjualanRaw');
        const namaBarangInput = document.getElementById('nama_barang');
        const kodeBarangInput = document.getElementById('kode_barang');
        const summaryTotalBarang = document.getElementById('summaryTotalBarang');
        const summaryTotalStok = document.getElementById('summaryTotalStok');
        const summaryNilaiJual = document.getElementById('summaryNilaiJual');
        const summaryLowStock = document.getElementById('summaryLowStock');
        let barangData = [];

        function formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value || 0);
        }

        function generateKodeBarang() {
            const existingCodes = barangData
                .map(item => parseInt(String(item.kode_barang || '').trim(), 10))
                .filter(value => !Number.isNaN(value));
            const nextCode = existingCodes.length ? Math.max(...existingCodes) + 1 : 123;
            if (!kodeBarangInput.value) {
                kodeBarangInput.value = nextCode;
            }
            return kodeBarangInput.value;
        }

        function updateDashboardSummary(data) {
            const totalBarang = data.length;
            const totalStok = data.reduce((sum, item) => sum + (parseInt(item.stok || 0, 10)), 0);
            const nilaiJual = data.reduce((sum, item) => sum + (parseFloat(item.harga_jual || 0) * parseInt(item.stok || 0, 10)), 0);
            const lowStock = data.filter(item => parseInt(item.stok || 0, 10) <= 3).length;

            summaryTotalBarang.textContent = totalBarang;
            summaryTotalStok.textContent = totalStok;
            summaryNilaiJual.textContent = formatRupiah(nilaiJual);
            summaryLowStock.textContent = lowStock;
        }

        function formatDateTime(value) {
            if (!value) return '—';
            const date = new Date(value);
            if (Number.isNaN(date.getTime())) return value;
            return date.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
        }

        async function loadTransaksi() {
            try {
                const res = await fetch(apiBase + '/transaksi/');
                const data = await res.json();
                if (!data.length) {
                    transaksiHistory.innerHTML = '<div class="small">Belum ada riwayat stok.</div>';
                    return;
                }
                transaksiHistory.innerHTML = data.map(item => `
                    <div class="history-item">
                        <div><strong>${item.jenis === 'in' ? 'Masuk' : 'Keluar'}</strong> • ${item.jumlah} unit</div>
                        <div class="meta">${item.keterangan || 'Tidak ada keterangan'}</div>
                        <div class="small">${formatDateTime(item.created_at)}</div>
                    </div>
                `).join('');
            } catch (error) {
                transaksiHistory.innerHTML = '<div class="error">Tidak bisa memuat riwayat stok.</div>';
            }
        }

        async function loadBarang() {
            try {
                const res = await fetch(apiBase + '/barang/');
                const data = await res.json();
                barangData = data;
                barangTableWrap.innerHTML = '';
                barangSelect.innerHTML = '';
                barangPenjualan.innerHTML = '';
                updateDashboardSummary(data);

                if (!data.length) {
                    barangTableWrap.innerHTML = '<div class="error">Belum ada barang elektronik.</div>';
                    generateKodeBarang();
                    return;
                }

                const table = document.createElement('table');
                table.innerHTML = `
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Kode</th>
                            <th>Stok</th>
                            <th>Beli</th>
                            <th>Jual</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                `;
                const tbody = table.querySelector('tbody');

                data.forEach(item => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>
                            <strong>${item.nama_barang}</strong>
                            <div class="meta">Elektronik</div>
                        </td>
                        <td>${item.kode_barang}</td>
                        <td>${item.stok}</td>
                        <td>${formatRupiah(item.harga_beli)}</td>
                        <td>${formatRupiah(item.harga_jual)}</td>
                        <td class="table-actions">
                            <button class="edit" data-id="${item.id}" type="button">Edit</button>
                            <button class="delete" data-id="${item.id}" type="button">Hapus</button>
                        </td>
                    `;
                    tbody.appendChild(tr);

                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = `${item.nama_barang} (${item.stok} stok)`;
                    barangSelect.appendChild(option.cloneNode(true));
                    barangPenjualan.appendChild(option.cloneNode(true));
                });

                if (barangData.length) {
                    barangSelect.value = barangData[0].id;
                    barangPenjualan.value = barangData[0].id;
                    updateTotalPenjualan();
                }

                generateKodeBarang();
                barangTableWrap.appendChild(table);
                await loadTransaksi();
            } catch (error) {
                barangTableWrap.innerHTML = '<div class="error">Tidak bisa memuat data.</div>';
            }
        }

        function updateTotalPenjualan() {
            const selectedId = parseInt(barangPenjualan.value, 10);
            const item = barangData.find(x => x.id === selectedId);
            const qty = parseInt(jumlahJualInput.value || 0, 10);
            if (item) {
                const total = item.harga_jual * qty;
                totalPenjualanInput.value = formatRupiah(total);
                totalPenjualanRawInput.value = total.toFixed(0);
            } else {
                totalPenjualanInput.value = '';
                totalPenjualanRawInput.value = '';
            }
        }

        barangPenjualan.addEventListener('change', updateTotalPenjualan);
        jumlahJualInput.addEventListener('input', updateTotalPenjualan);
        namaBarangInput.addEventListener('input', generateKodeBarang);

        document.addEventListener('click', async (event) => {
            const button = event.target.closest('button');
            if (!button) return;
            if (button.classList.contains('delete')) {
                const id = button.getAttribute('data-id');
                if (confirm('Hapus barang ini?')) {
                    const res = await fetch(apiBase + '/barang/' + id, { method: 'DELETE' });
                    if (res.ok) {
                        loadBarang();
                    }
                }
            }
            if (button.classList.contains('edit')) {
                const id = button.getAttribute('data-id');
                const item = barangData.find(x => x.id === parseInt(id, 10));
                if (item) {
                    kodeBarangInput.value = item.kode_barang;
                    namaBarangInput.value = item.nama_barang;
                    document.getElementById('harga_beli').value = item.harga_beli;
                    document.getElementById('harga_jual').value = item.harga_jual;
                    document.getElementById('stok').value = item.stok;
                    document.getElementById('editBarangId').value = item.id;
                    document.getElementById('barangMessage').innerHTML = '<div class="small">Mode edit aktif. Simpan untuk memperbarui barang.</div>';
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }
        });

        barangForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const editingId = document.getElementById('editBarangId').value;
            const payload = {
                kode_barang: kodeBarangInput.value || generateKodeBarang(),
                nama_barang: namaBarangInput.value,
                harga_beli: parseFloat(document.getElementById('harga_beli').value || 0),
                harga_jual: parseFloat(document.getElementById('harga_jual').value || 0),
                stok: parseInt(document.getElementById('stok').value || 0)
            };
            const url = editingId ? apiBase + '/barang/' + editingId : apiBase + '/barang/';
            const method = editingId ? 'PUT' : 'POST';
            const res = await fetch(url, {
                method,
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            document.getElementById('barangMessage').innerHTML = res.ok
                ? `<div class="status">Barang elektronik berhasil ${editingId ? 'diperbarui' : 'disimpan'}.</div>`
                : '<div class="error">Gagal menyimpan barang.</div>';
            barangForm.reset();
            await loadBarang();
        });

        transaksiForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const payload = {
                jenis: document.getElementById('jenisTransaksi').value,
                barang_id: parseInt(barangSelect.value),
                jumlah: parseInt(document.getElementById('jumlah').value),
                keterangan: document.getElementById('keterangan').value
            };
            const res = await fetch(apiBase + '/transaksi/', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            document.getElementById('transaksiMessage').innerHTML = res.ok ? '<div class="status">Stok berhasil diperbarui.</div>' : '<div class="error">Gagal memproses stok.</div>';
            transaksiForm.reset();
            loadBarang();
        });

        penjualanForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const payload = {
                barang_id: parseInt(barangPenjualan.value),
                jumlah: parseInt(document.getElementById('jumlahJual').value),
                total: parseFloat(totalPenjualanRawInput.value || 0),
                pelanggan: document.getElementById('pelanggan').value
            };
            const res = await fetch(apiBase + '/penjualan/', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            document.getElementById('penjualanMessage').innerHTML = res.ok ? '<div class="status">Penjualan berhasil dicatat.</div>' : '<div class="error">Gagal mencatat penjualan.</div>';
            penjualanForm.reset();
            loadBarang();
        });

        loadBarang();
    </script>
</body>
</html>
