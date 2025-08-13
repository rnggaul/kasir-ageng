<?php
session_start();
require 'config.php';

// Cek login dan role
if (!isset($_SESSION['admin']) || $_SESSION['role'] !== 'pemilik') {
    header("Location: index.php");
    exit;
}

// Ambil semua data admin
$admin_result = $conn->query("SELECT * FROM admin");

// Hitung keuntungan per hari selama 7 hari terakhir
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

// Inisialisasi array tanggal dan keuntungan
$keuntungan_per_hari = [];
for ($i = 6; $i >= 0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));
    $keuntungan_per_hari[$tanggal] = 0;
}

// Hitung keuntungan bersih
while ($row = $result->fetch_assoc()) {
    $tanggal = $row['tanggal'];
    $harga_satuan = (float)$row['harga_satuan'];
    $modal = (float)$row['harga_modal'];
    $berat = (float)$row['berat'];
    $keuntungan = ($harga_satuan - $modal) * $berat;

    if (isset($keuntungan_per_hari[$tanggal])) {
        $keuntungan_per_hari[$tanggal] += $keuntungan;
    }
}

$tanggal = array_keys($keuntungan_per_hari);
$keuntungan = array_values($keuntungan_per_hari);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Usaha</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Header -->
    <div class="w-full px-8 py-4 shadow flex justify-between items-center bg-white">
        <h1 class="text-xl font-semibold text-gray-800">
            Dashboard 
        </h1>
        <a href="kasir.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition">
            📂 Kelola Usaha
        </a>
    </div>

    <!-- Konten -->
    <div class="max-w-7xl mx-auto mt-8 px-6 space-y-10">

        <!-- Grid dua kolom sejajar -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Grafik Keuntungan -->
            <div class="bg-white p-6 rounded-xl shadow-lg w-full">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">📈 Keuntungan 7 Hari Terakhir</h2>
                <canvas id="lineChart" class="w-full h-64"></canvas>
            </div>

            <!-- Daftar Admin -->
            <div class="bg-white p-6 rounded-xl shadow-lg w-full">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">👤 Daftar Admin</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full table-auto border border-gray-300 text-base rounded-lg overflow-hidden">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-2 border">No</th>
                                <th class="px-4 py-2 border">Username</th>
                                <th class="px-4 py-2 border">Role</th>
                            </tr>
                        </thead>
                        <tbody class="text-center text-gray-700">
                            <?php $no = 1; while ($row = $admin_result->fetch_assoc()) : ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border"><?= $no++; ?></td>
                                <td class="px-4 py-2 border"><?= htmlspecialchars($row['username']); ?></td>
                                <td class="px-4 py-2 border capitalize"><?= $row['role']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Script -->
    <script>
        const ctx = document.getElementById('lineChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($tanggal); ?>,
                datasets: [{
                    label: 'Keuntungan (Rp)',
                    data: <?= json_encode($keuntungan); ?>,
                    borderWidth: 2,
                    borderColor: 'rgba(59, 130, 246, 1)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(59, 130, 246, 1)',
                    pointRadius: 5,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.raw.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
