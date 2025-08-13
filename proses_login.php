<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Ambil data dari tabel admin berdasarkan username
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password dengan hash
        if (password_verify($password, $user['password'])) {
            // Simpan data login ke session
            $_SESSION['admin'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect berdasarkan role
            if ($user['role'] === 'pemilik') {
                header("Location: pemilik.php");
                exit;
            } elseif ($user['role'] === 'karyawan') {
                header("Location: kasir.php");
                exit;
            } else {
                echo "<script>alert('Role tidak dikenali.'); window.location='index.php';</script>";
            }
        } else {
            echo "<script>alert('Password salah!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit;
}
?>
