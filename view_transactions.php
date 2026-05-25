<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$success = '';
$error   = '';

$allowed_types = ['expense', 'income'];

// Delete requires POST + valid CSRF to prevent CSRF via crafted links
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'], $_POST['delete_type'])) {
    if (!verify_csrf()) {
        $error = 'Invalid request. Please try again.';
    } else {
        $id   = (int)$_POST['delete_id'];
        $type = $_POST['delete_type'];

        if (!in_array($type, $allowed_types, true)) {
            $error = 'Invalid transaction type.';
        } else {
            $table     = $type === 'expense' ? 'expenses' : 'income';
            $id_column = $type === 'expense' ? 'expense_id' : 'income_id';

            $stmt = $conn->prepare("DELETE FROM {$table} WHERE {$id_column} = ? AND user_id = ?");
            $stmt->bind_param('ii', $id, $user_id);
            $success = $stmt->execute() && $stmt->affected_rows > 0
                ? 'Transaction deleted successfully.'
                : 'Failed to delete transaction.';
        }
    }
}

$valid_filter_types = ['all', 'expense', 'income'];
$raw_filter_type = $_GET['filter_type'] ?? 'all';
$filter_type = in_array($raw_filter_type, $valid_filter_types, true) ? $raw_filter_type : 'all';
$filter_month = isset($_GET['filter_month']) && preg_match('/^\d{4}-\d{2}$/', $_GET['filter_month'])
    ? $_GET['filter_month'] : date('Y-m');
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
// Pagination Setup
$limit = 10; // Ek page par kitne transactions dikhane hain
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$query = '
    SELECT \'expense\' as type, e.expense_id as id, e.amount, e.description,
           e.expense_date as trans_date, c.category_name, c.icon, e.created_at
    FROM expenses e
    JOIN categories c ON e.category_id = c.category_id
    WHERE e.user_id = ?'
    . ($filter_type === 'income' ? ' AND 1=0' : '')
    . ($search       ? ' AND (c.category_name LIKE ? OR e.description LIKE ?)' : '')
    . ($filter_month ? ' AND DATE_FORMAT(e.expense_date, \'%Y-%m\') = ?' : '')
    . '
    UNION
    SELECT \'income\' as type, i.income_id as id, i.amount, i.description,
           i.income_date as trans_date, c.category_name, c.icon, i.created_at
    FROM income i
    JOIN categories c ON i.category_id = c.category_id
    WHERE i.user_id = ?'
    . ($filter_type === 'expense' ? ' AND 1=0' : '')
    . ($search       ? ' AND (c.category_name LIKE ? OR i.description LIKE ?)' : '')
    . ($filter_month ? ' AND DATE_FORMAT(i.income_date, \'%Y-%m\') = ?' : '')
    . ' ORDER BY trans_date DESC, created_at DESC LIMIT ? OFFSET ?';

$stmt        = $conn->prepare($query);
$search_param = "%$search%";

if ($search && $filter_month) {
    // Added 'ii' to the string, and $limit, $offset to the variables
    $stmt->bind_param('isssisssii', $user_id, $search_param, $search_param, $filter_month,
                                  $user_id, $search_param, $search_param, $filter_month, 
                                  $limit, $offset);
} elseif ($search) {
    // Added 'ii' to the string, and $limit, $offset to the variables
    $stmt->bind_param('ississii', $user_id, $search_param, $search_param,
                                $user_id, $search_param, $search_param, 
                                $limit, $offset);
} elseif ($filter_month) {
    // Added 'ii' to the string, and $limit, $offset to the variables
    $stmt->bind_param('isisii', $user_id, $filter_month, $user_id, $filter_month, 
                              $limit, $offset);
} else {
    // Added 'ii' to the string, and $limit, $offset to the variables
    $stmt->bind_param('iiii', $user_id, $user_id, $limit, $offset);
}

