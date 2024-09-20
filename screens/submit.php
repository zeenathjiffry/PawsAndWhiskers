<?php
    include('../utils/redirect.php');
    include('../config/db_connect.php');

    $pet_id_arr = [];
    $pets = [];
    $errMsg = '';

    if (isset($_SESSION['interested_pets']) && !empty($_SESSION['interested_pets'])) {
        $pet_id_arr = $_SESSION['interested_pets'];
        $pet_id_list = implode(',', array_map('intval', $pet_id_arr));
        $sql = "SELECT pet_id, name, estAge, rescued_date, gender, type, image_path FROM pets WHERE pet_id IN ($pet_id_list)";

        $result = mysqli_query($conn, $sql);

        if (!empty($result)) {
            while($row = $result->fetch_assoc()) {
                array_push($pets, $row);
            }
        } else {
            $errMsg = 'Error: ' . mysqli_error($conn);
        }
    }

    if (isset($_POST['notInterested'])) {
        $pet_id = $_POST['pet_id'];
        $key = array_search($pet_id, $pet_id_arr);
        unset($pet_id_arr[$key]);
        unset($_SESSION['interested_pets'][$key]);
    }

    if (isset($_POST['emailSubmit'])) {
        $email = trim($_POST['email']);
        $names = [];
        $username = $_SESSION['username'];

        $sql2 = "SELECT name FROM pets WHERE pet_id IN ($pet_id_list)";

        $result2 = mysqli_query($conn, $sql2);

        if ($result2) {
            while($row2 = $result2->fetch_assoc()) {
                array_push($names, $row2['name']);
            }

            $to = "pawsAndWhiskers@fakeMail.com";
            $subject = "Appointment for pet adoption";
            $body = "The user {$username} is interested in adopting following pets: \n";

            foreach($names as $name) {
                $body .= $name;
            }
            $body .= "\n";
            $body .= "User email: {$email}\n";

            $headers = "From: Paws and Whiskers";

            if (mail($to, $subject, $body, $headers)) {
                $_SESSION['interested_pets'] = array();
                $pets = array();
                $pet_id_arr = array();
                header("Location: ./home.php?email-sent=yes");
                exit();
            } else {
               echo "<script>alert('Failed to send email. Please try again later');</script>";
            }
        } else {
            $errMsg = 'Error: ' . mysqli_error($conn);
        }
    }

    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit</title>
    <link rel="stylesheet" href="../styles/navigationBarStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/submitStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/errMsgStyles.css"> 
    <link rel="stylesheet" href="../styles/noResultsFoundStyles.css"> 
</head>
<body>
    <div class="mainContainer" id="mainContainer">
        <div class="navigationBarContainer" id="navigationBarContainer">
            <h3>Paws and Whiskers</h3>
            <ul class="navigationBar">
                <li><a href="./home.php">Home</a></li>
                <li><a href="./adopt.php">Adopt</a></li>
                <li><a href="./submit.php">Submit</a></li>
                <li><a href="./help.php">Help</a></li>
                <li><a href="./logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="content">
            <h1>Submit request</h1>

            <form action="./submit.php" method="POST" class="emailBarContainer" onsubmit="return emailValidation()">
                <input type="email" name="email" placeholder="Enter your email" id="emailBox">
                <input type="submit" name="emailSubmit" value="Submit request" class="btn">
            </form>

            <p id="errMsg" style="margin: 1vh 0 1vh 0;"><?php echo $errMsg; ?></p>

            <?php if (empty($pets)): ?>
                <div class="noUsersCard">
                    <h3>OOPS!!!</h3>
                    <p>Looks like we couldn't find any users that match your search ☹️</p>
                </div>
            <?php endif; ?>

            <?php foreach($pets as $pet): ?>
                <div class="card">
                    <img src="<?php echo $pet['image_path']; ?>" alt="Pet image" id="petImage">
                    <div class="info">
                        <p><b>Pet name: </b><?php echo $pet['name']; ?></p>
                        <p><b>Type: </b><?php echo $pet['type']; ?></p>
                        <p><b>Gender: </b><?php echo $pet['gender']; ?></p>
                        <p><b>Estimated age: </b><?php echo $pet['estAge']; ?></p>
                        <p><b>rescued date: </b><?php echo date('Y-m-d', strtotime($pet['rescued_date'])); ?></p>
                        <form action="./submit.php" method="POST">
                            <input type="hidden" name="pet_id" value="<?php echo $pet['pet_id']; ?>">
                            <input type="submit" value="Not interested" name="notInterested" class="notInterested">
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="../utils/dynamicHeightWidth.js"></script>
    <script src="../utils/emailValidation.js"></script>
</body>
</html>