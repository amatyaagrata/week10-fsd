<?php
require 'session.php';
require 'db.php';

$user_email = '';

if (isset($_SESSION['user_id'])) {
    $sql = "SELECT email FROM users WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user) {
        $user_email = $user['email'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
    <link rel="stylesheet" href="style.css">

<div class="container">
    <h1>Welcome 💖</h1>

    <?php if ($user_email): ?>
        <p>Hello, <?php echo htmlspecialchars($user_email); ?> ✨</p>

        <a href="dashboard.php">
            <button>Dashboard</button>
        </a>

        <form method="POST" action="dashboard.php">
            <button type="submit" name="logout">Logout</button>
        </form>

    <?php else: ?>
        <p>You are not logged in 🌸</p>

        <a href="login.php"><button>Login</button></a>
        <a href="signup.php"><button>Signup</button></a>
    <?php endif; ?>
</div>

</body>
</html>
