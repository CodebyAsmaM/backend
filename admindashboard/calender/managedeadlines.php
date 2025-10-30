<?php
include_once('../../adminlogin_signup/sessioncheck.php');
include '../dbconnection.php';  // include the database connection

// Fetch deadlines from the database
$result = $mysqli->query("SELECT * FROM academic_calendar"); 

$deadlines = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $deadlines[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Deadlines</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>

    <div class="section2">
        <!-- Black Vertical Line -->
        <div class="side-line"></div>

        <!-- Heading -->
        <div class="header">Manage Deadlines</div>
        <div class="box">
            <table>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Event Type</th>
                    <th>System Phase</th>
                    <th>Batch</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Visibility</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                <?php foreach ($deadlines as $deadline): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($deadline['title']); ?></td>
                        <td><?php echo htmlspecialchars($deadline['description']); ?></td>
                        <td><?php echo htmlspecialchars($deadline['event_type']); ?></td>
                        <td><?php echo htmlspecialchars($deadline['system_phase']); ?></td>
                        <td><?php echo htmlspecialchars($deadline['batch']); ?></td>
                        <td><?php echo htmlspecialchars($deadline['start_date']); ?></td>
                        <td><?php echo htmlspecialchars($deadline['end_date']); ?></td>
                        <td><?php echo htmlspecialchars($deadline['visibility']); ?></td>
                        <td><a href="editdeadlines.php?id=<?php echo $deadline['event_id']; ?>" class="icon-link"><i class="fa fa-edit"></i></a></td>
                        <td><a href="deletedeadlines.php?id=<?php echo $deadline['event_id']; ?>" class="icon-link"><i class="fa fa-trash"></i></a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="add-policy">
            Add Deadline <a href="adddeadlines.php"><i class="fa fa-plus-circle"></i></a>
        </div>
    </div>
</body>
</html>
