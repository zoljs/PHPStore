<?php

    use model\Coupon;

    require_once __DIR__ . '/../models/Coupon.php';
    function loadCoupons(string $filePath) : array {
        $coupons = [];

        if (!file_exists($filePath)) return $coupons;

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

            [$coupon_code, $coupon_discount, $coupon_limit] = $parts;

            $coupons[$coupon_code] = new Coupon($coupon_code, (int) $coupon_discount, (int) $coupon_limit);
        }

        return $coupons;
    }

    function saveCoupons(string $filePath, array $coupons): void {
        $content = "";

        foreach ($coupons as $coupon) {
            $content .= $coupon->toFileLine() . "\n";
        }

        file_put_contents($filePath, $content, LOCK_EX);
    }