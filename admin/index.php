<?php 
    session_start();

    if(isset($_SESSION["admin_logged_in"]) && $_SESSION["admin_logged_in"] == TRUE) {
        include('./adminDashboardOverview.php');
    } else {
        include('./adminLogin.php');
    }
?>