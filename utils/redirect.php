<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['loggedIn']) || empty($_SESSION['loggedIn'])) {
        header("Location: ../auth/login.php");
    }
?>