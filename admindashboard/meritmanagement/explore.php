<?php
//----------------------------  Database connection-----------------------------//
include('../dbconnection.php');

//----------------------------  Query to fetch Data-----------------------------//
$sql = "SELECT program_id,program_name FROM programs";
$result = $mysqli->query($sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programs Offered</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="explore.css">


</head>

<body>
    <!----------------------------------Navbar ------------------------------------------------------->
    <?php include '../navbar.php'; ?>
    <!----------------------------------HeaderSection -------------------------------------------------->
    <div class="center_content">
        <h1>PROGRAMS:</h1>
    </div>
    <!----------------------------------Program List -------------------------------------------------->

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Programs Offered</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    // Output data of each row
                    // Inside the loop fetching program names from the database
                    while ($row = $result->fetch_assoc()) {
                        // Assuming 'program_id' is the primary key of the programs table
                        echo "<tr><td><a href='programdetail.php?id=" . $row['program_id'] . "'>" . $row['program_name'] . "</a></td></tr>";
                    }
                } else {
                    echo "<tr><td>No programs found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <!----------------------------------FooterSection -------------------------------------------------->
    <?php include '../footer.php'; ?>
</body>

</html>

<?php
$mysqli->close(); // Close the database connection
?>