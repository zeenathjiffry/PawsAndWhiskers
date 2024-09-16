<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard Overview</title>
    <link rel="stylesheet" href="../styles/adminDashboardOverviewStyles.css" type="text/css">
</head>
<body>
    <div class="container">
        <div class="headerBar">
            <h3 class="logo">Paws and Whiskers</h3>
            <h1>Dashboard Overview</h1>
        </div>
        <div class="cardContainer">
            <a href="./addNewPet.php" class="card">
                <img src="../icons/add_circle.svg" alt="Add circle icon" class="cardIcon">
                <h3 class="cardTitle">Add New Pet</h3>
            </a>
            <a href="./userManagement.php" class="card">
                <img src="../icons/group.svg" alt="Add circle icon" class="cardIcon">
                <h3 class="cardTitle">User Management</h3>
            </a>
            <a href="./reviewManagement.php" class="card">
                <img src="../icons/document.svg" alt="Add circle icon" class="cardIcon">
                <h3 class="cardTitle">Review Management</h3>
            </a>
            <a href="./adminManagement.php" class="card">
                <img src="../icons/person_add.svg" alt="Add circle icon" class="cardIcon">
                <h3 class="cardTitle">Admin Management</h3>
            </a>
            <a href="./adminLogout.php" class="card">
                <img src="../icons/logout.svg" alt="Add circle icon" class="cardIcon">
                <h3 class="cardTitle">Logout</h3>
            </a>
        </div>
    </div>
</body>
</html>