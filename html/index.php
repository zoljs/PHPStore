<?php
    session_start();
    ob_start();
    if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
        header('Location: login.php');
        exit;
    }

    $products = [];
    $product_file = '../private/products.txt';
    if (file_exists($product_file)) {
        $lines = file($product_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            if (empty(trim($line))) continue;

            list($product_id, $product_name, $product_price) = explode('|', $line);

            $products[$product_id] = [
                    'name' => $product_name,
                    'price' => (int)$product_price
            ];
        }
    }

    include 'components/product_card.php';
?>

<div class="max-w-6xl mx-auto my-10 px-6">
    <header class="mb-10 flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-900">Kínálatunk</h1>
            <p class="text-slate-500 mt-2">Válogass prémium termékeink közül!</p>
        </div>
        <a href="cart.php" class="bg-slate-900 text-white px-6 py-3 rounded-xl font-semibold hover:bg-slate-800 transition">
            Irány a pénztár
        </a>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        <?php foreach ($products as $id => $product): ?>
            <?= renderProductCard($id, $product) ?>
        <?php endforeach; ?>
    </div>
</div>

<?php
    $content = ob_get_clean();

    $title = "Termékek | PHPStore";

    include 'layout.php';
?>