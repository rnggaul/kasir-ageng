<?php
session_start();
if (!isset($_SESSION['admin']) || !isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}
require 'config.php';

// Tambah admin baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        $pesan = "✅ Admin berhasil ditambahkan.";
    } else {
        $pesan = "❌ Gagal menambahkan admin. Username mungkin sudah digunakan.";
    }
}

// Hapus admin
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM admin WHERE id = $id");
    header("Location: kelola_admin.php");
    exit;
}

// Ambil daftar admin
$data_admin = $conn->query("SELECT * FROM admin ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-white w-screen h-screen overflow-y-auto font-sans">

<!-- Header -->
<header class="flex justify-between items-center bg-white shadow px-6 py-4">
    <div class="flex items-center gap-4">
        <img src="LOGO_AJF.jpg" alt="Logo AJF" class="w-12 h-12 object-contain">
        <h1 class="text-3xl font-bold text-gray-800">Kelola Admin</h1>
    </div>
    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
        Logout
    </a>
</header>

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
                <a href="kelola_admin.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-6 rounded transition text-left font-semibold">👥 Kelola Admin</a>
                <a href="lihat_keuntungan.php" class="bg-green-700 hover:bg-green-800 text-white px-4 py-6 rounded transition text-left">💰 Total Keuntungan</a>
            <?php endif; ?>
        </div>

        <!-- Konten utama -->
        <div class="flex-1 flex flex-col gap-6">
            <!-- Notifikasi -->
            <?php if (isset($pesan)): ?>
                <div class="text-sm bg-blue-100 text-blue-800 px-4 py-2 rounded shadow"><?= $pesan ?></div>
            <?php endif; ?>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Form tambah admin -->
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-xl font-semibold mb-4 text-gray-700">➕ Tambah Admin Baru</h3>
                    <form method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Username</label>
                            <input type="text" name="username" required
                                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Password</label>
                            <input type="password" name="password" required
                                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <button type="submit"
                                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded transition">
                            Tambah Admin
                        </button>
                    </form>
                </div>

                <!-- Tabel daftar admin -->
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-xl font-semibold mb-4 text-gray-700">👥 Daftar Admin</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border text-sm text-left">
                            <thead class="bg-gray-100 text-gray-600">
                                <tr>
                                    <th class="px-4 py-2 border">ID</th>
                                    <th class="px-4 py-2 border">Username</th>
                                    <th class="px-4 py-2 border">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y">
                                <?php while ($row = $data_admin->fetch_assoc()): ?>
                                    <tr>
                                        <td class="px-4 py-2 border"><?= $row['id'] ?></td>
                                        <td class="px-4 py-2 border"><?= htmlspecialchars($row['username']) ?></td>
                                        <td class="px-4 py-2 border text-center">
                                            <a href="?hapus=<?= $row['id'] ?>"
                                               onclick="return confirm('Yakin ingin menghapus admin ini?')"
                                               class="text-red-600 hover:underline">🗑 Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>
