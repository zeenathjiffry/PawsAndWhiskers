<?php 
    session_start();

    if(isset($_SESSION["admin_loggedIn"]) && $_SESSION["admin_loggedIn"] == TRUE) {
        include('./adminDashboardOverview.php');
    } else {
        include('./adminLogin.php');
    }
?>