$stmt->execute();
$transactions = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - Expense Tracker</title>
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
                <a href="view_transactions.php" class="nav-link active">Transactions</a>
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
            <h1>📊 All Transactions</h1>
            <div class="header-actions">
                <a href="add_expense.php" class="btn btn-danger">Add Expense</a>
                <a href="add_income.php" class="btn btn-success">Add Income</a>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <div class="filter-section">
            <form method="GET" action="" class="filter-form">
                <div class="filter-group">
                    <select name="filter_type" onchange="this.form.submit()">
                        <option value="all"     <?php echo $filter_type === 'all'     ? 'selected' : ''; ?>>All Transactions</option>
                        <option value="expense" <?php echo $filter_type === 'expense' ? 'selected' : ''; ?>>Expenses Only</option>
                        <option value="income"  <?php echo $filter_type === 'income'  ? 'selected' : ''; ?>>Income Only</option>
                    </select>
                </div>
                <div class="filter-group">
                    <input type="month" name="filter_month"
                           value="<?php echo htmlspecialchars($filter_month, ENT_QUOTES, 'UTF-8'); ?>"
                           onchange="this.form.submit()">
                </div>
                <div class="filter-group search-group">
                    <input type="text" name="search" placeholder="Search transactions..."
                           value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
                <?php if ($search || $filter_type !== 'all' || $filter_month !== date('Y-m')): ?>
                    <a href="view_transactions.php" class="btn btn-secondary">Clear Filters</a>
                <?php endif; ?>
                
                <button type="button" class="btn btn-success" id="export-csv-btn" style="margin-left: 10px;">
                    📥 Export Data
                </button>
            </form>
        </div>

        <div class="card">
            <div class="transactions-table-container">
                <?php if ($transactions->num_rows > 0): ?>
                    <table class="transactions-table" id="transactionsTable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($trans = $transactions->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($trans['trans_date'])); ?></td>
                                    <td>
                                        <span class="category-badge">
                                            <?php echo $trans['icon']; ?>
                                            <?php echo htmlspecialchars($trans['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($trans['description'] ?: '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <span class="type-badge <?php echo $trans['type']; ?>">
                                            <?php echo ucfirst($trans['type']); ?>
                                        </span>
                                    </td>
                                    <td class="amount-cell <?php echo $trans['type']; ?>">
                                        <?php echo $trans['type'] === 'income' ? '+' : '-'; ?>
                                        <?php echo format_currency($trans['amount']); ?>
                                    </td>
                                    <td>
                                        <!-- POST-based delete with CSRF prevents one-click CSRF attacks via URL -->
                                        <form method="POST" action="" style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this transaction?');">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="delete_id"   value="<?php echo (int)$trans['id']; ?>">
                                            <input type="hidden" name="delete_type" value="<?php echo htmlspecialchars($trans['type'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <button type="submit" class="btn-icon delete-btn" title="Delete">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    </table> <?php
                    // Purane filters (search, type) ko URL mein zinda rakhne ke liye
                    $query_params = $_GET;
                    unset($query_params['page']);
                    $base_url = '?' . http_build_query($query_params) . ($query_params ? '&' : '');
                    ?>
                    
                    <div class="pagination-controls" style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border-color);">
                        
                        <?php if ($page > 1): ?>
                            <a href="<?php echo $base_url . 'page=' . ($page - 1); ?>" class="btn btn-outline">⬅️ Previous</a>
                        <?php else: ?>
                            <div style="width: 100px;"></div> <?php endif; ?>

                        <div style="font-weight: 600; color: var(--text-secondary);">
                            Page <?php echo $page; ?>
                        </div>

                        <?php if ($transactions->num_rows === $limit): ?>
                            <a href="<?php echo $base_url . 'page=' . ($page + 1); ?>" class="btn btn-outline">Next ➡️</a>
                        <?php else: ?>
                            <div style="width: 100px;"></div> <?php endif; ?>
                        
                    </div>
                    <?php else: ?> ```
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <h3>No transactions found</h3>
                        <p>Start adding your expenses and income to see them here.</p>
                        <div class="empty-actions">
                            <a href="add_expense.php" class="btn btn-primary">Add Expense</a>
                            <a href="add_income.php" class="btn btn-success">Add Income</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
