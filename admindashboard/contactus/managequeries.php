<?php include_once('../../adminlogin_signup/sessioncheck.php');?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>addpolicy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
      

        .view-btn {
            background: teal;
            color: white;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 4px;
            display: inline-block;
            text-align: center;
        }

        .view-btn:hover {
            background: darkcyan;
        }

        .status {
            font-weight: bold;
            color: red;
        }
        
        /* Submit Button */
        .submit-btn {
            background-color: teal;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            float: right;
            margin-top: 40px;
            margin-bottom: 40px;
        }

        .submit-btn:hover {
            background-color: darkcyan;
        }
    </style>
</head>

<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <!-- Black Vertical Line -->
        <div class="side-line"></div>

        <!-- Heading -->
        <div class="header">Manage Query</div>
        <!-- Form -->
        <div class="box">
        <table>
        <tr>
            <th>id#</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Action</th>
            <th>Status</th>
        </tr>
        <?php
include '../dbconnection.php'; // DB connection

$sql = "SELECT * FROM contactus ORDER BY id DESC";
$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Class for red text if unread
        $statusClass = $row['status'] === 'Unread' ? 'status' : '';
        $statusText = $row['status']; // Directly show from DB: Unread or Read

        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['email']}</td>
                <td>{$row['subject']}</td>
                <td><a href='responsequeries.php?id={$row['id']}' class='view-btn'>View</a></td>
                <td class='{$statusClass}'>{$statusText}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No Records Found</td></tr>";
}


?>
        
    </table>  
        </div>
    </div>

</body>

</html>