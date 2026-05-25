<?php
require_once 'config.php';

$error = '';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid request. Please try again.';
    } else {
        $ip_key = 'login_attempts_' . md5($_SERVER['REMOTE_ADDR'] ?? '');

        if (is_rate_limited($ip_key, 10, 300)) {
            $error = 'Too many login attempts. Please wait 5 minutes before trying again.';
        } else {
            $email    = clean_input($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Please enter both email and password.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Invalid email or password.';
            } else {
                $stmt = $conn->prepare('SELECT user_id, full_name, email, password FROM users WHERE email = ?');
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $result = $stmt->get_result();
                $user   = $result->fetch_assoc();

                // Constant-time comparison regardless of whether the user exists
                $hash_to_verify = $user['password'] ?? '$2y$10$invalidhashpaddingtoconsistenttime';
                if ($user && password_verify($password, $hash_to_verify)) {
                    session_regenerate_id(true);
                    $_SESSION['user_id']   = (int)$user['user_id'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['email']     = $user['email'];

                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error = 'Invalid email or password.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Expense Tracker</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo">💰</div>
                <h1>Expense Tracker</h1>
                <p>Welcome back! Please login to your account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="POST" action="" class="auth-form">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required
                           placeholder="Enter your email"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                </div>

                <div class="form-group">
    <label for="password">Password</label>
    <div class="password-wrapper">
        <input type="password" id="password" name="password" required placeholder="Enter your password">
        <button type="button" class="toggle-password" title="Show Password">👁️</button>
    </div>
</div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
