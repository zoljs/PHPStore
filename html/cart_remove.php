<?php
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
        $id = $_POST['product_id'];

        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }

        // Unseteljük a kosarat, hogyha üres, mert különben leadunk egy üres kosarú rendelést, mert minden más check az issetre néz rá
        if (empty($_SESSION['cart'])) {
            unset($_SESSION['cart']);
        }
    }

    header('Location: cart.php');
    exit;