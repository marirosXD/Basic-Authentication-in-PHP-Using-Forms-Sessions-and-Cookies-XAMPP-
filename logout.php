<?php
session_start();

// Destroy session
session_destroy();

// Delete cookie (set expiration in past)
setcookie('username', '', time() - 3600, '/');

// Go back to login
header("Location: form.php");
exit();
?>