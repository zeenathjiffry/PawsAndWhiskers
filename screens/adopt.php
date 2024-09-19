<?php 
    include('../utils/redirect.php');
    include('../config/db_connect.php');

    function calculateRows($x) {
    $quotient = intdiv($x, 3);

    if ($x % 3 == 0) {
        return $quotient;
    } else {
        return $quotient + 1;
    }
}

    $sql = '';
    $errMsg = '';
    $numRows = '';
    $pets = [];

    if (isset($_POST['filter'])) {
      if ($_POST['type'] && $_POST['gender']) {
        $type = $_POST['type'];
        $gender = $_POST['gender'];
        $sql = "SELECT * FROM pets WHERE type='$type' AND gender='$gender' AND adopted='no' AND under_treatment='no' AND deceased='no'";
      } else if ($_POST['type']) {
        $sql = "SELECT * FROM pets WHERE type='$type' AND adopted='no' AND under_treatment='no' AND deceased='no'";
      } else if ($_POST['gender']) {
        $sql = "SELECT * FROM pets WHERE gender='$gender' AND adopted='no' AND under_treatment='no' AND deceased='no'";
      }
    } else {
      $sql = "SELECT * FROM pets";
    }

    $result = mysqli_query($conn, $sql);

    if (!empty($result)) {
        while($row = $result->fetch_assoc()) {
          array_push($pets, $row);
        }

        $numRows = calculateRows(count($pets));
     } else {
        $errMsgPhp = "Error: " . $conn->error;
     }

    if (isset($_POST['interested'])) {
      array_push($_SESSION['interested_pets'], $_POST['pet_id']);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adopt a Pet</title>
    <link rel="stylesheet" type="text/css" href="../styles/adoptStyles.css">
    <link rel="stylesheet" href="../styles/navigationBarStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/noResultFoundStyles.css" type="text/css">
    <link rel="stylesheet" href="../styles/errMsgStyles.css"> 
</head>
<body>
   <div class="mainContainer" id="mainContainer">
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
        <div class="header">
            <h1>Adopt a pet</h1>
            <form action="./adopt.php" method="POST" class="filterBar">
                <div class="filterSection">
                  <label for="type">Type</label>
                  <select name="type" id="type">
                      <option value="Dog">🐶 Dog</option>
                      <option value="Cat">🐈 Cat</option>
                      <option value="Bird">🐦 Bird</option>
                      <option value="Other">🤓 Other</option>
                  </select>
                </div>
                <div class="filterSection">
                  <label for="gender">Gender</label>
                  <select name="gender" id="gender">
                      <option value="male">Male</option>
                      <option value="female">Female</option>
                  </select>
                </div>
                <div class="filterBtnContainer">
                  <input type="submit" value="Filter" name="filter" id="filterBtn">
                </div>
            </form>
        </div>
        <div class="content">
          <p id="errMsg"><?php echo $errMsg; ?></p>
          <?php if(empty($pets)): ?>
            <div class="noUsersCard">
                <h3>OOPS!!!</h3>
                <p>Looks like we couldn't find any users that match your search ☹️</p>
            </div>
          <?php endif; ?>
          <div class="cardContainer" style="grid-template-rows: repeat(<?php echo $numRows; ?>, 60vh);">
            <?php foreach($pets as $pet): ?>
              <div class="card">
                <img src="<?php echo $pet['image_path']; ?>" alt="Pet image">
                <div class="infoContainer">
                  <p class="infoName"><?php echo $pet['name']; ?></p>
                  <p class="info">About <?php echo $pet['estAge']; ?> years old</p>
                  <p class="info">Gender: <?php echo $pet['estAge']; ?></p>
                  <!-- <form action="./adopt.php" method="post">
                    <input type="hidden" name="pet_id" value="<?php echo $pet['pet_id']; ?>">
                    <input type="submit" value="Interested" id="interested" name="interested">
                  </form> -->
                  <a href="./petInfo.php" id="interested">Interested</a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
   </div> 
   <script src="../utils/dynamicHeightWidth.js"></script>
</body>
</html>