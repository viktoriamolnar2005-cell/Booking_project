<?php
session_start();

session_unset();
session_destroy();

$back = $_GET['back'] ?? 'index.php';

header("Location: " . $back);
exit;
?>