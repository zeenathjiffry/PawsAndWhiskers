<?php
    include('../utils/redirect.php');

    if (isset($_GET['email-sent']) && $_GET['email-sent'] === 'yes') {
        echo "<script>alert('Email sent successfully. We will contact you short after');</script>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paws and Whiskers</title>
    <link rel="stylesheet" href="../styles/navigationBarStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/homesStyles.css" type="text/css">
    <style type="text/css">
        .navigationBarContainer {
            background-color: rgba(255, 255, 255, 0);
            box-shadow: none;
            margin-top: 1vh;
        }

        .navigationBarContainer ul a {
            color: rgb(30, 20, 10);
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="navigationBarContainer">
        <h3>Paws and Whiskers</h3>
        <ul class="navigationBar">
            <li><a href="./home.php">Home</a></li>
            <li><a href="./adopt.php">Adopt</a></li>
            <li><a href="./submit.php">Submit</a></li>
            <li><a href="./help.php">Help</a></li>
            <li><a href="./logout.php">Logout</a></li>
        </ul>
    </div>
    <img src="../images/homePageImage.jpg" alt="Home page image">
</body>
</html>