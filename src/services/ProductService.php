<?php

    namespace services;

    use model\Product;
    use repositories\ProductRepository;

    class ProductService
    {
        private ProductRepository $repository;

        public function __construct(ProductRepository $repository) {
            $this->repository = $repository;
        }

        public function getAllProducts(): array
        {
            return $this->repository->findAll();
        }

        public function getProductById(string $id): ?Product
        {
            return $this->repository->findById($id);
        }

        public function filterProducts(int $maxPrice = 100000): array
        {
            $products = $this->repository->findAll();

            return array_filter($products, function (Product $product) use ($maxPrice) {
                return $product->getPrice() <= $maxPrice;
            });
        }

        public function sortProducts(array $products, string $sortBy = 'recommended'): array
        {
            $sorted = $products;

            if ($sortBy === 'price_asc') {
                usort($sorted, fn(Product $a, Product $b) => $a->getPrice() <=> $b->getPrice());
            }

            return $sorted;
        }

        public function getProducts(
            int $maxPrice = 100000,
            string $sortBy = 'recommended'
        ): array {
            $filtered = $this->filterProducts($maxPrice);
            return $this->sortProducts($filtered, $sortBy);
        }
    }