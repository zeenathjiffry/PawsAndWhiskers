<?php
    include('../utils/adminRedirect.php');
    include('../config/db_connect.php');

    $users = [];
    $sql = '';

    if (isset($_POST['submit'])) {
        $username = trim($_POST['search']);
        $sql = "SELECT user_id, user_name, date_joined FROM users WHERE user_name='$username'";
    } else {
        $sql = "SELECT user_id, user_name, date_joined FROM users";
    }

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while($row = $result->fetch_assoc()) {
            array_push($users, $row);
        }
    }

    if (isset($_POST['delete'])) {
        $id = $_POST['user_id'];

        $sql2 = "DELETE FROM users WHERE user_id='$id'";

        $deleteResult = mysqli_query($conn, $sql2);
        
        if ($deleteResult === TRUE) {
            foreach($users as $key => $user) {
                if ((int)$user['user_id'] === (int)$id) {
                    unset($users[$key]);
                }
            }
        } else {
            echo "<script>alert('Cannot delete the user. Try again later');</script>";
        }
    }

    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User management</title>
    <link rel="stylesheet" href="../styles/navigationBarStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/userManagementStyles.css" type="text/css">
</head>
<body>
    <div class="mainContainer" id="mainContainer">
        <div class="navigationBarContainer" id="navigationBarContainer">
           <h3>Paws and Whiskers</h3> 
           <ul class="navigationBar">
                <li><a href="./adminDashboardOverview.php">Overview</a></li>
                <li><a href="./addNewPet.php">Add new pet</a></li>
                <li><a href="./petManagement.php">Pet management</a></li>
                <li><a href="./userManagement.php">User management</a></li>
                <li><a href="./adminManagement.php">Admin management</a></li>
                <li><a href="./adminLogout.php">Logout</a></li>
           </ul>
        </div>
        <div class="content">
            <h1>User management</h1>
            <form action="./userManagement.php" method="POSt" class="searchBarContainer" onsubmit="return searchValidation()">
                <input type="text" name="search" placeholder="Search user" id="searchBox">
                <input type="submit" name="submit" value="Search" class="btn">
            </form>

            <?php if (empty($users)): ?>
                <div class="noUsersCard">
                    <h3>OOPS!!!</h3>
                    <p>Looks like we couldn't find any users that match your search ☹️</p>
                </div>
            <?php endif; ?>

            <?php foreach($users as $user): ?>
                <div class="userCard">
                    <div class="leftLogo">
                        <img src="../icons/paw.svg" alt="Paw icon">
                    </div>
                    <div class="info">
                        <p><b>Username: </b><?php echo $user['user_name']; ?></p>
                        <p><b>Date joined: </b><?php echo date('Y-m-d', strtotime($user['date_joined'])); ?></p>
                        <form action="./userManagement.php" method="POST">
                            <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                            <input type="submit" value="Delete this user" name="delete" class="deleteBtn">
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="../utils/dynamicHeightWidth.js"></script>
    <script src="../utils/searchValidation.js"></script>
</body>
</html>