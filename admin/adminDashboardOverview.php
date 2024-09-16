<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard Overview</title>
</head>
<body>
    <div class="container">
        <div class="headerBar">
            <p class="logo">Paws and Whiskers</p>
            <div class="userNameContainer">
                <a class="userName" href="./adminProfilePage.php"><?php echo $_SESSION['admin_user_name']; ?></a>
            </div>
        </div>
    </div>
</body>
</html>