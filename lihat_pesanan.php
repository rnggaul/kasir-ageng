<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}
require 'config.php';

// Proses hapus (jika tombol aktif kembali)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $hapus_id = intval($_POST['hapus_id']);
    $conn->query("DELETE FROM pesanan_detail WHERE id_pesanan = $hapus_id");
    $conn->query("DELETE FROM pesanan WHERE id = $hapus_id");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Harian</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-white w-screen h-screen overflow-y-auto overflow-x-hidden font-sans">

<!-- Header -->
<header class="flex justify-between items-center bg-white shadow px-6 py-4">
    <div class="flex items-center gap-4">
        <img src="LOGO_AJF.jpg" alt="Logo AJF" class="w-12 h-12 object-contain">
        <h1 class="text-3xl font-bold text-gray-800">Pesanan Hari Ini</h1>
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
            <a href="kasir.php" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-6 rounded transition text-left font-semibold text-lg flex items-center justify-left">🧾 Kasir</a>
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
            <div class="flex flex-wrap gap-2 mb-4">
                <a href="riwayat_pesanan.php" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg shadow">
                    📖 Riwayat Pesanan 7 Hari Terakhir
                </a>
            </div>

            <div class="overflow-auto max-h-[75vh] border border-gray-300 rounded-xl shadow-md bg-white">
                <table class="min-w-full text-sm">
                    <thead class="bg-blue-100 text-blue-800 uppercase text-xs tracking-wider sticky top-0 z-10">
                        <tr>
                            <th class="px-4 py-2 text-left border-b">Nama Pelanggan</th>
                            <th class="px-4 py-2 text-left border-b">Total Harga</th>
                            <th class="px-4 py-2 text-left border-b">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-800 bg-white divide-y divide-gray-100">
                        <?php
                        $result = $conn->query("SELECT * FROM pesanan WHERE tanggal = CURDATE() AND total_harga > 0 ORDER BY id DESC");
                        $total_harian = 0;
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $id = $row['id'];
                                $nama = htmlspecialchars($row['nama_pelanggan']);
                                $harga = number_format($row['total_harga'], 0, ',', '.');

                                echo "
                                <tr class='hover:bg-blue-50'>
                                    <td class='px-4 py-2 whitespace-nowrap'>$nama</td>
                                    <td class='px-4 py-2 whitespace-nowrap'>Rp $harga</td>
                                    <td class='px-4 py-2 whitespace-nowrap'>
                                        <div class='flex gap-2'>
                                            <!--<form method='POST' onsubmit='return confirm(\"Yakin ingin menghapus pesanan ini?\")'>
                                                <input type='hidden' name='hapus_id' value='$id'>
                                                <button type='submit' class='bg-red-400 hover:bg-red-500 text-white px-3 py-1 rounded text-xs'>Hapus</button>
                                            </form>-->
                                            <a href='cetak_nota.php?id=$id' target='_blank' class='bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs'>Cetak Nota</a>
                                        </div>
                                    </td>
                                </tr>";
                                $total_harian += $row['total_harga'];
                            }
                        } else {
                            echo "<tr><td colspan='3' class='px-4 py-4 text-center text-gray-500'>Belum ada pesanan hari ini.</td></tr>";
                        }
                        ?>
                    </tbody>
                    <tfoot class="bg-gray-100 text-gray-900 font-semibold">
                        <tr>
                            <td class="px-4 py-3 text-right" colspan="2">Total Harian:</td>
                            <td class="px-4 py-3">Rp <?= number_format($total_harian, 0, ',', '.') ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</main>

</body>
</html>
