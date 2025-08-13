<?php
session_start();
require 'config.php';

if (!isset($_SESSION['admin']) || !isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}

// Proses update harga
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id'], $_POST['harga'])) {
        $id = intval($_POST['id']);
        $harga = floatval($_POST['harga']);
        $conn->query("UPDATE bagian_ayam SET harga = $harga WHERE id = $id");
        header("Location: ubah_harga.php?success=1");
        exit;
    }

    // Tambah bagian ayam baru
    if (isset($_POST['tambah_bagian']) && !empty($_POST['nama_bagian']) && isset($_POST['harga_bagian'])) {
        $nama = $conn->real_escape_string(trim($_POST['nama_bagian']));
        $harga = floatval($_POST['harga_bagian']);

        if ($nama !== '') {
            $conn->query("INSERT INTO bagian_ayam (nama, harga) VALUES ('$nama', $harga)");
            $conn->query("INSERT INTO stock_barang (nama_bagian, jumlah_kg) VALUES ('$nama', 0)");
            header("Location: ubah_harga.php?added=1");
            exit;
        }
    }
}

// Hapus bagian ayam
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $getNama = $conn->query("SELECT nama FROM bagian_ayam WHERE id = $id")->fetch_assoc();
    if ($getNama) {
        $nama = $conn->real_escape_string($getNama['nama']);
        $conn->query("DELETE FROM stock_barang WHERE nama_bagian = '$nama'");
    }
    $conn->query("DELETE FROM bagian_ayam WHERE id = $id");
    header("Location: ubah_harga.php?deleted=1");
    exit;
}

$data = $conn->query("SELECT * FROM bagian_ayam ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Harga Bagian Ayam</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-white w-screen h-screen overflow-y-auto overflow-x-hidden font-sans">

<!-- Header -->
<header class="flex justify-between items-center bg-white shadow px-6 py-4">
    <div class="flex items-center gap-4">
        <img src="LOGO_AJF.jpg" alt="Logo AJF" class="w-12 h-12 object-contain">
        <h1 class="text-3xl font-bold text-gray-800">Ubah Harga Bagian Ayam</h1>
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
            <a href="ubah_harga.php" class="bg-indigo-700 hover:bg-indigo-800 text-white px-4 py-6 rounded transition text-left">⚙️ Ubah Harga & Bagian</a>
            <a href="stock_barang.php" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-6 rounded transition text-left">📦 Stok Barang</a>
            <?php if ($_SESSION['role'] === 'pemilik'): ?>
                <a href="harga_modal.php" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-6 rounded transition text-left">💰 Harga Modal Barang</a>
                <a href="kelola_admin.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-6 rounded transition text-left">👥 Kelola Admin</a>
                <a href="lihat_keuntungan.php" class="bg-green-700 hover:bg-green-800 text-white px-4 py-6 rounded transition text-left">💰 Total Keuntungan</a>
            <?php endif; ?>
        </div>

        <!-- Konten kanan -->
        <div class="flex-1 space-y-6">
            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-100 text-green-800 p-3 rounded w-full text-center">✅ Harga berhasil diperbarui!</div>
            <?php elseif (isset($_GET['added'])): ?>
                <div class="bg-blue-100 text-blue-800 p-3 rounded w-full text-center">✅ Bagian ayam baru berhasil ditambahkan!</div>
            <?php elseif (isset($_GET['deleted'])): ?>
                <div class="bg-red-100 text-red-800 p-3 rounded w-full text-center">🗑️ Bagian ayam berhasil dihapus!</div>
            <?php endif; ?>

            <!-- Tabel Harga -->
            <div class="overflow-x-auto bg-white border rounded-xl shadow-md w-full">
                <table class="min-w-full text-sm">
                    <thead class="bg-blue-100 text-blue-800 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-4 py-2 border-b text-left">ID</th>
                            <th class="px-4 py-2 border-b text-left">Nama Bagian</th>
                            <th class="px-4 py-2 border-b text-left">Harga (Rp)</th>
                            <th class="px-4 py-2 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while ($row = $data->fetch_assoc()): ?>
                            <tr class="hover:bg-blue-50">
                                <form method="POST" class="contents">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <td class="px-4 py-2"><?= $row['id'] ?></td>
                                    <td class="px-4 py-2 capitalize"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td class="px-4 py-2">
                                        <input type="number" name="harga" step="100" min="0" value="<?= $row['harga'] ?>" class="border rounded px-2 py-1 w-32 text-right">
                                    </td>
                                    <td class="px-4 py-2 text-center flex gap-2 justify-center">
                                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded text-xs">💾 Simpan</button>
                                        <a href="ubah_harga.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus bagian ini?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded text-xs">🗑️ Hapus</a>
                                    </td>
                                </form>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Form Tambah Bagian Ayam Baru -->
            <div class="w-full p-6 bg-white border border-gray-200 rounded-xl shadow">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">➕ Tambah Bagian Ayam Baru</h2>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Nama Bagian:</label>
                        <input type="text" name="nama_bagian" required placeholder="Contoh: Leher" class="w-full border px-3 py-2 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Harga per Kg (Rp):</label>
                        <input type="number" name="harga_bagian" step="100" min="0" required class="w-full border px-3 py-2 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div class="pt-1">
                        <button type="submit" name="tambah_bagian" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg">➕ Tambah Bagian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

</body>
</html>
