<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$error   = '';
$success = '';

$cat_query = 'SELECT category_id, category_name, icon FROM categories
              WHERE user_id = ? AND category_type = \'income\' ORDER BY category_name';
$stmt = $conn->prepare($cat_query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$categories = $stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid request. Please try again.';
    } else {
        $category_id  = (int)($_POST['category_id'] ?? 0);
        $amount       = clean_input($_POST['amount'] ?? '');
        $description  = clean_input($_POST['description'] ?? '');
        $income_date  = clean_input($_POST['income_date'] ?? '');

        if (empty($category_id) || empty($amount) || empty($income_date)) {
            $error = 'Please fill all required fields.';
        } elseif (!is_numeric($amount) || (float)$amount <= 0 || (float)$amount > 99999999.99) {
            $error = 'Please enter a valid amount.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $income_date) || $income_date > date('Y-m-d')) {
            $error = 'Please enter a valid date.';
        } elseif (strlen($description) > 500) {
            $error = 'Description must not exceed 500 characters.';
        } else {
            // Verify the category belongs to the authenticated user (IDOR prevention)
            $verify_stmt = $conn->prepare('SELECT category_id FROM categories WHERE category_id = ? AND user_id = ? AND category_type = \'income\'');
            $verify_stmt->bind_param('ii', $category_id, $user_id);
            $verify_stmt->execute();

            if ($verify_stmt->get_result()->num_rows !== 1) {
                $error = 'Invalid category selected.';
            } else {
                $amount = (float)$amount;
                $stmt   = $conn->prepare('INSERT INTO income (user_id, category_id, amount, description, income_date) VALUES (?, ?, ?, ?, ?)');
                $stmt->bind_param('iidss', $user_id, $category_id, $amount, $description, $income_date);

                if ($stmt->execute()) {
                    $success = 'Income added successfully!';
                    $_POST   = [];
                } else {
                    $error = 'Failed to add income. Please try again.';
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
    <title>Add Income - Expense Tracker</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <span class="logo">💰</span>
                <span class="brand-name">Expense Tracker</span>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="view_transactions.php" class="nav-link">Transactions</a>
                <a href="reports.php" class="nav-link">Reports</a>
            </div>
            <div class="nav-right">
<button class="theme-toggle" id="theme-toggle-btn" title="Toggle Dark Mode">🌙</button>                <div class="user-menu">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>➕ Add New Income</h1>
            <p>Record your income sources</p>
        </div>

        <div class="form-container">
            <div class="form-card">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>

                <form method="POST" action="" class="transaction-form">
                    <?php echo csrf_field(); ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category_id">Income Source *</label>
                            <select id="category_id" name="category_id" required>
                                <option value="">Select income source</option>
                                <?php
                                $categories->data_seek(0);
                                while ($cat = $categories->fetch_assoc()):
                                ?>
                                    <option value="<?php echo (int)$cat['category_id']; ?>"
                                            <?php echo (isset($_POST['category_id']) && (int)$_POST['category_id'] === (int)$cat['category_id']) ? 'selected' : ''; ?>>
                                        <?php echo $cat['icon'] . ' ' . htmlspecialchars($cat['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="amount">Amount (₹) *</label>
                            <input type="number" id="amount" name="amount" step="0.01" min="0.01" max="99999999.99" required
                                   placeholder="0.00"
                                   value="<?php echo isset($_POST['amount']) ? htmlspecialchars($_POST['amount'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="income_date">Date *</label>
                        <input type="date" id="income_date" name="income_date" required
                               value="<?php echo isset($_POST['income_date']) ? htmlspecialchars($_POST['income_date'], ENT_QUOTES, 'UTF-8') : date('Y-m-d'); ?>"
                               max="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description (Optional)</label>
                        <textarea id="description" name="description" rows="4" maxlength="500"
                                  placeholder="Add notes about this income..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add Income</button>
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>

            <div class="tips-card">
                <h3>💡 Tips for Tracking Income</h3>
                <ul>
                    <li>Record all income sources regularly</li>
                    <li>Include freelance and side income</li>
                    <li>Track investment returns</li>
                    <li>Don't forget irregular income</li>
                    <li>Keep notes for tax purposes</li>
                </ul>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
