<?php
session_start();
require 'config.php';

// Pastikan zona waktu sesuai WIB
date_default_timezone_set('Asia/Jakarta');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['nama_pelanggan'], $_POST['bagian'], $_POST['berat'])) {
        echo "<script>alert('Data tidak lengkap.'); window.history.back();</script>";
        exit;
    }

    $nama_pelanggan = $conn->real_escape_string($_POST['nama_pelanggan']);
    $bagian = $_POST['bagian'];
    $berat = $_POST['berat'];

    // Ambil harga dari tabel bagian_ayam
    $hargaMap = [];
    $result = $conn->query("SELECT nama, harga FROM bagian_ayam");
    while ($row = $result->fetch_assoc()) {
        $hargaMap[$row['nama']] = (float)$row['harga'];
    }

    // Ambil stok dari stock_barang
    $stokMap = [];
    $stokResult = $conn->query("SELECT nama_bagian, jumlah_kg FROM stock_barang");
    while ($row = $stokResult->fetch_assoc()) {
        $stokMap[$row['nama_bagian']] = (float)$row['jumlah_kg'];
    }

    // Waktu sekarang
    $tanggal = date('Y-m-d');
    $waktu   = date('H:i:s');

    $total_harga = 0;
    $subtotals = [];

    // Validasi stok dan hitung total
    for ($i = 0; $i < count($bagian); $i++) {
        $b = $bagian[$i];
        $br = floatval($berat[$i]);

        // Cek stok cukup
        if (!isset($stokMap[$b]) || $stokMap[$b] < $br) {
            $sisa = isset($stokMap[$b]) ? $stokMap[$b] : 0;
            echo "<script>alert('Stok untuk $b tidak cukup. Sisa stok: $sisa kg'); window.history.back();</script>";
            exit;
        }

        $harga = $hargaMap[$b] ?? 0;
        $subtotal = $br * $harga;
        $total_harga += $subtotal;
        $subtotals[] = $subtotal;
    }

    // Simpan ke tabel pesanan
    $queryPesanan = "INSERT INTO pesanan (nama_pelanggan, total_harga, tanggal, waktu)
                     VALUES ('$nama_pelanggan', $total_harga, '$tanggal', '$waktu')";
    if (!$conn->query($queryPesanan)) {
        echo "<script>alert('Gagal menyimpan pesanan: " . $conn->error . "'); window.history.back();</script>";
        exit;
    }
    $id_pesanan = $conn->insert_id;

    // Simpan detail + kurangi stok
    for ($i = 0; $i < count($bagian); $i++) {
        $b = $conn->real_escape_string($bagian[$i]);
        $br = floatval($berat[$i]);
        $sub = $subtotals[$i];

        // Simpan detail
        $queryDetail = "INSERT INTO pesanan_detail (id_pesanan, bagian, berat, subtotal)
                        VALUES ($id_pesanan, '$b', $br, $sub)";
        if (!$conn->query($queryDetail)) {
            echo "<script>alert('Gagal menyimpan detail: " . $conn->error . "'); window.history.back();</script>";
            exit;
        }

        // Kurangi stok
        $updateStok = $conn->prepare("UPDATE stock_barang SET jumlah_kg = jumlah_kg - ? WHERE nama_bagian = ?");
        $updateStok->bind_param("ds", $br, $b);
        if (!$updateStok->execute()) {
            echo "<script>alert('Gagal mengurangi stok untuk $b'); window.history.back();</script>";
            exit;
        }
    }

    // Sukses
    header("Location: lihat_pesanan.php");
    exit;
}
?>
