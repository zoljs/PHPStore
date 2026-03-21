<?php
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
        $id = $_POST['product_id'];

        // Ha már benne van, növeljük a darabszámot, amúgy meg beállítjuk egyre
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
    }

    header('Location: index.php');
    exit;