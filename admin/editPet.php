<?php
    include('../utils/adminRedirect.php');
    include('../config/db_connect.php');

    $errMsgPhp = '';
    // $pet_id = '';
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
    }

    if (isset($_POST['submit'])) {
        $pet_id = (int)$_POST['pet_id'];
        $name = trim($_POST['name']);
        $type = trim($_POST['type']);
        $estAge = trim($_POST['estAge']);
        $gender = $_POST['gender'];
        $description = trim($_POST['description']);
        $rescuedDate = trim($_POST['rescuedDate']);
        $adopted = $_POST['adopted'];
        $underTreatment = $_POST['underTreatment'];
        $deceased = $_POST['deceased'];

        $sql2 = "UPDATE pets SET 
                name='$name', 
                type='$type', 
                estAge='$estAge', 
                gender='$gender', 
                description='$description', 
                rescued_date='$rescuedDate', 
                adopted='$adopted', 
                under_treatment='$underTreatment', 
                deceased='$deceased' 
                WHERE pet_id='$pet_id'";
    
        $result2 = mysqli_query($conn, $sql2);

        if ($result2) {
            header("Location: ./petManagement.php?updateSuccess=yes");
        } else {
            $errMsgPhp = "Error updating database. Please try again later";
        }
    }

    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet Information</title>
    <link rel="stylesheet" href="../styles/addNewPetStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/navigationBarStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/errMsgStyles.css"> 
</head>
<body>
    <div class="container1">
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
        <div class="container2">
            <img src="../uploads/<?php echo $pet_id; ?>__display_image.jpg" alt="Pet registration image">
            <div class="formContent">
                <h1>Edit pet information</h1>
                <p id="errMsg" style="margin: 1vh 0 1vh 0;"><?php echo $errMsgPhp; ?></p>
                <form action="./editPet.php" method="POST" onsubmit="return validateForm()" enctype="multipart/form-data">
                    <div class="horizontalContainer">
                        <div class="inputContainer">
                            <label for="name" class="formLabel">Name</label>
                            <input type="text" id="name" name="name" class="textInput" value="<?php echo $row['name']; ?>">
                        </div>
                        <div class="inputContainer">
                            <label for="type" class="formLabel">Type</label>
                            <select name="type" id="type">
                                <option value="Dog" <?php echo ($row['type'] == 'Dog') ? 'selected' : ''; ?>>🐶 Dog</option>
                                <option value="Cat" <?php echo ($row['type'] == 'Cat') ? 'selected' : ''; ?>>🐈 Cat</option>
                                <option value="Bird" <?php echo ($row['type'] == 'Bird') ? 'selected' : ''; ?>>🐦 Bird</option>
                                <option value="Other" <?php echo ($row['type'] == 'Other') ? 'selected' : ''; ?>>🤓 Other</option>
                            </select>
                        </div>

                    </div>
                    <div class="horizontalContainer">
                        <div class="inputContainer">
                            <label for="estAge" class="formLabel">Estimated age</label>
                            <input type="text" id="estAge" name="estAge" class="textInput" value="<?php echo $row['estAge']; ?>">
                        </div>
                        <div class="inputContainer">
                            <p class="radioBtnTitle" class="formLabel">Gender</p>
                            <div class="radioBtnContainer">
                                <input type="radio" name="gender" id="male" value="male" <?php echo ($row['gender'] == 'male') ? 'checked' : ''; ?>>
                                <label for="male">Male</label>
                                <input type="radio" name="gender" id="female" value="female" <?php echo ($row['gender'] == 'female') ? 'checked' : ''; ?>>
                                <label for="female">Female</label>
                            </div>
                        </div>
                    </div>
                    <div class="singleElementContainer">
                        <label for="description" class="formLabel">Description</label>
                        <textarea name="description" id="description"><?php echo $row['description']; ?></textarea>
                    </div>
                    <div class="horizontalContainer">
                        <div class="inputContainer">
                            <label for="rescuedDate" class="formLabel">Rescued date</label>
                            <input type="date" id="rescuedDate" name="rescuedDate" class="textInput" value="<?php echo date('Y-m-d', strtotime($row['rescued_date'])); ?>">
                        </div>
                        <div class="inputContainer">
                            <p class="radioBtnTitle" class="formLabel">Adopted</p>
                            <div class="radioBtnContainer">
                                <input type="radio" name="adopted" id="yes1" value="yes" <?php echo ($row['adopted'] == 'yes') ? 'checked' : ''; ?>>
                                <label for="yes1">Yes</label>
                                <input type="radio" name="adopted" id="no1" value="no" <?php echo ($row['adopted'] == 'no') ? 'checked' : ''; ?>>
                                <label for="no1">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="horizontalContainer">
                        <div class="horizontalContainer">
                            <div class="inputContainer">
                                <p class="radioBtnTitle" class="formLabel">Under treatment</p>
                                <div class="radioBtnContainer">
                                    <input type="radio" name="underTreatment" id="yes2" value="yes" <?php echo ($row['under_treatment'] == 'yes') ? 'checked' : ''; ?>>
                                    <label for="yes2">Yes</label>
                                    <input type="radio" name="underTreatment" id="no2" value="no" <?php echo ($row['under_treatment'] == 'no') ? 'checked' : ''; ?>>
                                    <label for="no2">No</label>
                                </div>
                            </div>
                            <div class="inputContainer">
                                <p class="radioBtnTitle" class="formLabel">Deceased</p>
                                <div class="radioBtnContainer">
                                    <input type="radio" name="deceased" id="yes3" value="yes" <?php echo ($row['deceased'] == 'yes') ? 'checked' : ''; ?>>
                                    <label for="yes3">Yes</label>
                                    <input type="radio" name="deceased" id="no3" value="no" <?php echo ($row['deceased'] == 'no') ? 'checked' : ''; ?>>
                                    <label for="no3">No</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="submitBtnContainer">
                        <input type="submit" value="Submit changes" class="btn" name="submit">
                        <input type="hidden" name="pet_id" value="<?php echo $row['pet_id']; ?>">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="../utils/addNewPetFormValidation.js"></script>
</body>
</html>