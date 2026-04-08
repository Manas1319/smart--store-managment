<?php
session_start();

// Destroy session
session_unset();
session_destroy();

header("Location: f1.php");
exit;
?>