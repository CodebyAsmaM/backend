<!--------------------------------Checks WHETHER A USER IS LOGGED IN----------------------------------------->

<?php
include "dbconnection.php";
session_start();
if(!isset($_SESSION["IS_LOGIN"]))
{ 
    header("Location: login.php");
	die();
}
?>
<!---fIRST:STARTS SESSION, BEACUSE IS INCLUDED IN HOME PAGE.
IF IS_LOGIN IS NOT SET -> USER IS NOT AUTHENTICATED
    THUS, MOVE USER TO LOGIN PAGE AND STOP ANY FURTHER EXECUTION OF SCRIPT-->

<!--WHY CHECK_SESSION?
SO THAT NON AUTHORIZED USER CANT ACCESS AN INTERNAL WEB PAGE BY MANIPULATING THE URL-->

<!--WHERE SHOULD IT BE INCLUDED?

    All protected pages like:
        dashboard.php
        profile.php
        settings.php
    Do not include it in pages like:
        index.php (login page)
        signup.php (registration page)
        logout.php (session is being destroyed)
-->
