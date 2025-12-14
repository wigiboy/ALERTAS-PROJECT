<?php
session_start();
require "../config/database.php";

if ($_SESSION['user']['role'] !== 'admin') die("Denied");

$pdo->prepare(
    "DELETE FROM reports WHERE id=?"
)->execute([$_GET['id']]);

header("Location: dashboard.php");
exit;
