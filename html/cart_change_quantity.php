<?php
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id']) && isset($_POST['quantity'])) {
        $id = $_POST['product_id'];
        $qty = (int)$_POST['quantity'];

        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = min($qty, 100);
        }
    }

    header('Location: cart.php');
    exit;