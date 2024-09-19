<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    include ('../config/db_connect.php');
    $errMsgPhp = '';

    if (isset($_POST['submit'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $sql1 = "SELECT user_name FROM users WHERE user_name='$username'";
        $result = mysqli_query($conn, $sql1);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);

            if ($row['user_name'] === $username) {
                $errMsgPhp = 'Username already taken, select another one';
            } else {
                $errMsgPhp = 'Unknown error occurred';
            }

        } else if (mysqli_num_rows($result) === 0) {
            $sql2 = "INSERT INTO users (user_name, password) VALUES ('$username', '$password')";
            $queryResult = mysqli_query($conn, $sql2);

            if (!($queryResult === TRUE)) {
                $errMsgPhp = "Database connection issue, please try again later";
            } {
                $_SESSION['loggedIn'] = TRUE;
                $_SESSION['username'] = $username;
                $_SESSION['interested_pets'] = array();

                header("Location: ../screens/home.php");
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
    <title>Create Account</title>
    <link rel="stylesheet" href="../styles/authPageStyles.css"> 
    <link rel="stylesheet" href="../styles/errMsgStyles.css"> 
</head>
<body>
   <div class="container">
        <img src="../images/createAnAccountPageImage.jpg" alt="Crate account page image" />
        <div class="formContent">
            <h1 class="logo">Paws and Whiskers</h1>
            <h2>Create an Account</h2>
            <p id="errMsg"><?php echo $errMsgPhp; ?></p>
            <form action="./createAccount.php" onsubmit="return authFormValidation();" method="POST">
                <input type="text" class="inputField" name="username" placeholder="Enter username" id="username"><br>
                <input type="password" class="inputField" name="password" placeholder="Password" id="password"><br>
                <input type="submit" class="submit" name="submit" value="Create account">
            </form>
            <p>Already have an account? <a href="./login.php" class="signUpLink">Login</a></p>
        </div>
   </div> 
   <script src="../utils/authFormValidation.js"></script>
</body>
</html>