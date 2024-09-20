<?php
    include('../utils/redirect.php');
    include('../config/db_connect.php');

    $errMsgPhp = '';
    $pet_id = '';
    $row = [];

    if (isset($_GET['pet_id'])) {
        $pet_id = (int)$_GET['pet_id'];

        $sql = "SELECT * FROM pets WHERE pet_id='$pet_id'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1)  {
            $row = mysqli_fetch_assoc($result);
        } else {
            $errMsgPhp = "Unknown error occurred";
        }
    } else {
        $errMsgPhp = "Error accessing data. Please try again later";
    }

    if (isset($_POST['interested'])) {
      $id = $_POST['pet_id'];
      if (!in_array($id, $_SESSION['interested_pets'])) {
        array_push($_SESSION['interested_pets'], $id);
      }
      header("Location: ./adopt.php?mark-interested=yes");
      exit();
    }

    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Profile</title>
    <link rel="stylesheet" href="../styles/viewPetProfileStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/navigationBarStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/errMsgStyles.css"> 
</head>
<body>
    <div class="container1">
        <div class="navigationBarContainer">
            <h3>Paws and Whiskers</h3>
            <ul class="navigationBar">
                <li><a href="./home.php">Home</a></li>
                <li><a href="./adopt.php">Adopt</a></li>
                <li><a href="./submit.php">Submit</a></li>
                <li><a href="./help.php">Help</a></li>
                <li><a href="./logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="container2">
            <img src="<?php echo $row['image_path']; ?>" alt="Pet image">
            <div class="content">
                <h1><?php echo $row['name']; ?>'s Profile</h1>
                <p id="errMsg" style="margin: 1vh 0 1vh 0;"><?php echo $errMsgPhp; ?></p>
                <div class="info-container">
                    <div class="horizontalContainer">
                        <div class="info">
                            <span class="fieldName">Name:  </span>
                            <span class="fieldValue"><?php echo $row['name']; ?></span>
                        </div>
                        <div class="info">
                            <span class="fieldName">Type:  </span>
                            <span class="fieldValue"><?php echo $row['type']; ?></span>
                        </div>
                    </div>
                    <div class="horizontalContainer">
                        <div class="info">
                            <span class="fieldName">Estimated age:  </span>
                            <span class="fieldValue"><?php echo $row['estAge']; ?></span>
                        </div>
                        <div class="info">
                            <span class="fieldName">Gender:  </span>
                            <span class="fieldValue"><?php echo $row['gender']; ?></span>
                        </div>
                    </div>
                    <div class="descriptionContainer">
                        <span class="fieldName">Description</span>
                        <p class="fieldValue"><?php echo $row['description']; ?></p>
                    </div>
                    <div class="horizontalContainer">
                        <div class="info">
                            <span class="fieldName">Rescued date:  </span>
                            <span class="fieldValue"><?php echo date('Y-m-d', strtotime($row['rescued_date'])); ?></span>
                        </div>
                    </div>
                    <form action="./viewPetProfile.php" method="POST" class="btn-container">
                        <input type="hidden" name="pet_id" value="<?php echo $row['pet_id']; ?>">
                        <input type="submit" value="Interested" id="interested" name="interested" class="btn">
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>