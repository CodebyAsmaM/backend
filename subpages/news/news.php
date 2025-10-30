<?php
//---------------------------- Database Connection-------------------------------------------//
include '../../dbconnection.php';

$sql = "SELECT * FROM news";
$result = $mysqli->query($sql);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEWS</title>
    <link rel="stylesheet" href="../header_cards.css">
       
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body>
    <!----------------------------------Navbar ------------------------------------------------------->
    <?php include '../../navbar.php'; ?>
    <!----------------------------------HeaderSection -------------------------------------------------->
    <div class="header">
        <h1>NEWS&UPDATES</h1>
    </div>

    <div class="card-container">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>

                    <div class="card" data-aos="fade-up" data-aos-duration="1000" data-aos-easing="ease-in-out">
                    <img src="../news/<?php echo $row['image']; ?>" alt="News Image">
                    <div class="card-content">
                        <h2><?php echo $row['title']; ?></h2>
                        <p><?php echo $row['description']; ?></p>
                    </div>
                </div>

        <?php
            }
        } else {
            echo "<p>No News found.</p>";
        }

        $mysqli->close();
        ?>
    </div>
    <!----------------------------------FooterSection -------------------------------------------------->
    <?php include '../../footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
  AOS.init();
</script>

</body>

</html>