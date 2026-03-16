<?php
session_start();
require 'db.php';

$error = "";
$success = "";

if (isset($_GET['registered'])) {
    $success = "Registration successful. Please log in.";
}
if (isset($_GET['expired'])) {
    $error = "Your session is no longer valid. Please log in again.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT id, name, email, password_hash FROM users WHERE email = ? AND is_admin = 0 LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: booking.php");
            exit;
        } else {
            $error = "Invalid email or password.";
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
    <title>Login | BAUST Community Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="logo">BAUST<span></span>Community</span></div>
    <nav class="nav">
        <a href="index.php">Home</a>
        <a href="login.php" class="nav-auth">Login</a>
        <a href="register.php" class="nav-auth nav-auth-outline">Register</a>
    </nav>
</header>

<section class="section">
    <div class="section-title">
        <h2>User Login</h2>
        <p>Sign in to manage your bookings.</p>
    </div>
    <div class="form-container auth-form-container">
        <form method="post" class="booking-form auth-form">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" required placeholder="yourname@example.com">
            </div>
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
            </div>
            <div class="form-toggle">
                <label for="toggle-password">
                    <input type="checkbox" id="toggle-password">
                    Show password
                </label>
            </div>
            <button type="submit" class="btn-primary">Login</button>
            <p class="auth-switch">Don't have an account? <a href="register.php">Register here</a></p>
        </form>
    </div>
</section>

<footer class="footer">
    <p>© 2025 BAUST-Community – University Booking System</p>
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
