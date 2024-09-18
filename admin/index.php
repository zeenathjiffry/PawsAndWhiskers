<?php 
    session_start();

    if(isset($_SESSION["admin_logged_in"]) && $_SESSION["admin_logged_in"] == TRUE) {
        header('Location: ./adminDashboardOverview.php');
    } else {
        header('Location: ./adminLogin.php');
    }
?>