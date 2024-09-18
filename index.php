<?php 
    session_start();

    if(isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] === TRUE) {
        include('./screens/home.php');
    } else {
        include('./screens/notLoggedInDashboard.php');
    }
?>