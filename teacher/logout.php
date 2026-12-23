
<?php

session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to teacher login page
header("Location: teacher_login.php");
exit();

?>
