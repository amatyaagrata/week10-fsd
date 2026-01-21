<?php
require 'session.php';
require 'db.php';

/* Redirect unauthenticated users */
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

/* Logout */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

/* Fetch user email securely */
$sql = "SELECT email FROM users WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

$user_email = $user['email'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Dashboard 🌟</h2>

    <p>
        Logged in as:<br>
        <strong><?php echo htmlspecialchars($user_email); ?></strong>
    </p>

    <form method="POST">
        <button type="submit" name="logout">Logout</button>
    </form>
</div>

</body>
</html>
