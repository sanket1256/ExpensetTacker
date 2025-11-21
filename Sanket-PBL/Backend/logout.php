<?php
require_once 'config.php';
session_destroy();
header("Location: ../public/login.html");
exit();
?>
