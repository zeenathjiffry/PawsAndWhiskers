<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include('../config/db_connect.php');

    $name = '';
    $password = '';

    $nameErr = '';
    $passwordErr = '';
    $invalidLoginErr = '';

    if (isset($_POST['submit'])) {
        if (!empty($_POST['username']) && !empty($_POST['password'])) {
            $name = trim($_POST['username']);
            $password = $_POST['password'];

            $sql = "SELECT * FROM admin WHERE user_name='$name' AND password='$password'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) === 1) {
                $row = mysqli_fetch_assoc($result);
                if ($row['user_name'] === $name && $row['password'] === $password) {
                    $_SESSION['admin_user_name'] = $row['user_name'];
                    $_SESSION['admin_id'] = $row['admin_id'];
                    $_SESSION["admin_logged_in"] = TRUE;

                    header('Location: ./adminDashboardOverview.php');
                }

            } else if (mysqli_num_rows($result) === 0) {
                $invalidLoginErr = "Invalid username or password";
            }
        } else {
            if (empty($_POST['username'])) {
                $nameErr = 'Name required';
            } 

            if (empty($_POST['password'])) {
                $passwordErr = 'Password required';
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
    <title>Admin Login</title>
    <link rel="stylesheet" href="../styles/authPageStyles.css"> 
</head>
<body>
   <div class="container">
        <div class="formContent">
            <h1 class="logo">Paws and Whiskers</h1>
            <h2>Admin Login</h2>
            <form action="./adminLogin.php" method="POST">
                <div class="inputContainer">
                    <input type="text" class="inputField" name="username" placeholder="Enter username"><br>
                    <p class="errorMsg"><?php echo "$nameErr"; ?></p>
                </div>
                <div class="inputContainer">
                    <input type="password" class="inputField" name="password" placeholder="Password"><br>
                    <p class="errorMsg"><?php echo "$passwordErr"; ?></p>
                </div>
                <p class="errorMsg"><?php echo "$invalidLoginErr"; ?></p>
                <input type="submit" class="submit" name="submit" value="Login">
            </form>
        </div>
        <img src="../images/adminLoginImage.jpg" alt="Crate account page image" />
   </div> 
</body>
</html>