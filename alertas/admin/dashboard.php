<?php
session_start();
require "../config/database.php";

if ($_SESSION['user']['role'] !== 'admin') die("Denied");

$reports = $pdo->query(
    "SELECT * FROM reports WHERE status='pending'"
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "../partials/navbar.php"; ?>

<div class="container">
<?php foreach ($reports as $r): ?>
<div class="card mb-3 shadow">
<div class="card-body">
<h5><?= htmlspecialchars($r['disaster_type']) ?></h5>
<p><?= htmlspecialchars($r['location']) ?></p>

<?php if ($r['image']): ?>
<img src="../uploads/<?= $r['image'] ?>" class="img-fluid mb-2">
<?php endif; ?>

<a href="verify.php?id=<?= $r['id'] ?>" class="btn btn-success btn-sm">
<i class="bi bi-check-circle"></i> Verify
</a>
<a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-danger btn-sm">
<i class="bi bi-trash"></i> Delete
</a>
</div>
</div>
<?php endforeach; ?>
</div>

</body>
</html>
