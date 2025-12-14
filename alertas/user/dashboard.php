<?php
session_start();
require "../config/database.php";

$type = $_GET['type'] ?? '';
$location = $_GET['location'] ?? '';

$sql = "SELECT * FROM reports WHERE status='verified'";
$params = [];

if ($type) {
    $sql .= " AND disaster_type LIKE ?";
    $params[] = "%$type%";
}
if ($location) {
    $sql .= " AND location LIKE ?";
    $params[] = "%$location%";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reports = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "../partials/navbar.php"; ?>

<div class="container">

<form class="row mb-4">
    <div class="col">
        <input name="type" class="form-control" placeholder="Filter by Type">
    </div>
    <div class="col">
        <input name="location" class="form-control" placeholder="Filter by Location">
    </div>
    <div class="col">
        <button class="btn btn-secondary w-100">Filter</button>
    </div>
</form>

<a href="submit_report.php" class="btn btn-primary mb-3">
<i class="bi bi-plus-circle"></i> Submit Report
</a>

<?php foreach ($reports as $r): ?>
<div class="card mb-3 shadow">
<div class="card-body">
<h5><?= htmlspecialchars($r['disaster_type']) ?></h5>
<p><?= htmlspecialchars($r['location']) ?></p>

<?php if ($r['image']): ?>
<img src="../uploads/<?= $r['image'] ?>" class="img-fluid mb-2">
<?php endif; ?>

<span class="badge bg-success">Verified</span>
</div>
</div>
<?php endforeach; ?>

</div>
</body>
</html>
