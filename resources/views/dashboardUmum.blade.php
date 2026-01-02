<?php
session_start();
$isLogin = isset($_SESSION['login']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-sans bg-gray-100">

<!-- HEADER -->
<header class="bg-[#62412a] text-white px-8 py-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold">VisoulGive</h1>
    <div class="space-x-4">
        <?php if ($isLogin): ?>
            <span>Halo, <?= $_SESSION['nama']; ?></span>
            <a href="logout.php" class="hover:underline">Logout</a>
        <?php else: ?>
            <a href="{{ route('login') }}" class="hover:underline">Login</a>
        <?php endif; ?>
    </div>
</header>

<!-- HERO -->
<section class="bg-gray-300 text-center py-16">
    <h2 class="text-3xl font-semibold leading-relaxed">
        Satu langkah kecilmu,<br>
        satu harapan besar bagi sesama.
    </h2>
</section>

<!-- MENU DONASI -->
<section class="flex justify-center gap-6 my-10">
    <a href="login.php"
       class="w-72 p-8 bg-white text-center rounded-2xl font-bold text-lg
              shadow-lg hover:shadow-xl transition duration-300">
        💰<br>Donasi Dana
    </a>

    <a href="login.php"
       class="w-72 p-8 bg-white text-center rounded-2xl font-bold text-lg
              shadow-lg hover:shadow-xl transition duration-300">
        📦<br>Donasi Barang
    </a>
</section>

<!-- CAMPAIGN -->
<section class="px-8">
    <h3 class="text-2xl font-semibold mb-4">Campaign Aktif</h3>

    <div class="bg-white rounded-2xl overflow-hidden w-72 shadow-md">
        <img src="banjir.jpg" alt="Banjir" class="w-full">
        <div class="p-4">
            <h4 class="font-bold text-lg">Banjir di Bekasi</h4>
            <p class="text-gray-600">Progress bantuan: 85%</p>
        </div>
    </div>
</section>

</body>
</html>
