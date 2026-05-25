<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];

$current_year  = (int)date('Y');
$selected_year = isset($_GET['year']) ? (int)$_GET['year'] : $current_year;

// Constrain year to a sensible range to prevent unnecessary data exposure
if ($selected_year < 2000 || $selected_year > $current_year) {
    $selected_year = $current_year;
}

$years_query = 'SELECT DISTINCT YEAR(expense_date) as year FROM expenses WHERE user_id = ?
                UNION
                SELECT DISTINCT YEAR(income_date) as year FROM income WHERE user_id = ?
                ORDER BY year DESC';
$stmt = $conn->prepare($years_query);
$stmt->bind_param('ii', $user_id, $user_id);
$stmt->execute();
$available_years = $stmt->get_result();

$monthly_data = [];
for ($month = 1; $month <= 12; $month++) {
    $stmt = $conn->prepare('SELECT COALESCE(SUM(amount), 0) as total FROM income WHERE user_id = ? AND MONTH(income_date) = ? AND YEAR(income_date) = ?');
    $stmt->bind_param('iii', $user_id, $month, $selected_year);
    $stmt->execute();
    $income = $stmt->get_result()->fetch_assoc()['total'];

    $stmt = $conn->prepare('SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE user_id = ? AND MONTH(expense_date) = ? AND YEAR(expense_date) = ?');
    $stmt->bind_param('iii', $user_id, $month, $selected_year);
    $stmt->execute();
    $expense = $stmt->get_result()->fetch_assoc()['total'];

    $monthly_data[] = [
        'month'   => date('M', mktime(0, 0, 0, $month, 1)),
        'income'  => $income,
        'expense' => $expense,
        'balance' => $income - $expense,
    ];
}

$stmt = $conn->prepare('SELECT COALESCE(SUM(amount), 0) as total FROM income WHERE user_id = ? AND YEAR(income_date) = ?');
$stmt->bind_param('ii', $user_id, $selected_year);
$stmt->execute();
$yearly_income = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare('SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE user_id = ? AND YEAR(expense_date) = ?');
$stmt->bind_param('ii', $user_id, $selected_year);
$stmt->execute();
$yearly_expense = $stmt->get_result()->fetch_assoc()['total'];

$yearly_balance = $yearly_income - $yearly_expense;

