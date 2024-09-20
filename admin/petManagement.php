<?php
    include('../utils/adminRedirect.php');
    include('../config/db_connect.php');

    $petDataArr = [];
    $sql = '';

    if (isset($_POST['submit'])) {
        $petName = trim($_POST['search']);
        $sql = "SELECT * FROM pets WHERE name='$petName'";
    } else {
        $sql = "SELECT * FROM pets";
    }

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while($row = $result->fetch_assoc()) {
            array_push($petDataArr, $row);
        }
    }

    if (isset($_GEt['updateSuccess']) && $_GET['updateSuccess'] == 'yes') {
        echo "<script>alert('Successful update');</script>";
    }

    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Management</title>
    <link rel="stylesheet" href="../styles/navigationBarStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/petManagementStyles.css" type="text/css">
</head>
<body>
    <div class="mainContainer" id="mainContainer">
        <div class="navigationBarContainer" id="navigationBarContainer">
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
        <div class="content">
            <h1>User management</h1>
            <form action="./petManagement.php" method="POSt" class="searchBarContainer" onsubmit="return searchValidation()">
                <input type="text" name="search" placeholder="Search user" id="searchBox">
                <input type="submit" name="submit" value="Search" class="btn">
            </form>

            <?php if (empty($petDataArr)): ?>
                <div class="noUsersCard">
                    <h3>OOPS!!!</h3>
                    <p>Looks like we couldn't find any users that match your search ☹️</p>
                </div>
            <?php endif; ?>

            <?php foreach($petDataArr as $petData): ?>
                <div class="userCard">
                    <img src="<?php echo $petData['image_path']; ?>" alt="Paw icon" id="petImage">
                    <div class="info">
                        <p><b>Name: </b><?php echo $petData['name']; ?></p>
                        <p><b>Type: </b><?php echo $petData['type'] ?></p>
                        <p><b>Gender: </b><?php echo $petData['gender'] ?></p>
                        <p><b>Estimated age: </b><?php echo $petData['estAge'] ?></p>
                        <p><b>Rescued date: </b><?php echo date('Y-m-d', strtotime($petData['rescued_date'])); ?></p>
                        <p><b>Adopted: </b><?php echo $petData['adopted'] ?></p>
                        <p><b>Under treatment: </b><?php echo $petData['under_treatment'] ?></p>
                        <p><b>Deceased: </b><?php echo $petData['deceased'] ?></p>
                        <form action="./editPet.php" method="GET">
                            <input type="hidden" name="pet_id" value="<?php echo $petData['pet_id']; ?>">
                            <input type="submit" value="Edit" name="edit">
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="../utils/dynamicHeightWidth.js"></script>
    <script src="../utils/searchValidation.js"></script>
</body>
</html>