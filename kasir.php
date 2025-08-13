<?php
session_start();
if (!isset($_SESSION['admin']) || !isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}
require 'config.php';

$parts = [];
$query = $conn->query("SELECT nama, harga FROM bagian_ayam ORDER BY nama");
while ($row = $query->fetch_assoc()) {
    $parts[$row['nama']] = (float)$row['harga'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir Ayam</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-white w-screen h-screen overflow-y-auto overflow-x-hidden font-sans">

<!-- Header -->
<header class="flex justify-between items-center bg-white shadow px-6 py-4">
    <div class="flex items-center gap-4">
        <img src="LOGO_AJF.jpg" alt="Logo AJF" class="w-12 h-12 object-contain">
        <h1 class="text-3xl font-bold text-gray-800">Kasir Penjualan Ayam</h1>
    </div>
    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
        Logout
    </a>
</header>

<!-- Konten utama -->
<main class="w-full h-full p-6">
    <div class="flex gap-6">
        <!-- Sidebar kiri -->
        <div class="flex flex-col gap-3 w-72 min-h-[750px] bg-white p-4 rounded-lg shadow">
            <a href="kasir.php" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-6 rounded transition text-left font-semibold text-lg flex items-center justify-l">🧾 Kasir</a>
            <a href="lihat_pesanan.php" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-6 rounded transition text-left">🔍 Lihat Semua Pesanan</a>
            <a href="ubah_harga.php" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-6 rounded transition text-left">⚙️ Ubah Harga & Bagian</a>
            <a href="stock_barang.php" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-6 rounded transition text-left">📦 Stok Barang</a>

            <?php if ($_SESSION['role'] === 'pemilik'): ?>
                <a href="harga_modal.php" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-6 rounded transition text-left">💰 Harga Modal Barang</a>
                <a href="kelola_admin.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-6 rounded transition text-left">👥 Kelola Admin</a>
                <a href="lihat_keuntungan.php" class="bg-green-700 hover:bg-green-800 text-white px-4 py-6 rounded transition text-left">💰 Total Keuntungan</a>
            <?php endif; ?>
        </div>

        <!-- Konten kanan -->
        <div class="flex-1 flex flex-col gap-6">
            <!-- Form + Rincian Pesanan -->
            <form id="form-pesanan" method="POST" action="simpan_pesanan.php" class="w-full flex flex-col gap-6">
                <!-- Form input -->
                <div class="w-full space-y-4 bg-white p-6 rounded shadow">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Nama Pelanggan:</label>
                        <input type="text" name="nama_pelanggan" required class="w-full px-4 py-2 border rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <div id="daftar-pesanan" class="space-y-4"></div>

                    <div class="flex flex-wrap gap-4">
                        <button type="button" onclick="tambahPesanan()" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">+ Tambah Pesanan</button>
                        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 transition">💾 Simpan Pesanan</button>
                    </div>
                </div>

                <!-- Rincian Pesanan -->
                <div class="w-full bg-white p-6 rounded shadow">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">📋 Rincian Pesanan</h3>
                    <div class="border rounded-lg overflow-x-auto">
                        <table class="min-w-full border text-sm text-left">
                            <thead class="bg-blue-100 text-blue-800 uppercase text-xs tracking-wider">
                                <tr>
                                    <th class="px-4 py-2 border-b">Bagian</th>
                                    <th class="px-4 py-2 border-b">Berat (kg)</th>
                                    <th class="px-4 py-2 border-b">Subtotal (Rp)</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-pesanan" class="bg-white divide-y divide-gray-100"></tbody>
                            <tfoot>
                                <tr class="font-semibold bg-gray-100">
                                    <td colspan="2" class="px-4 py-2 text-right">Total Harga:</td>
                                    <td class="px-4 py-2 text-blue-700" id="total-harga">Rp 0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    const hargaPerKg = <?= json_encode($parts, JSON_NUMERIC_CHECK); ?>;
    let index = 0;
    const daftarPesanan = document.getElementById('daftar-pesanan');
    const tabelPesanan = document.getElementById('tabel-pesanan');

    function tambahPesanan() {
        const rowId = index;
        const divId = `input_row_${rowId}`;
        const trId = `table_row_${rowId}`;

        const formRow = document.createElement('div');
        formRow.className = 'flex gap-4 items-end flex-wrap';
        formRow.id = divId;

        const options = Object.keys(hargaPerKg).map(n => `<option value="${n}">${n}</option>`).join('');

        formRow.innerHTML = `
            <div class="flex-1 min-w-[200px]">
                <label class="text-sm text-gray-600">Bagian:</label>
                <select name="bagian[]" id="bagian_${rowId}" class="w-full border rounded px-2 py-1" onchange="tampilkan(${rowId})">
                    ${options}
                </select>
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="text-sm text-gray-600">Berat (kg):</label>
                <input type="number" name="berat[]" id="berat_${rowId}" step="0.1" min="0.1" required class="w-full border rounded px-2 py-1" oninput="tampilkan(${rowId})">
            </div>
            <div>
                <button type="button" onclick="hapusPesanan(${rowId})" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded text-sm">🗑</button>
            </div>
        `;
        daftarPesanan.appendChild(formRow);

        const tableRow = document.createElement('tr');
        tableRow.id = trId;
        tableRow.innerHTML = `
            <td class="px-4 py-2" id="rekap_bagian_${rowId}"></td>
            <td class="px-4 py-2" id="rekap_berat_${rowId}"></td>
            <td class="px-4 py-2" id="subtotal_${rowId}">Rp 0</td>
        `;
        tabelPesanan.appendChild(tableRow);

        index++;
    }

    function tampilkan(i) {
        const bagian = document.getElementById(`bagian_${i}`).value;
        const berat = parseFloat(document.getElementById(`berat_${i}`).value) || 0;
        const harga = hargaPerKg[bagian] || 0;
        const subtotal = berat * harga;

        document.getElementById(`rekap_bagian_${i}`).textContent = bagian;
        document.getElementById(`rekap_berat_${i}`).textContent = berat + ' kg';
        document.getElementById(`subtotal_${i}`).textContent = 'Rp ' + subtotal.toLocaleString();

        hitungTotalHarga();
    }

    function hitungTotalHarga() {
        let total = 0;
        for (let j = 0; j < index; j++) {
            const beratEl = document.getElementById(`berat_${j}`);
            const bagianEl = document.getElementById(`bagian_${j}`);
            if (beratEl && bagianEl) {
                const berat = parseFloat(beratEl.value) || 0;
                const bagian = bagianEl.value;
                total += berat * (hargaPerKg[bagian] || 0);
            }
        }
        document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString();
    }

    function hapusPesanan(i) {
        const formRow = document.getElementById(`input_row_${i}`);
        const tableRow = document.getElementById(`table_row_${i}`);
        if (formRow) formRow.remove();
        if (tableRow) tableRow.remove();
        hitungTotalHarga();
    }
</script>

</body>
</html>
