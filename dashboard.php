<?php
require 'db.php';
require 'session.php';

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

$userEmail = null;

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare(
        "SELECT email FROM users WHERE id = :id"
    );
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user) {
        $userEmail = $user['email'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php if ($userEmail): ?>

    <h2>Dashboard</h2>
    <p>Welcome:
        <strong><?php echo htmlspecialchars($userEmail); ?></strong>
    </p>

    <form method="post">
        <button type="submit" name="logout">Logout</button>
    </form>

<?php else: ?>

    <h2>Not Logged In</h2>
    <a href="login.php">
        <button>Login</button>
    </a>

<?php endif; ?>

</div>

</body>
</html>
