<?php
    session_start();

    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $global_cart_count = array_sum($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'PHPStore' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">

<nav class="bg-slate-900 text-white p-4 shadow-lg mb-8 sticky top-0 z-50">
    <div class="container mx-auto flex justify-between items-center">
        <a href="index.php" class="text-xl tracking-tight flex flex-row gap-2 items-center justify-center text-start">
            <img src="https://cdn.freebiesupply.com/logos/large/2x/php-1-logo-png-transparent.png" width="50" height="50" alt="php logo">
            <span class="font-bold">
                Store
            </span>
        </a>
        <div class="space-x-6 flex flex-row items-center justify-center">
            <a href="index.php" class="hover:text-blue-400">Termékek</a>
            <a href="cart.php" class="hover:text-blue-400 font-medium">
                Kosár (<?= $global_cart_count ?>)
            </a>
            <p class="text-slate-400">Bejelentkezve mint: <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></p>

            <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                Kijelentkezés
            </a>
        </div>
    </div>
</nav>

<main class="container mx-auto px-4 pb-12 flex items-center justify-center min-h-screen">
    <?= $content ?>
</main>

<footer class="border-t bg-slate-50 border-slate-200 mt-auto py-8 text-center text-slate-500">
    <p>&copy; 2026 - PHPStore</p>
</footer>
</body>
</html>