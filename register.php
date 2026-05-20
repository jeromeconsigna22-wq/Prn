<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($username && $password) {
        try {
            $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $password]);
            header("Location: login.php");
        } catch (PDOException $e) {
            echo "Username already exists!";
        }
    }
}
?>

<?php include 'header.php'; ?>
<div class="container d-flex align-items-center justify-content-center vh-100">
    <div class="auth-card animate__animated animate__fadeInUp">
        <h2 class="text-center mb-4 fw-bold">Register</h2>
        <form method="POST">
            <div class="mb-3">
                <input type="text" name="username" class="form-control search-box py-2" required placeholder="Choose Username">
            </div>
            <div class="mb-4">
                <input type="password" name="password" class="form-control search-box py-2" required placeholder="Choose Password">
            </div>
            <button class="btn btn-primary w-100 py-2 mb-3">Create Account</button>
        </form>
        <div class="text-center">
            <a href="login.php" class="text-muted small text-decoration-none">Already have an account? Login</a>
        </div>
    </div>
</div>
</body>
</html>