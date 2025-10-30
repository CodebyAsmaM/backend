<?php
include '../../adminlogin_signup/sessioncheck.php';
include '../dbconnection.php';  // include the database connection

// Fetch Policies
$result = $mysqli->query("SELECT * FROM policies");

$policies = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $policies[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Policy</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="policy.css">

</head>

<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <!-- Black Vertical Line -->
        <div class="side-line"></div>

        <div class="header">Manage Policies</div>
        <div class="box">
            <table>
                <tr>
                    <th>Policy Title</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                <?php foreach ($policies as $policy): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($policy['policyname']); ?></td>
                        <td><a href="editpolicy.php?id=<?php echo $policy['id']; ?>" class="icon-link"><i class="fa fa-edit"></i></a></td>
                        <td><a href="deletepolicy.php?id=<?php echo $policy['id']; ?>" class="icon-link"><i class="fa fa-trash"></i></a></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <div class="add-policy">
                Add New Policy <a href="addpolicy.php"><i class="fa fa-plus-circle"></i></a>
            </div>
        </div>
    </div>
</body>

</html>