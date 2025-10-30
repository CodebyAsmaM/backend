<?php
//----------------------------- Database connection-------------------------------------------//
include('../../dbconnection.php');

//------------------------------------ Get program_id from URL---------------------------------//
$program_id = $_GET['id'];

//-------------------------- Query to fetch program details based on program_id-----------------//
$sql1 = "SELECT * FROM programs WHERE program_id = '$program_id'";
$result1 = $mysqli->query($sql1);

if ($result1->num_rows > 0) {
    $row1 = $result1->fetch_assoc();
} else {
    echo "Program details not found.";
    exit;
}
//-------------------------- Query to fetch program details based on program_id-----------------//
$sql2 = "SELECT * FROM program_eligibility WHERE program_id = '$program_id'";
$result2 = $mysqli->query($sql2);

if ($result2->num_rows > 0) {
    $row2 = $result2->fetch_assoc();
} else {
    echo "Program details not found.";
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $row['program_name']; ?></title> <!-- Dynamic title based on program -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="programdetail.css">
    <link rel="stylesheet" href="../header_cards.css">

</head>

<body>
    <!----------------------------------Navbar ------------------------------------------------------->

    <?php include '../../navbar.php'; ?>
    <!----------------------------------Header -------------------------------------------------->
    <div class="header">
        <h1><?php echo $row1['program_name']; ?></h1> <!-- Dynamic program name -->
    </div>

    <div class="container">
        <h2>Program Overview</h2>
        <div class="box">
            <p><?php echo $row1['description']; ?></p> <!-- Dynamic description -->
        </div>

        <h2>Available Seats</h2>
        <div class="box1">
            <p><?php echo $row1['a_seats']; ?></p> <!-- Dynamic available seats -->
        </div>
 
        <h2>Eligibility Criteria</h2>
        <div class="eligibility-container">
            <div class="eligibility-section">
                <h5>SSC Minimum Weightage</h5>
                <div class="eligibility-box">
                     <p><?php echo $row2['ssc_weightage']; ?>%</p> 
                </div>
            </div>

            <div class="eligibility-section">
                <h5>HSSC Minimum Weightage</h5>
                <div class="eligibility-box">
                    <p><?php echo $row2['hssc_weightage']; ?>%</p> 
                 </div>
            </div> 
        </div> 

        <!-- <h2>Course Overview</h2>
        <div class="box">
            <p><?php //echo $row['course_overview']; ?></p> <Dynamic course overview -->
        <!-- </div>  -->
        <!----------------------------------PDF ------------------------------------------------------->
        <h2>Course Outline</h2>
        <div class="box download-box">
            <?php
            if (!empty($row['pdf'])) {  // Check if PDF exists
                echo '<a href="' . $row['pdf'] . '" download class="download-link">
            <img src="images/download.png" alt="Download Icon" class="download-icon">
            <div class="link">Download Course Outline</div>
          </a>';
            } else {
                echo '<p>No course outline available.</p>'; // If no PDF available
            }
            ?>
        </div>
    </div>
    <!----------------------------------FooterSection -------------------------------------------------->
    <?php include '../../footer.php'; ?>
</body>

</html>

<?php
//------------------------------------ Close the database connection---------------------------------------//
$mysqli->close();
?>