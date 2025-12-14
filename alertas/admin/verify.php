<?php
session_start();
require "../config/database.php";

if ($_SESSION['user']['role'] !== 'admin') die("Denied");

$pdo->prepare(
    "UPDATE reports SET status='verified' WHERE id=?"
)->execute([$_GET['id']]);

header("Location: dashboard.php");
exit;
