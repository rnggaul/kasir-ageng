<?php
 session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-white min-h-screen flex items-center justify-center px-4">

    <div class="bg-white shadow-2xl rounded-2xl p-8 max-w-md w-full text-center">
        <!-- Logo AJF -->
        <div class="flex justify-center mb-4">
            <img src="LOGO_AJF.jpg" alt="AJF Group Logo" class="w-24 h-24 object-contain rounded-full shadow-md">
        </div>

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-gray-800 mb-2">🔐 Login Admin</h2>
        <p class="text-sm text-gray-500 mb-6">Masuk untuk mengelola sistem penjualan ayam potong</p>

        <!-- Form Login -->
        <form method="POST" action="proses_login.php" class="space-y-4 text-left">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-300">
                Login
            </button>
        </form>
    </div>

</body>
</html>
