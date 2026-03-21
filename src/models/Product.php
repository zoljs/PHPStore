<?php

    namespace model;
    class Product
    {
        private string $id;
        private string $name;
        private int $price;

        public function __construct(string $id, string $name, int $price)
        {
            $this->id = $id;
            $this->name = $name;
            $this->price = $price;
        }

        public function getFormattedPrice(): string
        {
            return number_format($this->price, 0, '', ' ') . ' Ft';
        }

        public function getId(): string
        {
            return $this->id;
        }

        public function getName(): string
        {
            return $this->name;
        }

        public function getPrice(): int
        {
            return $this->price;
        }
    }