<?php
// dashboard.php - Main Dashboard
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['full_name'];

// Get current month and year
$current_month = date('m');
$current_year = date('Y');

// Calculate total income for current month
$income_query = "SELECT COALESCE(SUM(amount), 0) as total_income FROM income 
                 WHERE user_id = ? AND MONTH(income_date) = ? AND YEAR(income_date) = ?";
$stmt = $conn->prepare($income_query);
$stmt->bind_param("iii", $user_id, $current_month, $current_year);
$stmt->execute();
$income_result = $stmt->get_result()->fetch_assoc();
$total_income = $income_result['total_income'];

// Calculate total expenses for current month
$expense_query = "SELECT COALESCE(SUM(amount), 0) as total_expense FROM expenses 
                  WHERE user_id = ? AND MONTH(expense_date) = ? AND YEAR(expense_date) = ?";
$stmt = $conn->prepare($expense_query);
$stmt->bind_param("iii", $user_id, $current_month, $current_year);
$stmt->execute();
$expense_result = $stmt->get_result()->fetch_assoc();
$total_expense = $expense_result['total_expense'];

// Calculate balance
$balance = $total_income - $total_expense;

// Get recent transactions (last 5)
$recent_query = "
    (SELECT 'expense' as type, e.amount, e.description, e.expense_date as trans_date, 
            c.category_name, c.icon, e.created_at
     FROM expenses e
     JOIN categories c ON e.category_id = c.category_id
     WHERE e.user_id = ?)
    UNION
    (SELECT 'income' as type, i.amount, i.description, i.income_date as trans_date, 
            c.category_name, c.icon, i.created_at
     FROM income i
     JOIN categories c ON i.category_id = c.category_id
     WHERE i.user_id = ?)
    ORDER BY created_at DESC
    LIMIT 5
";
$stmt = $conn->prepare($recent_query);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$recent_transactions = $stmt->get_result();

// Get expense breakdown by category (current month)
$category_query = "SELECT c.category_name, c.icon, COALESCE(SUM(e.amount), 0) as total
                   FROM categories c
                   LEFT JOIN expenses e ON c.category_id = e.category_id 
                   AND MONTH(e.expense_date) = ? AND YEAR(e.expense_date) = ?
                   WHERE c.user_id = ? AND c.category_type = 'expense'
                   GROUP BY c.category_id, c.category_name, c.icon
                   HAVING total > 0
                   ORDER BY total DESC
                   LIMIT 5";
$stmt = $conn->prepare($category_query);
$stmt->bind_param("iii", $current_month, $current_year, $user_id);
$stmt->execute();
$category_breakdown = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Expense Tracker</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <span class="logo">💰</span>
                <span class="brand-name">Expense Tracker</span>
            </div>
            
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
                <a href="view_transactions.php" class="nav-link">Transactions</a>
                <a href="reports.php" class="nav-link">Reports</a>
            </div>
            
            <div class="nav-right">
<button class="theme-toggle" id="theme-toggle-btn" title="Toggle Dark Mode">🌙</button>                <div class="user-menu">
                    <span class="user-name"><?php echo htmlspecialchars($user_name); ?></span>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>Welcome back, <?php echo htmlspecialchars(explode(' ', $user_name)[0]); ?>! 👋</h1>
            <p>Here's your financial overview for <?php echo date('F Y'); ?></p>
        </div>
        
        <!-- Summary Cards -->
        <div class="summary-grid">
            <div class="summary-card income-card">
                <div class="card-icon">📈</div>
                <div class="card-content">
                    <h3>Total Income</h3>
                    <p class="amount"><?php echo format_currency($total_income); ?></p>
                </div>
            </div>
            
            <div class="summary-card expense-card">
                <div class="card-icon">📉</div>
                <div class="card-content">
                    <h3>Total Expenses</h3>
                    <p class="amount"><?php echo format_currency($total_expense); ?></p>
                </div>
            </div>
            
            <div class="summary-card balance-card">
                <div class="card-icon">💰</div>
                <div class="card-content">
                    <h3>Balance</h3>
                    <p class="amount <?php echo $balance >= 0 ? 'positive' : 'negative'; ?>">
                        <?php echo format_currency($balance); ?>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="add_expense.php" class="action-btn expense-btn">
                    <span class="btn-icon">➖</span>
                    <span>Add Expense</span>
                </a>
                <a href="add_income.php" class="action-btn income-btn">
                    <span class="btn-icon">➕</span>
                    <span>Add Income</span>
                </a>
            </div>
        </div>
        
        <!-- Content Grid -->
        <div class="dashboard-grid">
            <!-- Recent Transactions -->
            <div class="card">
                <div class="card-header">
                    <h2>Recent Transactions</h2>
                    <a href="view_transactions.php" class="link">View All →</a>
                </div>
                <div class="transaction-list">
                    <?php if ($recent_transactions->num_rows > 0): ?>
                        <?php while ($trans = $recent_transactions->fetch_assoc()): ?>
                            <div class="transaction-item">
                                <div class="transaction-icon"><?php echo $trans['icon']; ?></div>
                                <div class="transaction-details">
                                    <h4><?php echo htmlspecialchars($trans['category_name']); ?></h4>
                                    <p><?php echo htmlspecialchars($trans['description'] ?: 'No description'); ?></p>
                                    <span class="transaction-date"><?php echo date('d M Y', strtotime($trans['trans_date'])); ?></span>
                                </div>
                                <div class="transaction-amount <?php echo $trans['type']; ?>">
                                    <?php echo $trans['type'] == 'income' ? '+' : '-'; ?>
                                    <?php echo format_currency($trans['amount']); ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>No transactions yet. Start by adding your first transaction!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Category Breakdown -->
            <div class="card">
                <div class="card-header">
                    <h2>Top Expense Categories</h2>
                </div>
                <div class="category-list">
                    <?php if ($category_breakdown->num_rows > 0): ?>
                        <?php 
                        $max_amount = 0;
                        $categories = [];
                        while ($cat = $category_breakdown->fetch_assoc()) {
                            $categories[] = $cat;
                            if ($cat['total'] > $max_amount) $max_amount = $cat['total'];
                        }
                        ?>
                        <?php foreach ($categories as $cat): ?>
                            <div class="category-item">
                                <div class="category-info">
                                    <span class="category-icon"><?php echo $cat['icon']; ?></span>
                                    <span class="category-name"><?php echo htmlspecialchars($cat['category_name']); ?></span>
                                </div>
                                <div class="category-amount">
                                    <?php echo format_currency($cat['total']); ?>
                                </div>
                                <div class="category-bar">
                                    <div class="bar-fill" style="width: <?php echo ($cat['total'] / $max_amount) * 100; ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>No expenses recorded this month.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>