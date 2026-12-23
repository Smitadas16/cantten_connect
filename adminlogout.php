<?php
// Destroy all session data
session_unset();
session_destroy();

// Redirect to teacher login page
header("Location: adminlogin.php");
exit();

?>