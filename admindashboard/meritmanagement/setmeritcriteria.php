<?php
include_once('../../adminlogin_signup/sessioncheck.php'); 
include 'dbconnection.php'; // Your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric_weight = floatval($_POST['matric_weight']);
    $inter_weight  = floatval($_POST['inter_weight']);
    $hafiz_bonus   = floatval($_POST['hafiz_bonus']);

    if (
        $matric_weight >= 0 && $matric_weight <= 1 &&
        $inter_weight >= 0 && $inter_weight <= 1 
     // &&  $test_weight >= 0 && $test_weight <= 1
    ) {
        if (abs(($matric_weight + $inter_weight) - 1) < 0.0001) {
            if ($hafiz_bonus >= 0) {
                $formula_json = json_encode([
                    'matric_weight' => $matric_weight,
                    'inter_weight'  => $inter_weight,
                    'hafiz_bonus'   => $hafiz_bonus
                ]);

                $mysqli->query("UPDATE merit_formula SET is_active = 0");

                $stmt = $mysqli->prepare("INSERT INTO merit_formula (description, is_active) VALUES (?, 1)");
                $stmt->bind_param("s", $formula_json);
                $stmt->execute();

                $msg = "Formula saved and set as active.";
            } else {
                $msg = "Error: Hafiz Bonus cant be negative.";
            }
        } else {
            $msg = " Error: Matric + Inter + Test weights  sum must be 1";
        }
    } else {
        $msg = " Error: weight must be in 0 and 1.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<style></style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Programs</title>
    <!------------------------ Common css for all the pages  ----------------------------------->
    <link rel="stylesheet" href="../style.css">
    <!------------------------ Link for the usage of icons ----------------------------------->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

     
     <style>
        /*------------------------ ADD BUTTON-------------------------------------------------*/
        .add-btn {

            margin-top: 10px;
            background: teal;
            padding: 6px 12px;
            color: white;
            border: none;
            margin-left: 10px;
            font-size: 1.2rem;
            border-radius: 2px;
            width: 150px;
        }
    </style></head>

<?php 
if (!empty($msg)) {
    echo "<p>$msg</p>";
}
?>
<body>
    
 <!--------------------------Side Bar Common for All Pages------------------------------------>
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <!--------------------------TO ADD Black Vertical Line ----------------------------------->
        <div class="side-line"></div>

        <div class="header">Merit Criteria</div>
        <!------------------------------------For equal margin on all Pages------------------------>
        <div class="box">
            <div class="container">
                <?php
                //------------------------- Database connection file-------------------//
                include '../dbconnection.php';

?>
<form method="post">
    <label>Matric Weight (0 to 1)</label>
    <input type="number" step="0.01" name="matric_weight" required><br><br>
    
    <label>Inter Weight (0 to 1)</label>
    <input type="number" step="0.01" name="inter_weight" required><br><br>

    <label>Hafiz Bonus (points)</label>
    <input type="number" step="0.01" name="hafiz_bonus" required><br><br>
    
    <button  class="add-btn" type="submit">Save Formula</button>
</form>

</body>
</html>
