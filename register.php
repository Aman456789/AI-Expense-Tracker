<?php
require_once 'config.php';

$error   = '';
$success = '';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid request. Please try again.';
    } else {
        $full_name        = clean_input($_POST['full_name'] ?? '');
        $email            = clean_input($_POST['email'] ?? '');
        $password         = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
            $error = 'All fields are required.';
        } elseif (strlen($full_name) > 100) {
            $error = 'Full name must not exceed 100 characters.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } elseif (strlen($email) > 254) {
            $error = 'Email address is too long.';
        } elseif (strlen($password) < 12) {
            $error = 'Password must be at least 12 characters long.';
        } elseif (!preg_match('/[A-Z]/', $password) || 
                  !preg_match('/[a-z]/', $password) || 
                  !preg_match('/[0-9]/', $password) || 
                  !preg_match('/[^A-Za-z0-9]/', $password)) {
            $error = 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } else {
            $stmt = $conn->prepare('SELECT user_id FROM users WHERE email = ?');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->get_result()->fetch_assoc() ? ($error = 'Email already registered. Please login.') : null;

            if (!$error) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

                $stmt = $conn->prepare('INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)');
                $stmt->bind_param('sss', $full_name, $email, $hashed_password);

                if ($stmt->execute()) {
                    $user_id = $conn->insert_id;

                    $default_categories = [
                        ['Food & Dining',    'expense', '🍔'],
                        ['Transportation',   'expense', '🚗'],
                        ['Shopping',         'expense', '🛒'],
                        ['Entertainment',    'expense', '🎬'],
                        ['Bills & Utilities','expense', '💡'],
                        ['Healthcare',       'expense', '🏥'],
                        ['Education',        'expense', '📚'],
                        ['Others',           'expense', '📦'],
                        ['Salary',           'income',  '💰'],
                        ['Business',         'income',  '💼'],
                        ['Investments',      'income',  '📈'],
                        ['Other Income',     'income',  '💵'],
                    ];

                    $cat_stmt = $conn->prepare('INSERT INTO categories (user_id, category_name, category_type, icon) VALUES (?, ?, ?, ?)');
                    foreach ($default_categories as $cat) {
                        $cat_stmt->bind_param('isss', $user_id, $cat[0], $cat[1], $cat[2]);
                        $cat_stmt->execute();
                    }

                    $success = 'Registration successful! Redirecting to login...';
                    header('refresh:2;url=login.php');
                } else {
                    $error = 'Registration failed. Please try again.';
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
    <title>Register - Expense Tracker</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo">💰</div>
                <h1>Expense Tracker</h1>
                <p>Create your account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="POST" action="" class="auth-form">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required maxlength="100"
                           placeholder="Enter your full name"
                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required maxlength="254"
                           placeholder="Enter your email"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                </div>

                <div class="form-group">
    <label for="password">Password</label>
    <div class="password-wrapper">
        <input type="password" id="password" name="password" required placeholder="Min 12 chars, 1 uppercase, 1 number, 1 special char" autocomplete="new-password">
        <button type="button" class="toggle-password" title="Show Password">👁️</button>
    </div>
</div>

<div class="form-group">
    <label for="confirm_password">Confirm Password</label>
    <div class="password-wrapper">
        <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirm your password" autocomplete="new-password">
        <button type="button" class="toggle-password" title="Show Password">👁️</button>
    </div>
</div>
                <button type="submit" class="btn btn-primary btn-block">Create Account</button>
            </form>

            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
