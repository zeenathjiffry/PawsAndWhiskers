<?php
    if(!isset($_SESSION['admin_logged_in']) || empty($_SESSION['admin_logged_in'])) {
        header('Location: ../admin/adminLogin.php');
    }
?>