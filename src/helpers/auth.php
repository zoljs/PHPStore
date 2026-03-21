<?php
    function requireLogin() : void {
        if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
            header('Location: login.php');
            exit;
        }
    }

    function isLoggedIn() : bool {
        return (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true);
    }