<?php
require 'config/database.php';
if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'resident_dashboard.php'));
    exit;
}
$page_title = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param('ss', $username, $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['fullname']  = $user['fullname'];
        $_SESSION['role']      = $user['role'];
        set_flash('success', 'Welcome back, ' . $user['fullname'] . '!');
        header('Location: ' . ($user['role'] === 'admin' ? 'admin_dashboard.php' : 'resident_dashboard.php'));
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
    $stmt->close();
}
include 'includes/header.php';
?>
<div class="container">
    <div class="form-wrap">
        <h2>Login</h2>
        <p class="subtitle">Residents and Admin use the same login form.</p>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>Username or Email</label><input type="text" name="username" required autofocus></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
            <button type="submit" class="btn-primary">Login</button>
        </form>
        <p class="form-footer">No account yet? <a href="register.php">Register here</a></p>
        <p class="form-footer" style="font-size:.8rem;margin-top:10px;">Demo Admin: <strong>admin</strong> / <strong>admin123</strong></p>
    </div>
</div>
<?php include 'includes/footer.php'; ?>