<?php 
    session_start();

    if(isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] === TRUE) {
        header("Location: ./screens/home.php");
    } else {
        header('Location: ./screens/notLoggedInDashboard.php');
    }
?>