<!-----------------------------------------------------LOGS OUT USER COMPLETELY ---------------------------------------->

<?php
include_once 'dbconfig.php';

session_start();
session_unset();//Clears all session variables but does not destroy the session itself.
session_destroy();//Destroys the session entirely, making it invalid. However, the session cookie may still exist unless explicitly removed.
header("Location: index.php");
die();//Ensures the script stops executing immediately after redirection.
?>
