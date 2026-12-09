<?php
session_start();

// Clear session data
$_SESSION = [];

// Destroy session
session_destroy();

// Go to Homepage
header("Location: index.html");
exit();
?>