<!--------------------------------ESTABLISHES CONN WITH DB----------------------------------------->

<?php
// Assuming you have already created a MySQLi connection object
$mysqli = new mysqli("localhost", "root", "", "dbtuts");
//object= new class("server","username","")


// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Now, use the mysqli_select_db() function with the connection object
mysqli_select_db($mysqli, "dbtuts");

// Now you can proceed with your queries


?>
