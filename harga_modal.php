<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['role'] !== 'pemilik') {
    header("Location: index.php");
    exit;
}
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['harga_modal'])) {
    $id = intval($_POST['id']);
    $harga_modal = intval($_POST['harga_modal']);
    $stmt = $conn->prepare("UPDATE bagian_ayam SET harga_modal = ? WHERE id = ?");
    $stmt->bind_param("ii", $harga_modal, $id);
    $stmt->execute();
    $berhasil = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Harga Modal Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-white w-screen min-h-screen overflow-x-hidden font-sans">

<!-- Header -->
<header class="flex justify-between items-center bg-white shadow px-6 py-4">
    <div class="flex items-center gap-4">
        <img src="LOGO_AJF.jpg" alt="Logo AJF" class="w-12 h-12 object-contain">
        <h1 class="text-3xl font-bold text-gray-800">Harga Modal Barang</h1>
    </div>
    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
        Logout
    </a>
</header>

<main class="w-full h-full p-6 flex gap-6">
    <!-- Sidebar -->
    <div class="flex flex-col gap-3 w-72 min-h-[750px] bg-white p-4 rounded-lg shadow">
        <a href="kasir.php" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-6 rounded transition text-left font-semibold text-lg flex items-center justify-l">🧾 Kasir</a>
        <a href="lihat_pesanan.php" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-6 rounded transition text-left">🔍 Lihat Semua Pesanan</a>
        <a href="ubah_harga.php" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-6 rounded transition text-left">⚙️ Ubah Harga & Bagian</a>
        <a href="stock_barang.php" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-6 rounded transition text-left">📦 Stok Barang</a>
        <a href="harga_modal.php" class="bg-orange-600 text-white px-4 py-6 rounded transition text-left font-semibold">💰 Harga Modal Barang</a>
        <a href="kelola_admin.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-6 rounded transition text-left">👥 Kelola Admin</a>
        <a href="lihat_keuntungan.php" class="bg-green-700 hover:bg-green-800 text-white px-4 py-6 rounded transition text-left">💰 Total Keuntungan</a>
    </div>

    <!-- Konten Utama -->
    <div class="flex-1 bg-white p-6 rounded-lg shadow">
        <?php if (isset($berhasil)): ?>
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                ✅ Harga modal berhasil diperbarui.
            </div>
        <?php endif; ?>

        <div class="overflow-x-auto">
            <table class="min-w-full border text-sm text-left rounded shadow">
                <thead class="bg-blue-100 text-blue-800 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-4 py-2 border-b">Bagian</th>
                        <th class="px-4 py-2 border-b">Harga Modal (Rp)</th>
                        <th class="px-4 py-2 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM bagian_ayam ORDER BY nama ASC");
                    while ($row = $result->fetch_assoc()):
                    ?>
                    <tr class="border-t">
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <td class="px-4 py-2"><?= htmlspecialchars($row['nama']) ?></td>
                            <td class="px-4 py-2">
                                <input type="number" name="harga_modal" value="<?= $row['harga_modal'] ?>" min="0"
                                       class="w-full px-2 py-1 border rounded text-right">
                            </td>
                            <td class="px-4 py-2 text-center">
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                                    💾 Simpan
                                </button>
                            </td>
                        </form>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

</body>
</html>
