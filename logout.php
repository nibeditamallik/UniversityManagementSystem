<?php

// Start the current session
session_start();

// Remove all session variables
session_unset();

// Destroy the current session
session_destroy();

// Redirect the user to the login page
header("Location: login.php");

// Stop executing the remaining code
exit();

?>