<?php
    include('../utils/adminRedirect.php');
    include ('../config/db_connect.php');

    $errMsgPhp = '';

    if (isset($_POST['submit'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $sql1 = "SELECT user_name FROM admin WHERE user_name='$username'";
        $result = mysqli_query($conn, $sql1);

        if (mysqli_num_rows($result) === 0) {
            $sql2 = "INSERT INTO admin (user_name, password) VALUES ('$username', '$password')";
            $queryResult = mysqli_query($conn, $sql2);

            if ($queryResult === TRUE) {
                $_SESSION['created_admin'] = $username;
                header("Location: createAdmin.php?success=1");
                exit();
            } else {
                $errMsgPhp = "Database connection issue, please try again later";
            }
        } else {
            $row = mysqli_fetch_assoc($result);

            if ($row['user_name'] === $username) {
                $errMsgPhp = 'Username already taken, select another one';
            } else {
                $errMsgPhp = 'Unknown error occurred';
            }
        }
    }

    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin</title>
    <link rel="stylesheet" href="../styles/createAdminStyles.css"> 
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
        <div class="container">
            <div class="formContent">
                <h1 class="logo">Paws and Whiskers</h1>
                <h2>Create an Admin</h2>
                <p id="errMsg"><?php echo $errMsgPhp; ?></p>
                <form action="./createAdmin.php" onsubmit="return authFormValidation();" method="POST">
                    <input type="text" class="inputField" name="username" placeholder="Enter admin username" id="username"><br>
                    <input type="password" class="inputField" name="password" placeholder="Password" id="password"><br>
                    <input type="submit" class="submit" name="submit" value="Create account">
                </form>
            </div>
            <img src="../images/adminCreationPageImg.jpg" alt="Crate account page image" />
        </div> 
    </div>
   <script src="../utils/authFormValidation.js"></script>
    <?php if (isset($_GET['success'])): ?>
        <script>alert('New admin <?php echo htmlspecialchars($_SESSION['created_admin']); ?> created successfully');</script>
        <?php unset($_SESSION['created_admin']); ?>
    <?php endif; ?>

</body>
</html>