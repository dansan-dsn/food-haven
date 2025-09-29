<?php
require_once __DIR__ . '/../src/User.php';
$user = new User($conn);
$user->logout();
header("Location: login.php");
exit;
?>
