<?php
// about.php - About Page
require_once 'config.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Expense Tracker</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .about-hero {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
            color: white;
            padding: 4rem 2rem;
            text-align: center;
            border-radius: var(--radius-xl);
            margin-bottom: 3rem;
        }

        .about-hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .about-hero p {
            font-size: 1.3rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }

        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .info-card {
            background: var(--bg-secondary);
            padding: 2rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
        }

        .info-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-card p, .info-card ul {
            color: var(--text-secondary);
            line-height: 1.8;
        }

        .info-card ul {
            list-style: none;
            padding-left: 0;
        }

        .info-card li {
            padding: 0.5rem 0;
            padding-left: 1.5rem;
            position: relative;
        }

        .info-card li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--success-color);
            font-weight: bold;
        }

        .tech-stack {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .tech-item {
            background: var(--bg-tertiary);
            padding: 1.5rem;
            border-radius: var(--radius-md);
            text-align: center;
            transition: var(--transition);
        }

        .tech-item:hover {
            transform: translateY(-5px);
            background: var(--primary-color);
            color: white;
        }

        .tech-item h4 {
            margin-top: 0.5rem;
            font-size: 1.1rem;
        }

        .objectives-list {
            background: var(--bg-secondary);
            padding: 2rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            margin-bottom: 2rem;
        }

        .objectives-list h3 {
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .objective-item {
            padding: 1rem;
            margin: 1rem 0;
            background: var(--bg-tertiary);
            border-radius: var(--radius-md);
            border-left: 3px solid var(--primary-color);
        }

        .objective-item h4 {
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .objective-item p {
            color: var(--text-secondary);
        }
    </style>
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
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="view_transactions.php" class="nav-link">Transactions</a>
                <a href="reports.php" class="nav-link">Reports</a>
                <a href="about.php" class="nav-link active">About</a>
            </div>
            
            <div class="nav-right">
<button class="theme-toggle" id="theme-toggle-btn" title="Toggle Dark Mode">🌙</button>                <div class="user-menu">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <!-- Hero Section -->
        <div class="about-hero">
            <h1>💰 About Expense Tracker System</h1>
            <p>A comprehensive web-based solution for managing personal finances efficiently</p>
        </div>

        <!-- Overview -->
        <div class="about-grid">
            <div class="info-card">
                <h3>🎯 Purpose</h3>
                <p>The Expense Tracker System is designed to help individuals track and manage their daily expenses efficiently. It addresses the common problem of losing track of small day-to-day spending by providing a simple, accessible, and user-friendly web-based solution.</p>
            </div>

            <div class="info-card">
                <h3>⚡ Problem Statement</h3>
                <p>Manual expense tracking using notebooks or spreadsheets is time-consuming and error-prone. Existing apps are often too complex for basic needs, and people frequently forget to log small expenses. This system provides a simple solution that works on any device.</p>
            </div>

            <div class="info-card">
                <h3>✨ Benefits</h3>
                <ul>
                    <li>Improved budgeting skills</li>
                    <li>Enhanced financial awareness</li>
                    <li>Encourages regular savings</li>
                    <li>Helps control unnecessary spending</li>
                    <li>Accessible from anywhere</li>
                    <li>Secure data storage</li>
                </ul>
            </div>
        </div>

        <!-- Objectives -->
        <div class="objectives-list">
            <h3>🎯 Project Objectives</h3>
            
            <div class="objective-item">
                <h4>Simplify Daily Expense Management</h4>
                <p>Provide an intuitive interface that makes recording expenses quick and effortless, encouraging regular use.</p>
            </div>

            <div class="objective-item">
                <h4>Promote Financial Awareness</h4>
                <p>Help users understand their spending patterns through detailed reports and category-wise breakdowns.</p>
            </div>

            <div class="objective-item">
                <h4>Encourage Savings & Discipline</h4>
                <p>Enable users to track their income and expenses to identify areas where they can save money.</p>
            </div>

            <div class="objective-item">
                <h4>Ensure Accessibility & Ease of Use</h4>
                <p>Create a responsive design that works seamlessly across all devices without requiring technical expertise.</p>
            </div>
        </div>

        <!-- Technology Stack -->
        <div class="card">
            <div class="card-header">
                <h2>🛠️ Technology Stack</h2>
            </div>
            <div class="tech-stack">
                <div class="tech-item">
                    <div style="font-size: 3rem;">🌐</div>
                    <h4>HTML5</h4>
                    <p>Structure of web pages</p>
                </div>
                <div class="tech-item">
                    <div style="font-size: 3rem;">🎨</div>
                    <h4>CSS3</h4>
                    <p>Styling and layout design</p>
                </div>
                <div class="tech-item">
                    <div style="font-size: 3rem;">⚡</div>
                    <h4>JavaScript</h4>
                    <p>Interactive elements</p>
                </div>
                <div class="tech-item">
                    <div style="font-size: 3rem;">🐘</div>
                    <h4>PHP</h4>
                    <p>Server-side logic</p>
                </div>
                <div class="tech-item">
                    <div style="font-size: 3rem;">🗄️</div>
                    <h4>MySQL</h4>
                    <p>Database management</p>
                </div>
            </div>
        </div>

        <!-- Core Features -->
        <div class="card">
            <div class="card-header">
                <h2>✨ Core Features</h2>
            </div>
            <div class="about-grid">
                <div class="info-card">
                    <h3>📊 Expense Entry</h3>
                    <p>Quickly add expenses with category, amount, date, and optional notes. Support for multiple expense categories.</p>
                </div>

                <div class="info-card">
                    <h3>💵 Income Tracking</h3>
                    <p>Record income from various sources including salary, business, investments, and other sources.</p>
                </div>

                <div class="info-card">
                    <h3>📈 Reports & Analytics</h3>
                    <p>Generate monthly and yearly reports with interactive charts showing spending patterns and trends.</p>
                </div>

                <div class="info-card">
                    <h3>🔍 Transaction Management</h3>
                    <p>View, search, filter, and delete transactions with powerful filtering options.</p>
                </div>

                <div class="info-card">
                    <h3>🌙 Dark Mode</h3>
                    <p>Toggle between light and dark themes for comfortable viewing in any environment.</p>
                </div>

                <div class="info-card">
                    <h3>📱 Responsive Design</h3>
                    <p>Fully responsive interface that works seamlessly on desktop, tablet, and mobile devices.</p>
                </div>
            </div>
        </div>

        <!-- Future Scope -->
        <div class="card">
            <div class="card-header">
                <h2>🚀 Future Enhancements</h2>
            </div>
            <div class="about-grid">
                <div class="info-card">
                    <h3>📱 Mobile App Version</h3>
                    <p>Native Android and iOS applications for on-the-go expense tracking with offline support.</p>
                </div>

                <div class="info-card">
                    <h3>🤖 AI-Based Suggestions</h3>
                    <p>Intelligent spending recommendations and budget optimization using machine learning algorithms.</p>
                </div>

                <div class="info-card">
                    <h3>☁️ Cloud Storage & Sync</h3>
                    <p>Multi-device synchronization with secure cloud backup and restore functionality.</p>
                </div>

                <div class="info-card">
                    <h3>👥 Multi-User Accounts</h3>
                    <p>Support for family or small business use with shared expense tracking and collaborative features.</p>
                </div>

                <div class="info-card">
                    <h3>🔔 Smart Reminders</h3>
                    <p>Automated reminders for regular expense entry and upcoming bill payments.</p>
                </div>

                <div class="info-card">
                    <h3>💳 Bank Integration</h3>
                    <p>Direct integration with bank accounts for automatic transaction imports and reconciliation.</p>
                </div>
            </div>
        </div>

        <!-- Conclusion -->
        <div class="about-hero" style="margin-top: 3rem;">
            <h2 style="font-size: 2rem; margin-bottom: 1rem;">💡 Conclusion</h2>
            <p>
                The Expense Tracker System provides a simple and effective solution for tracking personal expenses. 
                It encourages financial discipline by making users aware of their spending habits, saves time compared 
                to manual record-keeping, and offers a user-friendly interface suitable for non-technical users.
            </p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>