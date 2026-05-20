<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
    } else {
        echo "Invalid login!";
    }
}
?>

<?php include 'header.php'; ?>
<div class="container d-flex align-items-center justify-content-center vh-100">
    <div class="auth-card animate__animated animate__fadeInUp">
        <h2 class="text-center mb-4 fw-bold">Login</h2>
        <form method="POST">
            <div class="mb-3">
                <input type="text" name="username" class="form-control search-box py-2" required placeholder="Username">
            </div>
            <div class="mb-4">
                <input type="password" name="password" class="form-control search-box py-2" required placeholder="Password">
            </div>
            <button class="btn btn-primary w-100 py-2 mb-3">Sign In</button>
        </form>
        <div class="text-center">
            <a href="register.php" class="text-muted small text-decoration-none">Need an account? Register</a>
        </div>
    </div>
</div>
</body>
</html>