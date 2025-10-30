<?php
include "dbconfig.php";
session_start();
if(!isset($_SESSION["IS_LOGIN"]))
{ 
    header("Location: Auth/index.php");
	die();
}
?>
