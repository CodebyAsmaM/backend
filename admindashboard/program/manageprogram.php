<?php include_once('../../adminlogin_signup/sessioncheck.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Programs</title>
    <!------------------------ Common css for all the pages  ----------------------------------->
    <link rel="stylesheet" href="../style.css">
    <!------------------------ Link for the usage of icons ----------------------------------->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        /*------------------------ For sorting cards in a Grid form-----------------------------------*/
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin-bottom: 20px;
        }

        /*------------------------ Card To Display all Programs-----------------------------------*/
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            text-align: center;
            padding-bottom: 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;


        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            object-position: center;

        }

        .card h3 {
            font-size: 1.2rem;
            padding: 10px;
            margin: 0;
            text-overflow: ellipsis;
            /*Yeh 3 dots (...) ka symbol show karta hai.Works only when text is clipped (overflow hidden hai).*/
            overflow: hidden;
            white-space: nowrap;
            /* Text ek line mein rahega */
            word-wrap: break-word;
            /* Agar word lamba ho, toh break ho jayega */
        }

        /*------------------------ EDIT & DELETE BUTTON-----------------------------------*/
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 1.2rem;
            border-radius: 2px;
            width: 140px;
            text-decoration: none;
            display: inline-block;
        }

        .edit-btn {
            background: teal;
        }

        .delete-btn {
            background: rgb(240, 54, 82);
        }

        /*------------------------ Card To Add New Program-----------------------------------*/
        .add-card {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border: 2px dashed teal;
            height: 300px;
            cursor: pointer;
        }

        .add-card a {
            font-size: 50px;
            color: teal;
            text-decoration: none;
        }

        /*------------------------ ADD BUTTON-------------------------------------------------*/
        .add-btn {

            margin-top: 10px;
            background: teal;
            padding: 6px 12px;
            color: white;
            border: none;
            font-size: 1.2rem;
            border-radius: 2px;
            width: 150px;
        }
    </style>
</head>

<body>

    <!--------------------------Side Bar Common for All Pages------------------------------------>
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <!--------------------------TO ADD Black Vertical Line ----------------------------------->
        <div class="side-line"></div>

        <div class="header">Programs</div>
        <!------------------------------------For equal margin on all Pages------------------------>
        <div class="box">
            <div class="container">
                <?php
                //------------------------- Database connection file-------------------//
                include '../dbconnection.php';


                //------------------------ Fetch all programs from the database-------//
                $sql = "SELECT * FROM programs";
                $result = $mysqli->query($sql);
                ?>

                <!------------------------------------ Display program cards------------------------>
                <?php while ($program = $result->fetch_assoc()): ?>
                    <div class="card">
                        <img src="<?php echo 'uploads/' . basename($program['image']); ?>" alt="<?php echo $program['program_name']; ?>">
                        <h3><?php echo $program['program_name']; ?></h3>
                        <div class="btn-group">
                            <!------------------------------- Edit Program Button -------------------------------------->
                            <button class="btn edit-btn" onclick="window.location.href='editprogram.php?id=<?php echo $program['program_id']; ?>'">Edit</button>
                            <!------------------------------- Delete Program Button ------------------------------------->
                            <button class="btn delete-btn" onclick="deleteProgram(<?php echo $program['program_id']; ?>)">Delete</button>
                        </div>
                    </div>
                <?php endwhile; ?>
                <!------------------------------------------ Add New Program Card ----------------------------->
                <div class="add-card">
                    <a href="addprogram.php">+</a>
                    <button class="add-btn">Add New</button>
                </div>

                <!------------------------------------------ Add New Combination Card ----------------------------->
                <div class="add-card">
                    <a href="addsubject.php">+</a>
                    <button class="add-btn">Add New Combination</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        /*------------------------------------------ Confirm Delete Program -----------------------------*/
        function deleteProgram(id) {
            if (confirm("Are you sure you want to delete this item?")) {
                window.location.href = "deleteprogram.php?id=" + id;
            }
        }
    </script>
</body>

</html>