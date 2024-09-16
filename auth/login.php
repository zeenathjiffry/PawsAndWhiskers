<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../styles/authPageStyles.css"> 
</head>
<body>
   <div class="container">
        <img src="../images/loginPageImage.jpg" alt="Login page image" />
        <div class="formContent">
            <h1 class="logo">Paws and Whiskers</h1>
            <h2>Welcome Back</h2>
            <form action="#" method="POST">
                <input type="text" class="inputField" name="username" placeholder="Enter username"><br>
                <input type="password" class="inputField" name="password" placeholder="Password"><br>
                <input type="submit" class="submit" name="submit" value="Login">
            </form>
            <p>Don't have an account? <a href="./createAccount.php" class="signUpLink">Create an account</a></p>
        </div>
   </div> 
</body>
</html>