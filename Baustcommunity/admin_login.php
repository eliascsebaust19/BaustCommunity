<?php
session_start();
require 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT id, name, email, password_hash FROM users WHERE email = ? AND is_admin = 1 LIMIT 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Invalid admin credentials.";
        }
    } else {
        $error = "Please enter email and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | BAUST Community</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="logo">BAUST<span>Community</span> Admin</div>
    <nav class="nav">
        <a href="index.php">User Site</a>
    </nav>
</header>

<section class="section">
    <div class="section-title">
        <h2>Admin Login</h2>
        <p>Only authorized staff can access this panel.</p>
    </div>
    <div class="form-container auth-form-container">
        <form method="post" class="booking-form auth-form">
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label for="email">Admin Email *</label>
                <input type="email" id="email" name="email" required placeholder="admin@example.com">
            </div>
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required placeholder="Enter admin password">
            </div>
            <div class="form-toggle">
                <label for="toggle-password">
                    <input type="checkbox" id="toggle-password">
                    Show password
                </label>
            </div>
            <button type="submit" class="btn-primary">Login as Admin</button>
        </form>
    </div>
</section>

<footer class="footer">
    <p>© 2025 BAUST-Community – Admin Panel</p>
</footer>
<script>
    (function () {
        var toggle = document.getElementById('toggle-password');
        var input = document.getElementById('password');
        if (!toggle || !input) return;
        toggle.addEventListener('change', function () {
            input.type = toggle.checked ? 'text' : 'password';
        });
    })();
</script>
</body>
</html>
