<?php 
    session_start();

    if(isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] == TRUE) {
        include('./screens/loggedInDashboard.php');
    } else {
        include('./screens/notLoggedInDashboard.php');
    }
?>