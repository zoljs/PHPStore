<?php
    session_start();
    require_once __DIR__ . '/../src/helpers/cart.php';

    ensureCartExists();
    $global_cart_count = getCartItemCount();
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'PHPStore', ENT_QUOTES, 'UTF-8') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen">
    <nav class="bg-white text-white mb-8 sticky top-0 z-50">
        <div class="bg-black h-10 w-full text-center items-center justify-center flex">Készülj fel a tavaszra: válogatott darabok 20% kedvezménnyel.</div>
        <div class="w-full flex justify-between items-center p-4 border-b border-gray-300">
            <a href="index.php" class="text-xl tracking-tight flex flex-row gap-2 items-center justify-center text-start">
                <img src="https://cdn.freebiesupply.com/logos/large/2x/php-1-logo-png-transparent.png" width="50" height="50" alt="php logo">
                <span class="text-black">
                    Store
                </span>
            </a>

            <div class="flex flex-row gap-10">
                <a href="index.php" class="group relative text-md text-slate-900 hover:text-slate-800 flex flex-col items-center justify-center">
                    Újdonságok
                    <div class="absolute -bottom-0 h-0.5 w-0 group-hover:w-full transition-all duration-300 bg-black"></div>
                </a>
                <a href="index.php" class="group relative text-md text-slate-900 hover:text-slate-800 flex flex-col items-center justify-center">
                    Ruházat
                    <div class="absolute bottom-0 h-0.5 w-0 group-hover:w-full transition-all duration-300 bg-black"></div>
                </a>
                <a href="index.php" class="group relative text-md text-slate-900 hover:text-slate-800 flex flex-col items-center justify-center">
                    Kiegészítők
                    <div class="absolute bottom-0 h-0.5 w-0 group-hover:w-full transition-all duration-300 bg-black"></div>
                </a>
                <a href="index.php" class="group relative text-md text-slate-900 hover:text-slate-800 flex flex-col items-center justify-center">
                    Akció
                    <div class="absolute bottom-0 h-0.5 w-0 group-hover:w-full transition-all duration-300 bg-black"></div>
                </a>
            </div>

            <div class="space-x-6 flex flex-row items-center justify-center">
                <p class="text-black flex flex-row gap-2">
                    <i data-lucide="user" class="text-black"></i>
                    <?= htmlspecialchars($_SESSION['user_name']) ?>
                </p>

                <a href="cart.php" class="text-black font-medium flex flex-row gap-2">
                    <i data-lucide="shopping-cart" class="text-black"></i>
                    (<?= $global_cart_count ?>)
                </a>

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

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>