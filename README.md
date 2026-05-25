# 💰 Smart Expense Tracker with AI Financial Advisor

![Live Status](https://img.shields.io/badge/Status-Live-brightgreen)
![Tech Stack](https://img.shields.io/badge/Tech_Stack-PHP_|_MySQL_|_JS-blue)
![AI Integration](https://img.shields.io/badge/AI-Google_Gemini-orange)
![License](https://img.shields.io/badge/License-Educational-lightgrey)
![Version](https://img.shields.io/badge/Version-2.0.0-purple)

A full-stack web application designed to help users manage their daily finances, track expenses and income, and receive personalized financial guidance through an integrated AI chatbot — built as a Minor Project for BCA 3rd Semester.

**Developer:** Aman Sharma (K26059)
**Institution:** School of Computer Applications & Technology
**Project Type:** Minor Project (BCA 3rd Semester)

🔗 **Live Demo:** [https://my-expense-tracker.lovestoblog.com](https://my-expense-tracker.lovestoblog.com)

> ⚠️ **Note:** The live demo is hosted on a free testing domain. Your browser may show a security warning. Click **Details → Continue to unsafe site** to access the project.

---

## 📋 Table of Contents

1. [What's New in v2.0](#whats-new-in-v20)
2. [Features](#features)
3. [Technology Stack](#technology-stack)
4. [System Requirements](#system-requirements)
5. [Installation Guide](#installation-guide)
6. [Project Structure](#project-structure)
7. [Database Schema](#database-schema)
8. [Usage Instructions](#usage-instructions)
9. [Future Enhancements](#future-enhancements)
10. [Troubleshooting](#troubleshooting)
11. [Credits](#credits)

---

## 🆕 What's New in v2.0

This version is a major upgrade over the original v1.0 submission, featuring:

| Feature | v1.0 | v2.0 |
|---|---|---|
| AI Financial Advisor | ❌ | ✅ Google Gemini |
| Excel / CSV Export | ❌ | ✅ One-click export |
| Live Hosted Demo | ❌ | ✅ Live URL |
| Dark / Light Mode | ✅ | ✅ Improved with localStorage |
| Password Policy | Basic | Strict validation |
| Dashboard Analytics | Basic | Enhanced summary cards |

---

## ✨ Features

### 🤖 AI Financial Advisor *(New)*
- Integrated **Google Gemini API** (`gemini-flash-latest`) for real-time, personalized financial advice directly on the dashboard.
- Client-side API integration to bypass free-hosting server restrictions.
- Ask questions about your spending habits, savings goals, and budgeting.

### 🔐 User Authentication
- Secure registration with **strict password policy** enforcement.
- Login/logout with PHP session management.
- Password hashing using **bcrypt**.
- Prepared statements for SQL injection prevention.

### 💸 Expense & Income Management
- Add, view, and delete expense and income records.
- Categorized tracking: Food, Transport, Bills, Salary, Business, and more.
- Date-wise recording with optional description/notes.
- Search and filter transactions by type, month, or keyword.

### 📊 Dashboard & Analytics
- Real-time financial overview with **smart summary cards**.
- Monthly income/expense summaries and balance calculation.
- Recent transactions list.
- Category-wise spending breakdown.

### 📈 Reports & Charts
- Monthly and yearly financial reports.
- Interactive charts powered by **Chart.js**.
- Category-wise expense and income source analysis.

### 📤 Excel / CSV Export *(New)*
- One-click export of your entire transaction history.
- Data is properly formatted for **Microsoft Excel**.
- Useful for offline analysis and record-keeping.

### 🌙 Dark & Light Mode
- Seamless theme switching with persistent preference via **localStorage**.
- Full functionality in both themes.
- Toggle using the moon (🌙) / sun (☀️) icon in the top-right corner.

### 🇮🇳 Indian Context
- Currency displayed in **Indian Rupees (₹)**.
- Locally relevant expense and income categories.
- Indian date format support.

### UX Extras
- Responsive design (mobile, tablet, desktop).
- Smooth animations and transitions.
- Auto-hiding alerts, form validation, scroll-to-top button.

---

## 🛠️ Technology Stack

### Frontend
- **HTML5**, **CSS3** — Responsive layout with CSS Variables, Flexbox & Grid.
- **Vanilla JavaScript (ES6+)** — DOM manipulation, event handling, localStorage for theme persistence.

### Backend
- **PHP 7.4+** — Server-side logic, session management, input sanitization.
- **MySQLi** — Database operations with prepared statements.

### Database
- **MySQL 5.7+** — Relational schema with foreign keys and indexed queries.

### AI Integration
- **Google Gemini API** (`gemini-flash-latest`) — Client-side financial advisor chatbot.

### Libraries & Tools
- **Chart.js** — Data visualization.
- **XAMPP** — Local development environment (Apache + MySQL + PHP).
- **VS Code** — Code editor.

---

## 💻 System Requirements

### Minimum
- **OS:** Windows 10/11, macOS, or Linux.
- **RAM:** 4 GB (8 GB recommended).
- **Storage:** 500 MB free space.
- **Browser:** Chrome 90+, Firefox 88+, Safari 14+, Edge 90+.

### Software
- **XAMPP 8.0+** (Apache, MySQL, PHP bundled).
- Any modern web browser.
- A text editor (VS Code recommended).

---

## 📦 Installation Guide

### Step 1 — Install XAMPP

1. Download XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org).
2. Install with default settings.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.

### Step 2 — Set Up the Database

1. Go to `http://localhost/phpmyadmin` in your browser.
2. Click **New** in the left sidebar.
3. Enter the database name as `expense_tracker` and click **Create**.
4. Select the `expense_tracker` database.
5. Click the **Import** tab, choose `database.sql`, and click **Go**.

> **Alternatively:** Click the **SQL** tab, paste the contents of `database.sql`, and click **Go**.

### Step 3 — Set Up Project Files

Navigate to your XAMPP `htdocs` directory:

| OS | Path |
|---|---|
| Windows | `C:\xampp\htdocs\` |
| macOS | `/Applications/XAMPP/htdocs/` |
| Linux | `/opt/lampp/htdocs/` |

Create a folder named `expense_tracker` and copy all project files into it:

```
expense_tracker/
├── config.php
├── register.php
├── login.php
├── dashboard.php
├── add_expense.php
├── add_income.php
├── view_transactions.php
├── reports.php
├── logout.php
├── export.php          ← New in v2.0
├── styles.css
├── script.js
├── database.sql
└── README.md
```

### Step 4 — Configure Database Connection

Open `config.php` and verify:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // Update if you set a MySQL password
define('DB_NAME', 'expense_tracker');
```

### Step 5 — Configure Gemini API Key *(New)*

The AI Financial Advisor uses the **Google Gemini API** on the client side.

1. Get your free API key at [https://aistudio.google.com/app/apikey](https://aistudio.google.com/app/apikey).
2. Open `dashboard.php` (or the relevant JS file) and replace the placeholder:

```javascript
const GEMINI_API_KEY = "YOUR_API_KEY_HERE";
```

> This is a client-side integration. For production, move API calls server-side to protect your key.

### Step 6 — Launch

1. Ensure Apache and MySQL are running in XAMPP.
2. Open your browser and go to:

```
http://localhost/expense_tracker/register.php
```

3. Create your account and start tracking!

---

## 📁 Project Structure

```
expense_tracker/
│
├── database.sql              # Database schema and seed data
├── config.php                # DB config, session handling, helpers
├── register.php              # User registration with password policy
├── login.php                 # Authentication and session creation
├── dashboard.php             # Main dashboard + AI Financial Advisor
├── add_expense.php           # Add new expense
├── add_income.php            # Add new income
├── view_transactions.php     # All transactions with search/filter
├── reports.php               # Financial reports and charts
├── export.php                # Excel/CSV export (New in v2.0)
├── logout.php                # Session destroy and logout
├── styles.css                # Full responsive stylesheet + dark mode
├── script.js                 # Dark mode, animations, Gemini API calls
└── README.md                 # Project documentation
```

---

## 🗄️ Database Schema

### `users`
| Column | Type | Notes |
|---|---|---|
| user_id | INT | PRIMARY KEY, AUTO_INCREMENT |
| full_name | VARCHAR(100) | |
| email | VARCHAR(100) | UNIQUE |
| password | VARCHAR(255) | bcrypt hashed |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### `categories`
| Column | Type | Notes |
|---|---|---|
| category_id | INT | PRIMARY KEY |
| user_id | INT | FOREIGN KEY → users |
| category_name | VARCHAR(50) | |
| category_type | ENUM | `'expense'` or `'income'` |
| icon | VARCHAR(50) | Emoji/icon class |
| created_at | TIMESTAMP | |

### `expenses`
| Column | Type | Notes |
|---|---|---|
| expense_id | INT | PRIMARY KEY |
| user_id | INT | FOREIGN KEY → users |
| category_id | INT | FOREIGN KEY → categories |
| amount | DECIMAL(10,2) | |
| description | TEXT | Optional |
| expense_date | DATE | |
| created_at | TIMESTAMP | |

### `income`
| Column | Type | Notes |
|---|---|---|
| income_id | INT | PRIMARY KEY |
| user_id | INT | FOREIGN KEY → users |
| category_id | INT | FOREIGN KEY → categories |
| amount | DECIMAL(10,2) | |
| description | TEXT | Optional |
| income_date | DATE | |
| created_at | TIMESTAMP | |

### Relationships
- One user → many categories, expenses, incomes.
- Each transaction belongs to one category.
- Categories are user-specific.

---

## 📖 Usage Instructions

### Register & Log In
1. Visit `http://localhost/expense_tracker/register.php`.
2. Fill in your name, email, and a strong password (minimum 6 characters).
3. Log in with your credentials.

### Add Expenses / Income
1. Click **Add Expense** or **Add Income** from the dashboard.
2. Select a category, enter the amount, choose a date, and add an optional note.
3. Click the submit button to save.

### AI Financial Advisor
1. On the dashboard, locate the **AI Advisor** chat panel.
2. Type your question (e.g., *"How can I reduce my food spending?"*).
3. Receive personalized advice powered by Google Gemini.

### Export Transactions
1. Go to **Transactions** from the navigation menu.
2. Click **Export to Excel/CSV**.
3. A properly formatted file will download to your device.

### View Reports
1. Click **Reports** in the navigation menu.
2. Select a year from the dropdown.
3. Explore yearly summaries, monthly charts, and category breakdowns.

### Dark Mode
- Click 🌙 in the top-right corner to switch to dark theme.
- Click ☀️ to switch back. Your preference is saved automatically.

---

## 🚀 Future Enhancements

### Phase 1 — Short-term
- [ ] Budget setting and overspend alerts
- [ ] Custom category creation by user
- [ ] Transaction editing functionality
- [ ] Password recovery via email
- [ ] Currency conversion support

### Phase 2 — Medium-term
- [ ] Mobile application (Android/iOS)
- [ ] Cloud storage and cross-device sync
- [ ] Recurring transaction support
- [ ] Bill reminders and notifications
- [ ] Export reports to PDF

### Phase 3 — Long-term
- [ ] AI-based automated expense categorization
- [ ] Bank account integration
- [ ] Multi-user / family account support
- [ ] Investment and tax tracking
- [ ] Server-side Gemini API integration for production security

---

## 🔧 Troubleshooting

| Problem | Solution |
|---|---|
| Cannot connect to database | Verify MySQL is running in XAMPP; check `config.php` credentials |
| Blank / white screen | Enable PHP error reporting; check the XAMPP PHP error log |
| Login not working | Clear browser cache and cookies; verify session is enabled in PHP |
| Styles not loading | Check `styles.css` path; clear browser cache |
| Charts not displaying | Verify internet connection (Chart.js loads from CDN); check browser console |
| AI Advisor not responding | Confirm your Gemini API key is correct and has quota remaining |
| Export not downloading | Check that `export.php` exists; verify browser pop-up blocker settings |

For unlisted issues: open browser DevTools (F12), check the Console and Network tabs, and review the PHP error log in XAMPP.

---

## 🔒 Security Notes

- Passwords hashed with **bcrypt**.
- All DB queries use **prepared statements** to prevent SQL injection.
- Input sanitized with `htmlspecialchars()` to prevent XSS.
- **Note:** The Gemini API key in this project is currently client-side (to work with free hosting). For a production deployment, move API calls to a PHP backend to protect the key.

---

## 👨‍💻 Credits

**Developer:** Aman Sharma
**Student ID:** K26059
**Course:** BCA 3rd Semester
**Institution:** School of Computer Applications & Technology
**Academic Year:** 2024–2025

### Libraries & Services Used
- [PHP](https://www.php.net/) — Server-side scripting
- [MySQL](https://www.mysql.com/) — Database management
- [Chart.js](https://www.chartjs.org/) — Data visualization
- [Google Gemini API](https://aistudio.google.com/) — AI Financial Advisor
- [Google Fonts](https://fonts.google.com/) — Typography

### Acknowledgments
- Faculty members for project guidance
- Fellow students for testing and feedback
- Open-source documentation and communities

---

## 📄 License

This project is developed for educational purposes as part of the BCA curriculum.
All rights reserved. For academic use only — do not distribute or use commercially without permission.

---

## 📞 Contact

**Name:** Aman Sharma | **Student ID:** K26059
**Institution:** School of Computer Applications & Technology

---

🎓 **Project Title:** Smart Expense Tracker with AI Financial Advisor
**Course:** Bachelor of Computer Applications (BCA) | **Semester:** 3rd

---

*Last Updated: May 2025 | Version: 2.0.0*
