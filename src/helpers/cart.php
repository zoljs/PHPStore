<?php
    function ensureCartExists() : void {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    function getCartItemCount() : int {
        ensureCartExists();
        return array_sum($_SESSION['cart']);
    }