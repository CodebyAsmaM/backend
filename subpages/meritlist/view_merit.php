<?php
$mysqli = new mysqli("localhost", "root", "", "dbtuts");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Fetch all merit list snapshots
$query = "SELECT program_id, snapshot_data FROM merit_lists ORDER BY program_id, published_at DESC";
$result = $mysqli->query($query);

$programs_displayed = [];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Programs</title>
    <!------------------------ Common css for all the pages  ----------------------------------->
    <!-- <link rel="stylesheet" href="view_merit.css"> -->
    <style>body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: #f8f8f8;
} 
.section2{
    margin-left: -15px;
    width: auto;
   
  

}
.side-line {
    width: 1px;
    height: 200vh;
    background-color:rgb(94, 94, 94);
    position: fixed;
    margin-left: 20px;
    top: 0;
}.header{
    background:rgb(213, 216, 216);
    padding-left: 42px;
    padding: 15px 42px;
    font-size: 25px;
    font-weight: bold;
    margin-left: 12px;
    margin-top: 2%;
     
}

.table-container {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    max-width: 100%;
    margin: 10px 50px;

}
table {
    margin: 20px;
    width: 90%;
    border-collapse: collapse;
    /* margin-bottom: 20px;
    margin-left: 25px; */
}

th,
td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

th {
    background: #7B0000;
    color: white;
}

.icon-link {
    color: teal;
    text-decoration: none;
    font-size: 18px;
    margin-left: 10px;
}

</style>
    <!------------------------ Link for the usage of icons ----------------------------------->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
  <?php
// DB connection
$mysqli = new mysqli("localhost", "root", "", "dbtuts");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// GET se selected program aur batch fetch karo
$selected_program = $_GET['program_id'] ?? null;
$selected_batch   = $_GET['batch'] ?? null;

// Query update: sirf selected program aur batch laao
$query = "SELECT program_id, batch, snapshot_data 
          FROM merit_lists 
          WHERE 1=1";

if ($selected_program) {
    $query .= " AND program_id = '" . $mysqli->real_escape_string($selected_program) . "'";
}
if ($selected_batch) {
    $query .= " AND batch = '" . $mysqli->real_escape_string($selected_batch) . "'";
}

$query .= " ORDER BY program_id, published_at DESC";
$result = $mysqli->query($query);

$programs_displayed = [];
?>

<div class="section2">
    <div class="side-line"></div>

    <?php while ($row = $result->fetch_assoc()): ?>
        <?php
        $program_id = $row['program_id'];
        $batch_id   = $row['batch'];

        // Avoid duplicate
        if (in_array($program_id . "-" . $batch_id, $programs_displayed)) continue;
        $programs_displayed[] = $program_id . "-" . $batch_id;

        $snapshot_data = $row['snapshot_data'];
        if (!$snapshot_data) continue;

        $applicants = explode("; ", $snapshot_data);
        ?>

        <div class="header">
            Merit List for Program: <?= htmlspecialchars($program_id); ?> 
            | Batch: <?= htmlspecialchars($batch_id); ?>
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
                <?php $fields = explode(",", $app); ?>
                <tr>
                    <?php foreach ($fields as $field): ?>
                        <?php $parts = explode(":", $field, 2); ?>
                        <td><?= htmlspecialchars($parts[1] ?? ''); ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>
        <br>
    <?php endwhile; ?>
</div>

<?php $mysqli->close(); ?>
