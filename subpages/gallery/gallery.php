<?php
//---------------------------- Database Connection-------------------------------------------//
include '../../dbconnection.php';

$sql = "SELECT * FROM gallery";
$result = $mysqli->query($sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Section</title>
    <link rel="stylesheet" href="gallery.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body>
    <!----------------------------------Navbar ------------------------------------------------------->
    <?php include '../../navbar.php'; ?>
    <!----------------------------------Campus Video ------------------------------------------------------->
    <div class="video-container">
        <video autoplay muted loop>
            <source src="images/video.mp4" type="video/mp4">
            <img src="images/fgwahwomen.jpg" alt="Fallback Image">
        </video>
        <div class="video-overlay"></div>

        <!----------------------------------Heading ------------------------------------------------------->
        <div class="center_content">
            <h1>Gallery</h1>
        </div>
    </div>

    <div class="card-container">


        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>

                <div class="card" data-aos="fade-up" data-aos-duration="1000" data-aos-easing="ease-in-out">
                    <img src="../gallery/<?php echo $row['image_path']; ?>" alt="Program Image">
                    <div class="card-content">
                        <h2><?php echo $row['title']; ?></h2>
                        <p><?php echo $row['created_at']; ?></p>
                    </div>
                </div>

        <?php
            }
        } else {
            echo "<p>No Campus View found.</p>";
        }

        $mysqli->close();
        ?>

    </div>

    <!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>
    <!----------------------------------FooterSection -------------------------------------------------->
    <?php include '../../footer.php'; ?>
</body>

</html>