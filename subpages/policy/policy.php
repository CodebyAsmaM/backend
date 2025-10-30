<?php
//---------------------------Database connection file------------------------------//
include '../../dbconnection.php';

//------------------------------- Query to fetch all policies-----------------------//
$query = "SELECT * FROM policies";
$result = $mysqli->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Policies</title>
    <link rel="stylesheet" href="policy.css">
    <link rel="stylesheet" href="../header_cards.css">

</head>

<body>
    <!----------------------------------Navbar ------------------------------------------------------->
    <?php include '../../navbar.php'; ?>
    <!------------------------------------Heading---------------------------------->
    <div class="header">
        <h1>Policies</h1>
    </div>

    <div class="container">
        <?php
        //----------------------- Check if there are any policies to display------------//
        if ($result->num_rows > 0) {
            // Loop through each policy and display
            while ($row = $result->fetch_assoc()) {

                echo '<h2>' . htmlspecialchars($row['policyname']) . '</h2>';
                echo '<div class="box">';
                echo '<p>' . htmlspecialchars($row['description']) . '</p>';
                echo '</div>';
            }
        } else {
            echo '<p>No policies available.</p>';
        }
        ?>
    </div>
    <!----------------------------------FooterSection -------------------------------------------------->
    <?php include '../../footer.php'; ?>

</body>

</html>