<?php
session_start();

// Clear all session data
$_SESSION = [];
session_unset();
session_destroy();

// Redirect to main portal
header("Location: index.php");
exit();
?>
