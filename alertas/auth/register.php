<?php
require "../config/database.php";

if ($_POST) {
    $stmt = $pdo->prepare(
        "INSERT INTO users (name,email,password) VALUES (?,?,?)"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        password_hash($_POST['password'], PASSWORD_DEFAULT)
    ]);
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="max-width:450px;">
    <div class="card p-4 shadow">
        <h3 class="text-center mb-3">Register</h3>

        <form method="post">
            <input name="name" class="form-control mb-3" placeholder="Full Name" required>
            <input name="email" type="email" class="form-control mb-3" placeholder="Email" required>
            <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
            <button class="btn btn-success w-100">Create Account</button>
        </form>
    </div>
</div>

</body>
</html>
