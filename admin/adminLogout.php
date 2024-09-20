<?php
    include('../utils/adminRedirect.php');
    include ('../config/db_connect.php');

    $errMsgPhp = '';
    $username = $_SESSION['admin_user_name'];
    $userData = [
        'username' => '',
        'date' => '',
    ];

    $sql1 = "SELECT user_name, date_joined from admin WHERE user_name='$username'";
    $result = mysqli_query($conn, $sql1);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $userData['username'] = $row['user_name'];
        $userData['date'] = date('Y-m-d', strtotime($row['date_joined']));
    }

    if (isset($_POST['submit'])) {
        $password = $_POST['password'];

        $sql2 = "SELECT password from USERS WHERE user_name='$username'";
        $result2 = mysqli_query($conn, $sql2);

        if (mysqli_num_rows($result2) === 1) {
            $row2 = mysqli_fetch_assoc($result2);
            if ($row2['password'] === $password) {
                $_SESSION = array();
                session_destroy();

                header('Location: ./index.php');
            } else {
                $errMsgPhp = 'Invalid password, try again';
            }
        } else {
            $errMsgPhp = 'Invalid password, try again';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="../styles/logoutStyles.css"> 
    <link rel="stylesheet" href="../styles/navigationBarStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/errMsgStyles.css"> 
</head>
<body>
    <div class="mainContainer">
        <div class="navigationBarContainer">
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
        <div class="subContainer">
            <img src="../images/adminLogoutImage.jpg" alt="Login page image" />
            <div class="content">
                <h1>Admin user information</h1>
                <div class="userDataContainer">
                    <p class="userData"><span class="userDataField">Username: </span><?php echo $userData['username']; ?></p>
                    <p class="userData"><span class="userDataField">Date joined: </span><?php echo $userData['date']; ?></p>
                </div>
                <h1>Logout</h1>
                <p id="errMsg"><?php echo $errMsgPhp; ?></p>
                <form action="./adminLogout.php" onsubmit="return authFormValidation()" method="POST">
                    <div class="inputContainer">
                        <label for="password">Password</label>
                        <input type="password" name="password" placeholder="Enter password" id="password">
                    </div>
                    <div class="btnContainer">
                        <input type="submit" class="submit" name="submit" value="Logout">
                    </div>
                </form>
            </div>
        </div>
    </div>
   <script src="../utils/authFormValidation.js"></script>
</body>
</html>