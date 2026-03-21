<?php

    namespace model;
    class Coupon
    {
        private string $code;
        private int $discount;
        private int $limit;

        /**
         * @param string $code
         * @param int $discount
         * @param int $limit
         */
        public function __construct(string $code, int $discount, int $limit)
        {
            $this->code = $code;
            $this->discount = $discount;
            $this->limit = $limit;
        }

        public function isAvailable(): bool
        {
            return $this->limit > 0;
        }

        public function decreaseLimit(): void
        {
            if ($this->limit > 0) {
                $this->limit--;
            }
        }

        public function toFileLine(): string
        {
            return $this->code . '|' . $this->discount . '|' . $this->limit;
        }

        public function getCode(): string
        {
            return $this->code;
        }

        public function getDiscount(): int
        {
            return $this->discount;
        }

        public function getLimit(): int
        {
            return $this->limit;
        }
    }