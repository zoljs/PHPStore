<?php

    namespace repositories;

    use model\Product;

    class ProductRepository
    {
        private string $filePath;

        public function __construct(string $filePath)
        {
            $this->filePath = $filePath;
        }

        public function findAll(): array
        {
            $products = [];

            if (!file_exists($this->filePath)) {
                return $products;
            }

            $lines = file($this->filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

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
                    (int)$product_price
                );
            }

            return $products;
        }

        public function findById(string $id): ?Product
        {
            $products = $this->findAll();
            return $products[$id] ?? null;
        }
    }