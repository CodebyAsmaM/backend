<?php
//---------------------DataBase Connection-------------------------------------------------------//
include '../../dbconnection.php';

//---------------------------- Fetch programs from the database------------------------------------//
$sql = "SELECT * FROM programs";
$result = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROGRAMS</title>

    <link rel="stylesheet" href="../header_cards.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    
</head>

<body>
    <!----------------------------------Navbar ------------------------------------------------------->
     <?php include '../../navbar.php'; ?>
    <!----------------------------------HeaderSection -------------------------------------------------->
    <div class="header">
        <h1>PROGRAMS</h1>
    </div>
    <!----------------------------------Program IN Grid -------------------------------------------------->

    <div class="card-container">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="card" data-aos="fade-up" data-aos-duration="1000" data-aos-easing="ease-in-out">


                <img src="../program/<?php echo $row['image']; ?>" alt="<?php echo $row['program_name']; ?>">

                <div class="card-content">
                    <h2><?php echo $row['program_name']; ?></h2>
                    <p><?php echo $row['description']; ?></p>
                    <button onclick="window.location.href='programdetail.php?id=<?php echo $row['program_id']; ?>'">
                        More Details
                    </button>
                   
                </div>
            </div>
        <?php } ?>
    </div>
    <!----------------------------------FooterSection -------------------------------------------------->
    <?php include '../../footer.php'; ?>
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>
</body>

</html>