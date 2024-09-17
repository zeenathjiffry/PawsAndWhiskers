<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    include('../utils/adminRedirect.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Registration</title>
    <link rel="stylesheet" href="../styles/addNewPetStyles.css" type="text/css">
</head>
<body>
    <div class="container1">
        <div class="navigationBarContainer">
           <h3>Paws and Whiskers</h3> 
           <ul class="navigationBar">
                <li><a href="./adminDashboardOverview.php">Overview</a></li>
                <li><a href="./addNewPet.php">Add new pet</a></li>
                <li><a href="./userManagement.php">User management</a></li>
                <li><a href="./reviewManagement.php">Review management</a></li>
                <li><a href="./adminManagement.php">Admin management</a></li>
                <li><a href="./adminLogout.php">Logout</a></li>
           </ul>
        </div>
        <div class="container2">
            <img src="../images/petRegistrationImage.jpg" alt="Pet registration image">
            <div class="formContent">
                <h1>Pet Registration</h1>
                <form action="./addNewPet.php" method="POST">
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
                                <input type="radio" name="gender" id="male">
                                <label for="male">Male</label>
                                <input type="radio" name="gender" id="female">
                                <label for="male">Female</label>
                            </div>
                        </div>
                    </div>
                    <div class="textAreaContainer">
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
                                <input type="radio" name="adopted" id="yes">
                                <label for="yes">Yes</label>
                                <input type="radio" name="adopted" id="no">
                                <label for="no">No</label>
                            </div>
                       </div>
                    </div>
                    <div class="horizontalContainer">
                        <div class="inputContainer">
                            <p class="radioBtnTitle" class="formLabel">Under treatment</p>
                            <div class="radioBtnContainer">
                                <input type="radio" name="underTreatment" id="yes">
                                <label for="yes">Yes</label>
                                <input type="radio" name="underTreatment" id="no">
                                <label for="no">No</label>
                            </div>
                        </div>
                        <div class="inputContainer">
                            <p class="radioBtnTitle" class="formLabel">Deceased</p>
                            <div class="radioBtnContainer">
                                <input type="radio" name="deceased" id="yes">
                                <label for="yes">Yes</label>
                                <input type="radio" name="deceased" id="no">
                                <label for="no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="submitBtnContainer">
                        <input type="submit" value="Add new pet" class="submit" name="submit">
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>