$stmt = $conn->prepare('SELECT c.category_name, c.icon, COALESCE(SUM(e.amount), 0) as total,
                        COUNT(e.expense_id) as count
                        FROM categories c
                        LEFT JOIN expenses e ON c.category_id = e.category_id AND YEAR(e.expense_date) = ?
                        WHERE c.user_id = ? AND c.category_type = \'expense\'
                        GROUP BY c.category_id, c.category_name, c.icon
                        HAVING total > 0
                        ORDER BY total DESC');
$stmt->bind_param('ii', $selected_year, $user_id);
$stmt->execute();
$category_breakdown = $stmt->get_result();

$stmt = $conn->prepare('SELECT c.category_name, c.icon, COALESCE(SUM(i.amount), 0) as total,
                        COUNT(i.income_id) as count
                        FROM categories c
                        LEFT JOIN income i ON c.category_id = i.category_id AND YEAR(i.income_date) = ?
                        WHERE c.user_id = ? AND c.category_type = \'income\'
                        GROUP BY c.category_id, c.category_name, c.icon
                        HAVING total > 0
                        ORDER BY total DESC');
$stmt->bind_param('ii', $selected_year, $user_id);
$stmt->execute();
$income_sources = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Expense Tracker</title>
    <link rel="stylesheet" href="styles.css">
    <!-- Pin Chart.js to a specific version; generate and add integrity hash before deploying to production -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"
            crossorigin="anonymous"></script>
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
                <a href="reports.php" class="nav-link active">Reports</a>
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
            <h1>📈 Financial Reports</h1>
            <form method="GET" action="" class="year-selector">
                <select name="year" onchange="this.form.submit()">
                    <?php
                    $available_years->data_seek(0);
                    while ($year = $available_years->fetch_assoc()):
                    ?>
                        <option value="<?php echo (int)$year['year']; ?>"
                                <?php echo (int)$year['year'] === $selected_year ? 'selected' : ''; ?>>
                            <?php echo (int)$year['year']; ?>
                        </option>
                    <?php endwhile; ?>
                    <?php if ($available_years->num_rows === 0): ?>
                        <option value="<?php echo $current_year; ?>"><?php echo $current_year; ?></option>
                    <?php endif; ?>
                </select>
            </form>
        </div>

        <div class="summary-grid">
            <div class="summary-card income-card">
                <div class="card-icon">💵</div>
                <div class="card-content">
                    <h3>Total Income (<?php echo $selected_year; ?>)</h3>
                    <p class="amount"><?php echo format_currency($yearly_income); ?></p>
                </div>
            </div>
            <div class="summary-card expense-card">
                <div class="card-icon">💸</div>
                <div class="card-content">
                    <h3>Total Expenses (<?php echo $selected_year; ?>)</h3>
                    <p class="amount"><?php echo format_currency($yearly_expense); ?></p>
                </div>
            </div>
            <div class="summary-card balance-card">
                <div class="card-icon">💰</div>
                <div class="card-content">
                    <h3>Net Balance (<?php echo $selected_year; ?>)</h3>
                    <p class="amount <?php echo $yearly_balance >= 0 ? 'positive' : 'negative'; ?>">
                        <?php echo format_currency($yearly_balance); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>Monthly Overview</h2></div>
            <div class="chart-container">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <div class="reports-grid">
            <div class="card">
                <div class="card-header"><h2>Expense Breakdown</h2></div>
                <div class="category-report-list">
                    <?php if ($category_breakdown->num_rows > 0): ?>
                        <?php while ($cat = $category_breakdown->fetch_assoc()):
                            $percentage = $yearly_expense > 0 ? ($cat['total'] / $yearly_expense) * 100 : 0;
                        ?>
                            <div class="category-report-item">
                                <div class="category-info">
                                    <span class="category-icon"><?php echo $cat['icon']; ?></span>
                                    <div>
                                        <h4><?php echo htmlspecialchars($cat['category_name'], ENT_QUOTES, 'UTF-8'); ?></h4>
                                        <p><?php echo (int)$cat['count']; ?> transaction<?php echo $cat['count'] != 1 ? 's' : ''; ?></p>
                                    </div>
                                </div>
                                <div class="category-stats">
                                    <span class="percentage"><?php echo number_format($percentage, 1); ?>%</span>
                                    <span class="amount"><?php echo format_currency($cat['total']); ?></span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state"><p>No expense data for <?php echo $selected_year; ?></p></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Income Sources</h2></div>
                <div class="category-report-list">
                    <?php if ($income_sources->num_rows > 0): ?>
                        <?php while ($source = $income_sources->fetch_assoc()):
                            $percentage = $yearly_income > 0 ? ($source['total'] / $yearly_income) * 100 : 0;
                        ?>
                            <div class="category-report-item">
                                <div class="category-info">
                                    <span class="category-icon"><?php echo $source['icon']; ?></span>
                                    <div>
                                        <h4><?php echo htmlspecialchars($source['category_name'], ENT_QUOTES, 'UTF-8'); ?></h4>
                                        <p><?php echo (int)$source['count']; ?> transaction<?php echo $source['count'] != 1 ? 's' : ''; ?></p>
                                    </div>
                                </div>
                                <div class="category-stats">
                                    <span class="percentage"><?php echo number_format($percentage, 1); ?>%</span>
                                    <span class="amount"><?php echo format_currency($source['total']); ?></span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state"><p>No income data for <?php echo $selected_year; ?></p></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>Monthly Breakdown</h2></div>
            <div class="table-responsive">
                <table class="monthly-table">
                    <thead>
                        <tr>
                            <th>Month</th><th>Income</th><th>Expenses</th><th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($monthly_data as $data): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($data['month'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="positive"><?php echo format_currency($data['income']); ?></td>
                                <td class="negative"><?php echo format_currency($data['expense']); ?></td>
                                <td class="<?php echo $data['balance'] >= 0 ? 'positive' : 'negative'; ?>">
                                    <?php echo format_currency($data['balance']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td><strong>Total</strong></td>
                            <td class="positive"><strong><?php echo format_currency($yearly_income); ?></strong></td>
                            <td class="negative"><strong><?php echo format_currency($yearly_expense); ?></strong></td>
                            <td class="<?php echo $yearly_balance >= 0 ? 'positive' : 'negative'; ?>">
                                <strong><?php echo format_currency($yearly_balance); ?></strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <script>
        const monthlyData = <?php echo json_encode($monthly_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

        const ctx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: monthlyData.map(d => d.month),
                datasets: [
                    {
                        label: 'Income',
                        data: monthlyData.map(d => d.income),
                        backgroundColor: 'rgba(34, 197, 94, 0.7)',
                        borderColor: 'rgba(34, 197, 94, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Expenses',
                        data: monthlyData.map(d => d.expense),
                        backgroundColor: 'rgba(239, 68, 68, 0.7)',
                        borderColor: 'rgba(239, 68, 68, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top' } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => '₹' + value.toLocaleString('en-IN')
                        }
                    }
                }
            }
        });
    </script>

    <script src="script.js"></script>
</body>
</html>
