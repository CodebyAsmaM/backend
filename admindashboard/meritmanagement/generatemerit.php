<?php
include '../dbconnection.php';

// Fetch all programs
$programs = $mysqli->query("SELECT program_id, program_name, a_seats FROM programs ORDER BY program_name");

// Initialize
$generatedPrograms = [];
$msgs = [];

// Fetch already generated merit lists
$result = $mysqli->query("SELECT DISTINCT program_id FROM merit_lists");
while($row = $result->fetch_assoc()){
    $generatedPrograms[] = $row['program_id'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['program_id'])) {
    $program_id = intval($_POST['program_id']);
    
    if (!in_array($program_id, $generatedPrograms)) {
        $mysqli->query("CALL sp_generate_merit_list($program_id)");
        $msgs[] = "✅ Merit list successfully generated for Program ID $program_id";
        $generatedPrograms[] = $program_id;
    } else {
        $msgs[] = "⚠ Merit list already generated for Program ID $program_id";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Meritlist</title>
    <!------------------------ Common css for all the pages  ----------------------------------->
    <link rel="stylesheet" href="../style.css">
    <!------------------------ Link for the usage of icons ----------------------------------->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style> .btn {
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
</style>
</head>
<body>
<!--------------------------Side Bar Common for All Pages------------------------------------>
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <!--------------------------TO ADD Black Vertical Line ----------------------------------->
        <div class="side-line"></div>

        <div class="header">Generate Merit</div>

<?php
foreach($msgs as $m){
    echo "<p style='color:green;'>$m</p>";
}
?>

<form method="post" id="meritForm">
    <div id="dropdownContainer"></div>
</form>


<script>
let generated = <?= json_encode($generatedPrograms) ?>;

function addProgramDropdown() {
    const container = document.getElementById('dropdownContainer');
    const div = document.createElement('div');
    div.style.marginBottom = '10px';

    const select = document.createElement('select');
    select.name = 'program_id';
    select.required = true;

    let defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.text = '--Select Program--';
    select.appendChild(defaultOption);

    const programs = <?= json_encode($programs->fetch_all(MYSQLI_ASSOC)) ?>;
    programs.forEach(p => {
        let option = document.createElement('option');
        option.value = p.program_id;
        option.text = `${p.program_name} (Seats: ${p.a_seats})`;
        if (generated.includes(p.program_id)) option.disabled = true;
        select.appendChild(option);
    });

    const button = document.createElement('button');
    button.type = 'submit';
    button.textContent = 'Generate';
    button.style.marginLeft = '10px';

    div.appendChild(select);
    div.appendChild(button);
    container.appendChild(div);
}

window.onload = function() {
    addProgramDropdown(); // Initial dropdown
};
</script>
  <button  class="btn" type="button"> <a href="displaymeritlist"></a>Save Formula</button>
</body>
</html>
