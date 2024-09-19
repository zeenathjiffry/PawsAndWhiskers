<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    include("../config/db_connect.php");
    $errMsgPhp = '';

    if(isset($_POST['submit'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $sql = "SELECT user_name, password FROM users WHERE user_name='$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);

            if ($row['user_name'] === $username && $row['password'] === $password) {
                $_SESSION['loggedIn'] = TRUE;
                $_SESSION['username'] = $row['user_name'];
                $_SESSION['interested_pets'] = array();

                header("Location: ../screens/home.php");
            } else {
                // valid username, invalid password
                $errMsgPhp = "Invalid login, please try again";
            }
        } else {
                // invalid username
                $errMsgPhp = "Invalid login, please try again";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../styles/authPageStyles.css"> 
    <link rel="stylesheet" href="../styles/errMsgStyles.css"> 
</head>
<body>
   <div class="container">
        <img src="../images/loginPageImage.jpg" alt="Login page image" />
        <div class="formContent">
            <h1 class="logo">Paws and Whiskers</h1>
            <h2>Welcome Back</h2>
            <p id="errMsg"><?php echo $errMsgPhp; ?></p>
            <form action="./login.php" onsubmit="return authFormValidation()" method="POST">
                <input type="text" class="inputField" name="username" placeholder="Enter username" id="username"><br>
                <input type="password" class="inputField" name="password" placeholder="Password" id="password"><br>
                <input type="submit" class="submit" name="submit" value="Login">
            </form>
            <p>Don't have an account? <a href="./createAccount.php" class="signUpLink">Create an account</a></p>
        </div>
   </div> 
   <script src="../utils/authFormValidation.js"></script>
</body>
</html>