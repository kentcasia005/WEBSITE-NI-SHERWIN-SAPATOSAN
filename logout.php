<?php
session_start();
session_unset();
session_destroy();

// Mao ni ang mo-balik nimo sa index page (Login page)
header("Location: index.php"); 
exit();
?>