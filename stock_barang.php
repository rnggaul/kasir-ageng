<?php
session_start();
if (!isset($_SESSION['admin']) || !in_array($_SESSION['role'], ['pemilik', 'karyawan'])) {
    header("Location: index.php");
    exit;
}

require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['jumlah_tambah'])) {
    $id = intval($_POST['id']);
    $jumlah_tambah = floatval($_POST['jumlah_tambah']);

    $cek = $conn->query("SELECT jumlah_kg FROM stock_barang WHERE id = $id")->fetch_assoc();
    $stok_lama = floatval($cek['jumlah_kg']);
    $jumlah_baru = $stok_lama + $jumlah_tambah;

    $stmt = $conn->prepare("UPDATE stock_barang SET jumlah_kg = ? WHERE id = ?");
    $stmt->bind_param("di", $jumlah_baru, $id);
    $stmt->execute();

    $admin = $_SESSION['admin'];

    $conn->query("INSERT INTO riwayat_stok (id_stok, jumlah_tambah, waktu, ditambahkan_oleh)
                  VALUES ($id, $jumlah_tambah, NOW(), '$admin')");

    $sukses = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Stok Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-white w-screen h-screen overflow-y-auto overflow-x-hidden font-sans">

<!-- Header -->
<header class="flex justify-between items-center bg-white shadow px-6 py-4">
    <div class="flex items-center gap-4">
        <img src="LOGO_AJF.jpg" alt="Logo AJF" class="w-12 h-12 object-contain">
        <h1 class="text-3xl font-bold text-gray-800">Stok Barang</h1>
    </div>
    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
        Logout
    </a>
</header>

<!-- Layout -->
<main class="w-full h-full p-6">
    <div class="flex gap-6">
        <!-- Sidebar -->
        <div class="flex flex-col gap-3 w-72 min-h-[750px] bg-white p-4 rounded-lg shadow">
            <a href="kasir.php" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-6 rounded transition text-left font-semibold text-lg">🧾 Kasir</a>
            <a href="lihat_pesanan.php" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-6 rounded transition text-left">🔍 Lihat Semua Pesanan</a>
            <a href="ubah_harga.php" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-6 rounded transition text-left">⚙️ Ubah Harga & Bagian</a>
            <a href="stock_barang.php" class="bg-purple-700 text-white px-4 py-6 rounded transition text-left font-semibold">📦 Stok Barang</a>

            <?php if ($_SESSION['role'] === 'pemilik'): ?>
                <a href="harga_modal.php" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-6 rounded transition text-left">💰 Harga Modal Barang</a>
                <a href="kelola_admin.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-6 rounded transition text-left">👥 Kelola Admin</a>
                <a href="lihat_keuntungan.php" class="bg-green-700 hover:bg-green-800 text-white px-4 py-6 rounded transition text-left">💰 Total Keuntungan</a>
            <?php endif; ?>
        </div>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col gap-10">
            <?php if (isset($sukses)): ?>
                <div class="p-4 bg-green-100 text-green-700 rounded shadow">
                    ✅ Stok berhasil ditambahkan.
                </div>
            <?php endif; ?>

            <!-- Tambah Stok -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">➕ Tambah Stok</h2>
                <form method="POST" class="flex flex-col gap-4 md:flex-row items-center">
                    <select name="id" required class="w-full md:w-1/3 border px-4 py-2 rounded">
                        <option value="">Pilih Bagian Ayam</option>
                        <?php
                        $opsi = $conn->query("SELECT id, nama_bagian FROM stock_barang ORDER BY nama_bagian ASC");
                        while ($o = $opsi->fetch_assoc()): ?>
                            <option value="<?= $o['id'] ?>"><?= htmlspecialchars($o['nama_bagian']) ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input type="number" name="jumlah_tambah" step="0.01" min="0.01" placeholder="Jumlah (kg)" required class="w-full md:w-1/3 border px-4 py-2 rounded">
                    <button type="submit" class="w-full md:w-1/3 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                        ✅ Tambah Stok
                    </button>
                </form>
            </div>

            <!-- Tabel Stok -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">📦 Daftar Stok Ayam</h2>
                <table class="min-w-full text-sm border rounded overflow-hidden">
                    <thead class="bg-blue-100 text-blue-800 uppercase">
                        <tr>
                            <th class="px-6 py-3 border-b text-center">No</th>
                            <th class="px-6 py-3 border-b text-center">Bagian Ayam</th>
                            <th class="px-6 py-3 border-b text-center">Stok (kg)</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <?php
                        $result = $conn->query("SELECT * FROM stock_barang ORDER BY nama_bagian ASC");
                        $no = 1;
                        while ($row = $result->fetch_assoc()):
                        ?>
                        <tr class="border-t">
                            <td class="px-6 py-3 text-center"><?= $no++ ?></td>
                            <td class="px-6 py-3 text-center"><?= htmlspecialchars($row['nama_bagian']) ?></td>
                            <td class="px-6 py-3 text-center"><?= number_format($row['jumlah_kg'], 2) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Riwayat Penambahan -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">📈 Riwayat Penambahan Stok</h2>
                <table class="min-w-full text-sm border rounded overflow-hidden">
                    <thead class="bg-green-100 text-green-800 uppercase">
                        <tr>
                            <th class="px-4 py-2 border">Waktu</th>
                            <th class="px-4 py-2 border">Bagian Ayam</th>
                            <th class="px-4 py-2 border">Jumlah Ditambah (kg)</th>
                            <th class="px-4 py-2 border">Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $riwayat = $conn->query("SELECT r.*, s.nama_bagian FROM riwayat_stok r JOIN stock_barang s ON r.id_stok = s.id ORDER BY r.waktu DESC LIMIT 20");
                        while ($r = $riwayat->fetch_assoc()):
                        ?>
                        <tr class="border-t">
                            <td class="px-4 py-2 text-center"><?= $r['waktu'] ?></td>
                            <td class="px-4 py-2 text-center"><?= htmlspecialchars($r['nama_bagian']) ?></td>
                            <td class="px-4 py-2 text-center"><?= number_format($r['jumlah_tambah'], 2) ?></td>
                            <td class="px-4 py-2 text-center"><?= htmlspecialchars($r['ditambahkan_oleh']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</main>
</body>
</html>
