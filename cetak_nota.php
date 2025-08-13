<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}
require 'config.php';

// Set zona waktu ke WIB
date_default_timezone_set('Asia/Jakarta');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data pesanan utama
$stmt = $conn->prepare("SELECT * FROM pesanan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();

if (!$pesanan) {
    echo "❌ Data pesanan tidak ditemukan.";
    exit;
}

// Ambil data detail pesanan
$stmt = $conn->prepare("SELECT * FROM pesanan_detail WHERE id_pesanan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$detail = $stmt->get_result();

// Ambil tanggal dan jam saat ini
$tanggal = date('Y-m-d');
$jam     = date('H:i:s');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Nota</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white shadow-lg p-6 rounded-lg w-full max-w-md text-center">
    <h2 class="text-xl font-bold mb-4 text-blue-800">🧾 Nota Penjualan</h2>
    <p><strong>Nama:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan']) ?></p>
    <p><strong>Tanggal:</strong> <?= $tanggal ?> | <strong>Jam:</strong> <?= $jam ?></p>

    <hr class="my-4">

    <table class="w-full text-sm text-left mb-4 border">
        <thead class="bg-blue-100 text-blue-800">
            <tr>
                <th class="px-2 py-1 border">Pesanan</th>
                <th class="px-2 py-1 border text-right">Berat (kg)</th>
                <th class="px-2 py-1 border text-right">Harga</th>
            </tr>
        </thead>
        <tbody class="text-gray-800">
        <?php 
        $total_semua = 0;
        while ($row = $detail->fetch_assoc()):
            $nama_bagian = strtolower($row['bagian']);

            // Ambil harga dari tabel bagian_ayam
            $stmtHarga = $conn->prepare("SELECT harga FROM bagian_ayam WHERE LOWER(nama) = ?");
            $stmtHarga->bind_param("s", $nama_bagian);
            $stmtHarga->execute();
            $resultHarga = $stmtHarga->get_result();
            $harga = 0;

            if ($resultHarga && $hargaRow = $resultHarga->fetch_assoc()) {
                $harga = $hargaRow['harga'];
            }

            $subtotal = $row['berat'] * $harga;
            $total_semua += $subtotal;
        ?>
            <tr class="border-t">
                <td class="px-2 py-1 border"><?= htmlspecialchars($row['bagian']) ?></td>
                <td class="px-2 py-1 border text-right"><?= number_format($row['berat'], 2) ?></td>
                <td class="px-2 py-1 border text-right">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <p class="text-right font-semibold text-gray-900">Total: Rp <?= number_format($total_semua, 0, ',', '.') ?></p>

    <button onclick="window.print()" class="mt-4 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
        🖨️ Cetak Nota
    </button>
</div>

</body>
</html>
