<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merit List</title>
    <link rel="stylesheet" href="meritlist.css">
    <link rel="stylesheet" href="../header_cards.css">
</head>
<body>
    <!----------------------------------Navbar ------------------------------------------------------->
    <?php include '../../navbar.php'; ?>
<div class="header">
    <h1>Merit List</h1>
</div>

<div class="container">
    <table class="merit">
        <tr>
            <th>Program Name</th>
            <th>Merit List</th>
        </tr>

        <?php
        include '../../dbconnection.php';

        // Programs fetch kar lo
        $programs = $mysqli->query("SELECT DISTINCT p.program_id, p.program_name 
                                    FROM programs p 
                                    INNER JOIN merit_lists m ON p.program_id = m.program_id 
                                    ORDER BY p.program_id");

        while ($prog = $programs->fetch_assoc()) {
            $program_id = $prog['program_id'];
            $program_name = $prog['program_name'];

            // Sirf unique batches is program ke liye lao
            $batches = $mysqli->query("SELECT DISTINCT batch 
                                       FROM merit_lists 
                                       WHERE program_id = '$program_id' 
                                       ORDER BY batch ASC");
            ?>
            <tr>
                <td><?php echo $program_name; ?></td>
                <td>
                    <div class="dropdown-container" onmouseover="showDropdown(event)" onmouseout="hideDropdown(event)">
                        <button class="btn">View Merit List</button>
                        <div class="dropdown">
                            <?php 
                            if ($batches->num_rows > 0) {
                                while ($b = $batches->fetch_assoc()) {
                                    $batch = $b['batch'];
                                    echo "<a href='view_merit.php?program_id=$program_id&batch=$batch'>View $batch</a>";
                                }
                            } else {
                                echo "<span>No Merit List Yet</span>";
                            }
                            ?>
                        </div>
                    </div>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
</div>

<script>
    function showDropdown(event) {
        let dropdown = event.currentTarget.querySelector('.dropdown');
        dropdown.style.display = 'block';
    }
    
    function hideDropdown(event) {
        let dropdown = event.currentTarget.querySelector('.dropdown');
        dropdown.style.display = 'none';
    }
</script>

<?php include '../../footer.php'; ?>
</body>
</html>
