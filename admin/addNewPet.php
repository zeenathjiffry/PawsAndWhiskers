<?php
    include('../utils/adminRedirect.php');
    include('../config/db_connect.php');

    $maxId = 0;
    $sql1 = 'SELECT pet_id FROM pets';
    $result = $conn->query($sql1);
    $errMsgPhp = '';

if ($result) {
    
    while ($row = $result->fetch_assoc()) {
        if ($row['pet_id'] > $maxId) {
            $maxId = $row['pet_id'];
        }
    }
    
    if (isset($_POST['submit'])) {
        $id = $maxId + 1;
        $name = trim($_POST['name']);
        $type = trim($_POST['type']);
        $estAge = trim($_POST['estAge']);
        $gender = $_POST['gender'];
        $description = trim($_POST['description']);
        $rescuedDate = trim($_POST['rescuedDate']);
        $adopted = $_POST['adopted'];
        $underTreatment = $_POST['underTreatment'];
        $deceased = $_POST['deceased'];
        $imagePath = '';

        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $targetDir = "../uploads/";
            $fileType = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $targetImageFile = $targetDir . $id . '__display_image.' . $fileType;

            $imageUploadStatus = move_uploaded_file($_FILES['image']['tmp_name'], $targetImageFile);

            if (!$imageUploadStatus) {
                $errMsgPhp = "Error uploading image. Please try again later";
            } else {
                $sql2 = "INSERT INTO pets 
                        (pet_id, name, type, gender, estAge, description, rescued_date, adopted, under_treatment, deceased, image_path)
                        VALUES 
                        ('$id', '$name', '$type', '$gender', '$estAge', '$description', '$rescuedDate', '$adopted', '$underTreatment', '$deceased', '$targetImageFile')";
                
                $queryStatus = $conn->query($sql2);

                if (!($queryStatus === TRUE)) {
                    $errMsgPhp = "Error: " . $conn->error;
                }
            }
        } else {
            $errMsgPhp = 'Error uploading image. Please try agin later';
        }
    } 
} else {
    $errMsgPhp = "Can't access pet database. Please tye again later";
}


    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Registration</title>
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
            <img src="../images/petRegistrationImage.jpg" alt="Pet registration image">
            <div class="formContent">
                <h1>Pet Registration</h1>
                <p id="errMsg" style="margin: 1vh 0 1vh 0;"><?php echo $errMsgPhp; ?></p>
                <form action="./addNewPet.php" method="POST" onsubmit="return validateForm()" enctype="multipart/form-data">
                    <div class="horizontalContainer">
                        <div class="inputContainer">
                            <label for="name" class="formLabel">Name</label>
                            <input type="text" id="name" name="name" class="textInput">
                        </div>
                        <div class="inputContainer">
                            <label for="type" class="formLabel">Type</label>
                            <select name="type" id="type">
                                <option value="Dog">🐶 Dog</option>
                                <option value="Cat">🐈 Cat</option>
                                <option value="Bird">🐦 Bird</option>
                                <option value="Other">🤓 Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="horizontalContainer">
                        <div class="inputContainer">
                            <label for="estAge" class="formLabel">Estimated age</label>
                            <input type="text" id="estAge" name="estAge" class="textInput">
                        </div>
                        <div class="inputContainer">
                            <p class="radioBtnTitle" class="formLabel">Gender</p>
                            <div class="radioBtnContainer">
                                <input type="radio" name="gender" id="male" value="male">
                                <label for="male">Male</label>
                                <input type="radio" name="gender" id="female" value="female">
                                <label for="male">Female</label>
                            </div>
                        </div>
                    </div>
                    <div class="singleElementContainer">
                        <label for="description" class="formLabel">Description</label>
                        <textarea name="description" id="description"></textarea>
                    </div>
                    <div class="horizontalContainer">
                        <div class="inputContainer">
                            <label for="rescuedDate" class="formLabel">Rescued date</label>
                            <input type="date" id="rescuedDate" name="rescuedDate" class="textInput">
                        </div>
                        <div class="inputContainer">
                            <p class="radioBtnTitle" class="formLabel">Adopted</p>
                            <div class="radioBtnContainer">
                                <input type="radio" name="adopted" id="yes1" value="yes">
                                <label for="yes1">Yes</label>
                                <input type="radio" name="adopted" id="no1" value="no">
                                <label for="no1">No</label>
                            </div>
                       </div>
                    </div>
                    <div class="horizontalContainer">
                        <div class="inputContainer">
                            <p class="radioBtnTitle" class="formLabel">Under treatment</p>
                            <div class="radioBtnContainer">
                                <input type="radio" name="underTreatment" id="yes2" value="yes">
                                <label for="yes2">Yes</label>
                                <input type="radio" name="underTreatment" id="no2" value="no">
                                <label for="no2">No</label>
                            </div>
                        </div>
                        <div class="inputContainer">
                            <p class="radioBtnTitle" class="formLabel">Deceased</p>
                            <div class="radioBtnContainer">
                                <input type="radio" name="deceased" id="yes3" value="yes">
                                <label for="yes3">Yes</label>
                                <input type="radio" name="deceased" id="no3" value="no">
                                <label for="no3">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="singleElementContainer" style="margin-bottom: 1vh;">
                        <label for="image" class="formLabel">Pet image</label>
                        <input type="file" name="image" id="image" class="imagePick">
                    </div>
                    <div class="submitBtnContainer">
                        <input type="submit" value="Add new pet" class="btn" name="submit">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="../utils/addNewPetFormValidation.js"></script>
</body>
</html>