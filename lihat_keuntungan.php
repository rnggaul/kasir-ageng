<?php
session_start();
if (!isset($_SESSION['admin']) || !isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}
require 'config.php';

function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

$hari_ini = date('Y-m-d');
$tujuh_hari_lalu = date('Y-m-d', strtotime('-6 days'));

$sql = "
    SELECT 
        p.tanggal, 
        d.bagian, 
        d.berat, 
        d.subtotal / NULLIF(d.berat, 0) AS harga_satuan,
        b.harga_modal
    FROM pesanan_detail d
    JOIN pesanan p ON p.id = d.id_pesanan
    JOIN bagian_ayam b ON b.nama = d.bagian
    WHERE p.tanggal BETWEEN '$tujuh_hari_lalu' AND '$hari_ini'
";
$result = $conn->query($sql);

$keuntungan_harian = [];

while ($row = $result->fetch_assoc()) {
    $tanggal = $row['tanggal'];
    $jual = $row['berat'] * $row['harga_satuan'];
    $modal = $row['berat'] * $row['harga_modal'];
    $untung = $jual - $modal;

    if (!isset($keuntungan_harian[$tanggal])) {
        $keuntungan_harian[$tanggal] = 0;
    }
    $keuntungan_harian[$tanggal] += $untung;
}

krsort($keuntungan_harian);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Total Keuntungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-white w-screen h-screen overflow-y-auto overflow-x-hidden font-sans">

<header class="flex justify-between items-center bg-white shadow px-6 py-4">
    <div class="flex items-center gap-4">
        <img src="LOGO_AJF.jpg" alt="Logo AJF" class="w-12 h-12 object-contain">
        <h1 class="text-3xl font-bold text-gray-800">Total Keuntungan</h1>
    </div>
    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
        Logout
    </a>
</header>

<main class="w-full h-full p-6">
    <div class="flex gap-6">
        <!-- Sidebar -->
        <div class="flex flex-col gap-3 w-72 min-h-[750px] bg-white p-4 rounded-lg shadow">
             <a href="kasir.php" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-6 rounded transition text-left font-semibold text-lg flex items-center justify-l">🧾 Kasir</a>
            <a href="lihat_pesanan.php" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-6 rounded transition text-left">🔍 Lihat Semua Pesanan</a>
            <a href="ubah_harga.php" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-6 rounded transition text-left">⚙️ Ubah Harga & Bagian</a>
            <a href="stock_barang.php" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-6 rounded transition text-left">📦 Stok Barang</a>

            <?php if ($_SESSION['role'] === 'pemilik'): ?>
                <a href="harga_modal.php" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-6 rounded transition text-left">💰 Harga Modal Barang</a>
                <a href="kelola_admin.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-6 rounded transition text-left">👥 Kelola Admin</a>
                <a href="lihat_keuntungan.php" class="bg-green-700 hover:bg-green-800 text-white px-4 py-6 rounded transition text-left font-semibold">💰 Total Keuntungan</a>
            <?php endif; ?>
        </div>

        <!-- Konten Keuntungan -->
        <div class="flex-1 flex flex-col gap-6">
            <div class="bg-white border rounded shadow p-6">
                <h2 class="text-lg font-semibold mb-2">💵 Keuntungan Hari Ini (<?= $hari_ini ?>):</h2>
                <p class="text-2xl text-green-700 font-bold"><?= rupiah($keuntungan_harian[$hari_ini] ?? 0) ?></p>
            </div>

            <div class="bg-white border rounded shadow p-6">
                <h2 class="text-lg font-semibold mb-4">📅 Riwayat Keuntungan 7 Hari Terakhir:</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full border text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border">Tanggal</th>
                                <th class="px-4 py-2 border">Keuntungan (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($keuntungan_harian as $tanggal => $untung): ?>
                                <tr>
                                    <td class="border px-4 py-2"><?= htmlspecialchars($tanggal) ?></td>
                                    <td class="border px-4 py-2 text-green-700"><?= rupiah($untung) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>
