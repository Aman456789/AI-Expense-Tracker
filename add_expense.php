<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$error   = '';
$success = '';

$cat_query = 'SELECT category_id, category_name, icon FROM categories
              WHERE user_id = ? AND category_type = \'expense\' ORDER BY category_name';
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
        $expense_date = clean_input($_POST['expense_date'] ?? '');

        if (empty($category_id) || empty($amount) || empty($expense_date)) {
            $error = 'Please fill all required fields.';
        } elseif (!is_numeric($amount) || (float)$amount <= 0 || (float)$amount > 99999999.99) {
            $error = 'Please enter a valid amount.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $expense_date) || $expense_date > date('Y-m-d')) {
            $error = 'Please enter a valid date.';
        } elseif (strlen($description) > 500) {
            $error = 'Description must not exceed 500 characters.';
        } else {
            // Verify the category belongs to the authenticated user (IDOR prevention)
            $verify_stmt = $conn->prepare('SELECT category_id FROM categories WHERE category_id = ? AND user_id = ? AND category_type = \'expense\'');
            $verify_stmt->bind_param('ii', $category_id, $user_id);
            $verify_stmt->execute();

            if ($verify_stmt->get_result()->num_rows !== 1) {
                $error = 'Invalid category selected.';
            } else {
                $amount = (float)$amount;
                $stmt   = $conn->prepare('INSERT INTO expenses (user_id, category_id, amount, description, expense_date) VALUES (?, ?, ?, ?, ?)');
                $stmt->bind_param('iidss', $user_id, $category_id, $amount, $description, $expense_date);

                if ($stmt->execute()) {
                    $success = 'Expense added successfully!';
                    $_POST   = [];
                } else {
                    $error = 'Failed to add expense. Please try again.';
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
    <title>Add Expense - Expense Tracker</title>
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
            <h1>➖ Add New Expense</h1>
            <p>Record your expenses to track your spending</p>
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
                            <label for="category_id">Category *</label>
                            <select id="category_id" name="category_id" required>
                                <option value="">Select a category</option>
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
                        <label for="expense_date">Date *</label>
                        <input type="date" id="expense_date" name="expense_date" required
                               value="<?php echo isset($_POST['expense_date']) ? htmlspecialchars($_POST['expense_date'], ENT_QUOTES, 'UTF-8') : date('Y-m-d'); ?>"
                               max="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description (Optional)</label>
                        <textarea id="description" name="description" rows="4" maxlength="500"
                                  placeholder="Add notes about this expense..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add Expense</button>
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>

            <div class="tips-card">
                <h3>💡 Tips for Tracking Expenses</h3>
                <ul>
                    <li>Record expenses as soon as they happen</li>
                    <li>Be specific in your descriptions</li>
                    <li>Review your spending regularly</li>
                    <li>Categorize expenses accurately</li>
                </ul>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
