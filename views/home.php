<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['email'])) {
    header("Location: index.php?action=login");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>Welcome <?= htmlspecialchars($_SESSION['name']) ?></h2>
    <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
    <p><strong>Login Type:</strong> <?= htmlspecialchars($_SESSION['login_type']) ?></p>

    <a href="index.php?action=logout">Logout</a>
</div>

</body>
</html>