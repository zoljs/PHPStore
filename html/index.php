<?php

    use repositories\ProductRepository;
    use services\ProductService;

    session_start();
    require_once __DIR__ . '/../src/helpers/auth.php';
    require_once __DIR__ . '/../src/helpers/products.php';
    require_once __DIR__ . '/../views/components/product_card.php';

    require_once __DIR__ . '/../src/repositories/ProductRepository.php';
    require_once __DIR__ . '/../src/services/ProductService.php';

    requireLogin();

    $repository = new ProductRepository('../private/products.txt');
    $service = new ProductService($repository);

    $selectedColor = $_GET['color'] ?? null;
    $maxPrice = (int)($_GET['price'] ?? 100000);
    $sort = $_GET['sort'] ?? 'recommended';

    $filteredProducts = $service->getProducts($maxPrice, $sort);

    $sort = $_GET['sort'] ?? 'recommended';
    if ($sort === 'price_asc') {
        usort($filteredProducts, fn($a, $b) => $a->getPrice() <=> $b->getPrice());
    }

    ob_start();
?>

    <div class="max-w-9xl mx-auto my-10 px-6 flex gap-10">
        <aside class="w-72 flex-shrink-0 space-y-8">
            <div>
                <h2 class="text-lg font-bold mb-4 uppercase tracking-wider text-slate-500 text-sm">Szűrők</h2>

                <div class="mb-6">
                    <label class="font-semibold block mb-2">Ár (Ft)</label>
                    <input type="range" min="0" max="10000" step="500"
                           value="<?= $maxPrice ?>"
                           class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-slate-900"
                           onchange="window.location.href='?price=' + this.value">
                    <div class="flex justify-between text-xs mt-2 text-slate-500">
                        <span>0 Ft</span>
                        <span><?= number_format($maxPrice, 0, '', ' ') ?> Ft</span>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="font-semibold block">Szín</label>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach(['white', 'black', 'beige', 'blue'] as $color): ?>
                            <a href="?color=<?= $color ?>"
                               class="w-6 h-6 rounded-full border border-slate-300 <?= $selectedColor === $color ? 'ring-2 ring-slate-900' : '' ?>"
                               style="background-color: <?= $color ?>;"></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1">
            <header class="mb-10 flex justify-between items-center">
                <h1 class="text-4xl font-light tracking-tight text-slate-900 uppercase items-center flex">ÚJDONSÁGOK <span class="text-slate-400 text-sm ml-2">(<?= count($filteredProducts) ?> termék)</span></h1>

                <div class="relative">
                    <select class="border border-slate-300 bg-white px-3 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100 cursor-pointer w-52" onchange="window.location.href='?sort=' + this.value">
                        <option value="recommended">Ajánlott</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Ár: növekvő</option>
                    </select>
                    <p class="absolute -top-4 left-3 bg-white p-1">Rendezés</p>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-12">
                <?php foreach ($filteredProducts as $product): ?>
                    <?= renderProductCard($product) ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

<?php
    $content = ob_get_clean();
    $title = "Kiegészítők | PHPStore";
    require_once 'layout.php';
?>