<?php
    include('../utils/adminRedirect.php');
    include('../config/db_connect.php');

    $users = [];
    $sql = '';

    if (isset($_POST['submit'])) {
        $username = trim($_POST['search']);
        $sql = "SELECT admin_id, user_name, date_joined FROM admin WHERE user_name='$username'";
    } else {
        $sql = "SELECT admin_id, user_name, date_joined FROM admin";
    }

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while($row = $result->fetch_assoc()) {
            array_push($users, $row);
        }
    }

    if (isset($_POST['delete'])) {
        $id = $_POST['user_id'];

        $sql2 = "DELETE FROM admin WHERE admin_id='$id'";

        $deleteResult = mysqli_query($conn, $sql2);
        
        if ($deleteResult === TRUE) {
            foreach($users as $key => $user) {
                if ((int)$user['admin_id'] === (int)$id) {
                    unset($users[$key]);
                }
            }
        } else {
            echo "<script>alert('Cannot delete the admin. Try again later');</script>";
        }
    }

    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin management</title>
    <link rel="stylesheet" href="../styles/navigationBarStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/userManagementStyles.css" type="text/css">
    <style type="text/css">
        .btn {
            padding: 1.2vh 2vw;
        }

        .searchBarContainer #searchBox {
            width: 14vw;
        }

        #createAdminBtn {
            text-decoration: none;
            background-color: rgb(30, 20, 10);
        }

    </style>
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
            <h1>Admin management</h1>
            <form action="./adminManagement.php" method="POSt" class="searchBarContainer" onsubmit="return searchValidation()">
                <input type="text" name="search" placeholder="Search user" id="searchBox">
                <input type="submit" name="submit" value="Search" class="btn">
                <a href="./createAdmin.php" class="btn" id="createAdminBtn">Create admin</a>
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
                        <p><b>Admin name: </b><?php echo $user['user_name']; ?></p>
                        <p><b>Date joined: </b><?php echo date('Y-m-d', strtotime($user['date_joined'])); ?></p>
                        <form action="./adminManagement.php" method="POST">
                            <input type="hidden" name="user_id" value="<?php echo $user['admin_id']; ?>">
                            <input type="submit" value="Remove this admin" name="delete" class="deleteBtn">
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