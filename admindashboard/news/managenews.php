<?php include_once('../../adminlogin_signup/sessioncheck.php'); ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage News</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
      
      

       

        

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            /* padding: 20px; */
            max-width: 1200px;
            /* margin: auto; */
        }

        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            text-align: center;
            padding-bottom: 15px;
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
        }

        .btn-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .btn {
            padding: 6px 3px;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 1.2rem;
            border-radius: 2px;
            width: 140px;
            text-decoration: none;
        }

        .edit-btn {
            background: teal;
        }

        .delete-btn {
            background: rgb(240, 54, 82);
        }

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

        .add-btn {
            margin-top: 10px;
            background: teal;
            padding: 6px 3px;
            color: white;
            border: none;
            font-size: 1.2rem;
            border-radius: 2px;
       
            width: 150px;
        }
    </style>
</head>
<body>

<?php include '../sidebar.php'; ?>
     <div class="section2">
        <!-- Black Vertical Line -->
        <div class="side-line"></div>

        
        <div class="header">News</div> 
        <div class="box">

            <div class="container">
            <?php
            include '../dbconnection.php'; // Database Connection

            $query = "SELECT * FROM news ORDER BY id DESC";
            $result = mysqli_query($mysqli, $query);

            while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="card">
                <img src="<?php echo 'uploads/'.basename ($row['image']); ?>" alt="Gallery Image">
                    <!-- <img src="uploads
                     <?php //echo $row['image']; ?>" alt=" Image"> -->
                    <h3><?php echo $row['title']; ?></h3>
                    <div class="btn-group">
                    <button class="btn edit-btn" onclick="window.location.href='editnews.php?id=<?php echo $row['id']; ?>'">Edit</button>
                    <button class="btn delete-btn" onclick="deleteNews(<?php echo $row['id']; ?>)">Delete</button>

                    </div>
                </div>
            <?php } ?>

            <!-- Add New Card -->
            <div class="add-card">
                <a href="addnews.php">+</a>
                <button class="add-btn">Add New</button>
            </div>
        </div>
    </div></div>
    <script>
function deleteNews(id) {
    if (confirm("Are you sure you want to delete this item?")) {
        window.location.href = "deletenews.php?id=" + id;
    }
}
</script>

</body>
</html>
