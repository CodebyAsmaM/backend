<?php
include '../dbconnection.php';

// Fetch all programs for dropdown
$programs = $mysqli->query("SELECT program_id, program_name, a_seats FROM programs ORDER BY program_name");

// Initialize variables
$selectedPrograms = [];
$msg = '';
$generatedLists = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['programs']) && is_array($_POST['programs'])){
        $selectedPrograms = array_map('intval', $_POST['programs']);
        
        // Check if all selected programs are valid
        $allSelected = count($selectedPrograms) === 5;
        
        if(isset($_POST['confirm']) && $_POST['confirm'] === 'yes' && $allSelected){
            foreach($selectedPrograms as $program_id){
                // Generate merit list for each program
                $mysqli->query("CALL sp_generate_merit_list($program_id)");
            }
            $msg = "✅ Merit lists generated successfully for selected programs.";
        }
    }
}

// Fetch generated merit lists from DB
$result = $mysqli->query("SELECT list_id, program_id, snapshot_data FROM merit_lists ORDER BY program_id");
while($row = $result->fetch_assoc()){
    $generatedLists[$row['program_id']] = json_decode($row['snapshot_data'], true);
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Generate Merit Lists</title>
<script>
// Disable already selected programs in next dropdowns
function disableSelectedPrograms(){
    let selects = document.querySelectorAll('select.program-select');
    let selected = [];
    selects.forEach(s => { if(s.value) selected.push(s.value); });
    
    selects.forEach(s => {
        let options = s.querySelectorAll('option');
        options.forEach(o => {
            if(o.value && selected.includes(o.value) && o.value != s.value){
                o.disabled = true;
            } else {
                o.disabled = false;
            }
        });
    });
    
    // Enable generate button only if 5 programs selected
    document.getElementById('generateBtn').disabled = selected.length < 5;
}
</script>
</head>
<body>
<h2>Generate Merit Lists</h2>

<?php if($msg) echo "<p style='color:green;'>$msg</p>"; ?>

<form method="post" oninput="disableSelectedPrograms()">
    <?php for($i=0;$i<5;$i++): ?>
        <label>Program <?= $i+1 ?>:</label>
        <select name="programs[]" class="program-select" required>
            <option value="">--Select Program--</option>
            <?php 
            $programs->data_seek(0); // Reset pointer
            while($p = $programs->fetch_assoc()): ?>
                <option value="<?= $p['program_id'] ?>" <?= (isset($selectedPrograms[$i]) && $selectedPrograms[$i]==$p['program_id'])?'selected':'' ?>>
                    <?= htmlspecialchars($p['program_name']) ?> (Seats: <?= $p['a_seats'] ?>)
                </option>
            <?php endwhile; ?>
        </select>
        <br><br>
    <?php endfor; ?>
    
    <input type="hidden" name="confirm" value="yes">
    <button type="submit" id="generateBtn" disabled>Generate Merit Lists</button>
</form>

<hr>

<h2>Generated Merit Lists</h2>
<?php if(!empty($generatedLists)): ?>
    <?php foreach($generatedLists as $program_id => $list): ?>
        <h3>Merit List for Program ID <?= $program_id ?></h3>
        <table border="1" cellpadding="5">
            <tr><th>Merit Position</th><th>Applicant ID</th><th>Name</th><th>Score</th><th>Priority</th></tr>
            <?php foreach($list as $row): ?>
                <tr>
                    <td><?= isset($row['merit_position']) ? $row['merit_position'] : '-' ?></td>
                    <td><?= isset($row['applicant_id']) ? $row['applicant_id'] : '-' ?></td>
                    <td><?= isset($row['full_name']) ? htmlspecialchars($row['full_name']) : '-' ?></td>
                    <td><?= isset($row['merit_score']) ? $row['merit_score'] : '-' ?></td>
                    <td><?= isset($row['priority']) ? $row['priority'] : '-' ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <br>
    <?php endforeach; ?>
<?php else: ?>
    <p>No merit lists available.</p>
<?php endif; ?>

<script>disableSelectedPrograms();</script>
</body>
</html>
