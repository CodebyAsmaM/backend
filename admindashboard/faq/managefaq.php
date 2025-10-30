<?php
include_once('../../adminlogin_signup/sessioncheck.php'); 
include '../dbconnection.php';  // include the database connection

// Fetch FAQs
$result = $mysqli->query("SELECT * FROM faqs");

$faqs = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $faqs[] = $row;
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>managefaq</title>
    <link rel="stylesheet" href="../style.css">
   
</head>

<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <!-- Black Vertical Line -->
        <div class="side-line"></div>

        <!-- Heading -->
        <div class="header">Manage FAQ</div>
        <div class="box">
        <table>
    <tr>
        <th>FAQ Title</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>
    <?php foreach ($faqs as $faq): ?>
        <tr>
            <td><?php echo htmlspecialchars($faq['question']); ?></td>
            <td><a href="editfaq.php?id=<?php echo $faq['id']; ?>" class="icon-link"><i class="fa fa-edit"></i></a></td>
            <td><a href="deletefaq.php?id=<?php echo $faq['id']; ?>" class="icon-link"><i class="fa fa-trash"></i></a></td>
        </tr>
    <?php endforeach; ?>
</table>

        <div class="add-policy">
            Add New FAQ <a href="addfaq.php"><i class="fa fa-plus-circle"></i></a>
        </div></div>
    </div>
</body>

</html>