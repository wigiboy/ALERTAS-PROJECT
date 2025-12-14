<?php
session_start();
require "../config/database.php";

if ($_POST) {
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/" . $imageName
        );
    }

    $stmt = $pdo->prepare(
        "INSERT INTO reports (user_id,disaster_type,location,description,image)
         VALUES (?,?,?,?,?)"
    );
    $stmt->execute([
        $_SESSION['user']['id'],
        $_POST['type'],
        $_POST['location'],
        $_POST['desc'],
        $imageName
    ]);

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Submit Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "../partials/navbar.php"; ?>

<div class="container" style="max-width:600px;">
<div class="card p-4 shadow">
<h3><i class="bi bi-exclamation-triangle"></i> Submit Report</h3>

<form method="post" enctype="multipart/form-data">
    <input name="type" class="form-control mb-3" placeholder="Disaster Type" required>
    <input name="location" class="form-control mb-3" placeholder="Location" required>
    <textarea name="desc" class="form-control mb-3" placeholder="Description"></textarea>
    <input type="file" name="image" class="form-control mb-3">
    <button class="btn btn-primary">Submit</button>
</form>
</div>
</div>

</body>
</html>
