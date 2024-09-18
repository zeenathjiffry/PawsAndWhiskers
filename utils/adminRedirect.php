<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if(!isset($_SESSION['admin_logged_in']) || empty($_SESSION['admin_logged_in'])) {
        header('Location: ../admin/adminLogin.php');
    }
?>