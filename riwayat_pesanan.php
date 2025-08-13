<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}
require 'config.php';

// Ambil data pesanan 7 hari terakhir
$result = $conn->query("
    SELECT * FROM pesanan
    WHERE tanggal >= CURDATE() - INTERVAL 6 DAY
    ORDER BY tanggal DESC, waktu DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-white min-h-screen w-screen overflow-x-hidden font-sans">

<!-- Header -->
<header class="w-full bg-white shadow px-6 py-4 flex justify-between items-center sticky top-0 z-50">
    <h2 class="text-3xl font-bold text-purple-800">📖 Riwayat Pesanan 7 Hari Terakhir</h2>
    <div class="flex gap-2">
        <a href="lihat_pesanan.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">← Kembali</a>
    </div>
</header>

<!-- Konten -->
<main class="p-6 w-full">
    <div class="overflow-auto max-h-[80vh] border border-gray-300 rounded-xl shadow-md bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-purple-100 text-purple-800 uppercase text-xs tracking-wider sticky top-0 z-10">
                <tr>
                    <th class="px-4 py-2 text-left border-b">Tanggal</th>
                    <th class="px-4 py-2 text-left border-b">Jam</th>
                    <th class="px-4 py-2 text-left border-b">Pelanggan</th>
                    <th class="px-4 py-2 text-left border-b">Total Harga</th>
                    <th class="px-4 py-2 text-left border-b">Cetak</th>
                </tr>
            </thead>
            <tbody class="text-gray-800 bg-white divide-y divide-gray-100">
                <?php
                $total_mingguan = 0;
                $tanggal_terakhir = '';
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $tanggal = date('d/m/Y', strtotime($row['tanggal']));
                        $waktu = $row['waktu'];
                        $nama = htmlspecialchars($row['nama_pelanggan']);
                        $harga = number_format($row['total_harga'], 0, ',', '.');
                        $total_mingguan += $row['total_harga'];

                        // Baris pembatas jika tanggal berubah
                        if ($tanggal !== $tanggal_terakhir) {
                            echo "
                            <tr class='bg-purple-50'>
                                <td colspan='5' class='px-4 py-2 font-semibold text-purple-700 text-sm border-t border-purple-300'>
                                    📅 Tanggal: <span class='font-bold'>$tanggal</span>
                                </td>
                            </tr>";
                            $tanggal_terakhir = $tanggal;
                        }

                        echo "
                        <tr class='hover:bg-purple-50'>
                            <td class='px-4 py-2'>$tanggal</td>
                            <td class='px-4 py-2'>$waktu</td>
                            <td class='px-4 py-2'>$nama</td>
                            <td class='px-4 py-2'>Rp $harga</td>
                            <td class='px-4 py-2'>
                                <a href='cetak_nota.php?id={$row['id']}' target='_blank'
                                   class='bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs'>Nota</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='px-4 py-4 text-center text-gray-500'>Tidak ada data pesanan 7 hari terakhir.</td></tr>";
                }
                ?>
            </tbody>
            <tfoot class="bg-gray-100 text-gray-900 font-semibold">
                <tr>
                    <td colspan="3" class="px-4 py-3 text-right">Total 7 Hari:</td>
                    <td colspan="2" class="px-4 py-3 text-left text-purple-800">Rp <?= number_format($total_mingguan, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</main>

</body>
</html>
