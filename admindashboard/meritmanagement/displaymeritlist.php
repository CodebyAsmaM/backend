<?php
include_once('../../adminlogin_signup/sessioncheck.php');
$mysqli = new mysqli("localhost", "root", "", "dbtuts");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Fetch all merit list snapshots
$query = "SELECT program_id, snapshot_data, published_at 
          FROM merit_lists 
          ORDER BY program_id, published_at DESC";
$result = $mysqli->query($query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merit List</title>
    <!------------------------ Common css for all the pages  ----------------------------------->
    <link rel="stylesheet" href="../meritlist.css">
    <!------------------------ Link for the usage of icons ----------------------------------->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    
<!--------------------------Side Bar Common for All Pages------------------------------------>
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <!--------------------------TO ADD Black Vertical Line ----------------------------------->
        <div class="side-line"></div>

<?php while ($row = $result->fetch_assoc()): ?>
    <?php
    $program_id = $row['program_id'];
    $snapshot_data = $row['snapshot_data'];
    $published_at = $row['published_at'];

    if (!$snapshot_data) continue;

    $applicants = explode("; ", $snapshot_data);
    ?>

    <div class="header">
        Merit List for Program: <?= htmlspecialchars($program_id); ?> 
        <span style="font-size:14px; color:gray;">(Published: <?= $published_at; ?>)</span>
    </div>

    <table border="1" cellpadding="5" class="table-container">
        <tr>
             <th>Rank</th>
          <th>Priority</th>
            <th>Applicant Name</th>
            <th>Program Name</th>
            <th>Merit Score</th>
            <th>Status</th>
        </tr>

        <?php foreach ($applicants as $app): ?>
            <?php
            $fields = explode(",", $app);
            ?>
            <tr>
                <?php foreach ($fields as $field): ?>
                    <?php
                    $parts = explode(":", $field, 2); // "key:value"
                    ?>
                    <td><?= htmlspecialchars($parts[1] ?? ''); ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
    <br>

<?php endwhile; ?>

<?php $mysqli->close(); ?>
