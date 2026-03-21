<?php
    use model\Product;

    require_once __DIR__ . '/../models/Product.php';
    function loadProducts(string $filePath) : array {
        $products = [];

        if (!file_exists($filePath)) {
            return $products;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $parts = explode('|', $line);
            if (count($parts) !== 3) {
                continue;
            }

            [$product_id, $product_name, $product_price] = $parts;

            $products[$product_id] = new Product(
                $product_id,
                $product_name,
                (int) $product_price
            );
        }

        return $products;
    }