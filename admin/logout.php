<?php
session_start();

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to Admin Login Page
header("Location: login.php");
exit();
?>