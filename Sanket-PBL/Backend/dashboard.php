<?php
session_start();

// If user not logged in → push back to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | ExpenseFlow</title>
  <link rel="stylesheet" href="../public/css/theme-switcher.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    :root {
      --primary: #6366f1;
      --primary-dark: #4f46e5;
      --secondary: #8b5cf6;
      --accent: #ec4899;
      --success: #10b981;
      --warning: #f59e0b;
      --danger: #ef4444;
      --bg-dark: #0f172a;
      --bg-darker: #020617;
      --bg-card: #1e293b;
      --bg-card-hover: #334155;
      --text-primary: #f1f5f9;
      --text-secondary: #94a3b8;
      --text-muted: #64748b;
      --border: rgba(148, 163, 184, 0.1);
      --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
      --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
      --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: var(--bg-dark);
      color: var(--text-primary);
      min-height: 100vh;
      line-height: 1.6;
    }

    /* Animated background */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle at 20% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),
                  radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.1) 0%, transparent 50%);
      z-index: -1;
      animation: gradientShift 15s ease infinite;
    }

    @keyframes gradientShift {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.7; }
    }

    /* Navbar */
    nav {
      position: sticky;
      top: 0;
      background: rgba(15, 23, 42, 0.8);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
      padding: 1rem 2rem;
      z-index: 100;
    }

    .nav-container {
      max-width: 1400px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .nav-brand {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-size: 1.25rem;
      font-weight: 700;
    }

    .nav-brand svg {
      width: 32px;
      height: 32px;
    }

    .nav-menu {
      display: flex;
      align-items: center;
      gap: 2rem;
      list-style: none;
    }

    .nav-menu li {
      color: var(--text-secondary);
      cursor: pointer;
      font-weight: 500;
      transition: color 0.3s ease;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .nav-menu li:hover {
      color: var(--text-primary);
    }

    .user-badge {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.5rem 1rem;
      background: rgba(99, 102, 241, 0.1);
      border: 1px solid rgba(99, 102, 241, 0.2);
      border-radius: 50px;
      font-weight: 500;
    }

    .user-avatar {
      width: 32px;
      height: 32px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 0.875rem;
    }

    /* Dashboard */
    .dashboard {
      max-width: 1400px;
      margin: 0 auto;
      padding: 2rem;
    }

    .dashboard-header {
      margin-bottom: 2rem;
    }

    .dashboard-header h1 {
      font-size: 2rem;
      font-weight: 800;
      margin-bottom: 0.5rem;
      letter-spacing: -0.02em;
    }

    .dashboard-header p {
      color: var(--text-secondary);
      font-size: 1rem;
    }

    /* Summary Cards */
    .summary {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 1.5rem;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .card:hover {
      transform: translateY(-4px);
      border-color: var(--primary);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
    }

    .card:hover::before {
      opacity: 1;
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1rem;
    }

    .card-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .card-icon.income {
      background: rgba(16, 185, 129, 0.1);
    }

    .card-icon.expense {
      background: rgba(239, 68, 68, 0.1);
    }

    .card-icon.balance {
      background: rgba(99, 102, 241, 0.1);
    }

    .card h2 {
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--text-secondary);
      text-transform: uppercase;
      letter-spacing: 0.05em;
      margin-bottom: 0.5rem;
    }

    .card p {
      font-size: 2rem;
      font-weight: 700;
      color: var(--text-primary);
    }

    .card-trend {
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      font-size: 0.875rem;
      margin-top: 0.5rem;
      padding: 0.25rem 0.5rem;
      border-radius: 6px;
    }

    .card-trend.up {
      color: var(--success);
      background: rgba(16, 185, 129, 0.1);
    }

    .card-trend.down {
      color: var(--danger);
      background: rgba(239, 68, 68, 0.1);
    }

    /* Filter Section */
    .filter-section {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 2rem;
      flex-wrap: wrap;
    }

    .filter-section label {
      font-weight: 500;
      color: var(--text-secondary);
    }

    .filter-section select {
      padding: 0.625rem 1rem;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text-primary);
      font-size: 0.95rem;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .filter-section select:hover {
      border-color: var(--primary);
    }

    .filter-section select:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    /* Transactions */
    .transactions {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 1.5rem;
      margin-bottom: 2rem;
    }

    .transactions h2 {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      color: var(--text-primary);
    }

    .table-container {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      text-align: left;
      padding: 0.75rem;
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--text-secondary);
      text-transform: uppercase;
      letter-spacing: 0.05em;
      border-bottom: 1px solid var(--border);
    }

    td {
      padding: 1rem 0.75rem;
      border-bottom: 1px solid var(--border);
    }

    tr:last-child td {
      border-bottom: none;
    }

    tr:hover {
      background: rgba(99, 102, 241, 0.05);
    }

    .type-badge {
      display: inline-flex;
      align-items: center;
      padding: 0.25rem 0.75rem;
      border-radius: 50px;
      font-size: 0.875rem;
      font-weight: 500;
    }

    .type-badge.income {
      background: rgba(16, 185, 129, 0.1);
      color: var(--success);
    }

    .type-badge.expense {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }

    .action-btns {
      display: flex;
      gap: 0.5rem;
    }

    .delete-btn {
      padding: 0.5rem 1rem;
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.2);
      border-radius: 8px;
      color: var(--danger);
      font-size: 0.875rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .delete-btn:hover {
      background: var(--danger);
      color: white;
      transform: translateY(-2px);
    }

    /* Charts */
    .charts-section {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .chart-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 1.5rem;
    }

    .chart-card h2 {
      font-size: 1.125rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      color: var(--text-primary);
    }

    /* Floating Add Button */
    .add-btn {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      width: 64px;
      height: 64px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
      border: none;
      border-radius: 50%;
      font-size: 2rem;
      cursor: pointer;
      box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 50;
    }

    .add-btn:hover {
      transform: scale(1.1) rotate(90deg);
      box-shadow: 0 12px 32px rgba(99, 102, 241, 0.5);
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
      color: var(--text-secondary);
    }

    .empty-state svg {
      width: 64px;
      height: 64px;
      margin-bottom: 1rem;
      opacity: 0.5;
    }

    /* Toast Notification */
    .toast {
      position: fixed;
      top: -100px;
      left: 50%;
      transform: translateX(-50%);
      background: linear-gradient(135deg, var(--success), #059669);
      color: white;
      padding: 1rem 1.5rem;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-weight: 600;
      z-index: 1000;
      transition: top 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .toast.show {
      top: 2rem;
    }

    .toast svg {
      flex-shrink: 0;
    }

    /* Responsive Design */
    
    /* Tablet Landscape */
    @media (max-width: 1024px) {
      .dashboard {
        padding: 1.5rem;
      }

      .summary {
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      }

      .charts-section {
        grid-template-columns: 1fr;
      }
    }

    /* Tablet Portrait */
    @media (max-width: 768px) {
      /* Navbar */
      nav {
        padding: 0.875rem 1rem;
      }

      .nav-container {
        flex-wrap: wrap;
        gap: 0.75rem;
      }

      .nav-brand {
        font-size: 1.125rem;
      }

      .nav-brand svg {
        width: 28px;
        height: 28px;
      }

      .nav-menu {
        gap: 0.75rem;
        font-size: 0.875rem;
      }

      .nav-menu li span {
        display: none;
      }

      .nav-menu li svg {
        width: 18px;
        height: 18px;
      }

      .user-badge {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
      }

      .user-avatar {
        width: 28px;
        height: 28px;
        font-size: 0.8125rem;
      }

      /* Dashboard */
      .dashboard {
        padding: 1rem;
      }

      .dashboard-header {
        margin-bottom: 1.5rem;
      }

      .dashboard-header h1 {
        font-size: 1.5rem;
      }

      .dashboard-header p {
        font-size: 0.9375rem;
      }

      /* Summary Cards */
      .summary {
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      .card {
        padding: 1.25rem;
      }

      .card h2 {
        font-size: 0.8125rem;
      }

      .card p {
        font-size: 1.75rem;
      }

      .card-icon {
        width: 40px;
        height: 40px;
        font-size: 1.25rem;
      }

      /* Filter */
      .filter-section {
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
      }

      .filter-section label {
        font-size: 0.875rem;
      }

      .filter-section select {
        padding: 0.5rem 0.875rem;
        font-size: 0.875rem;
      }

      /* Transactions */
      .transactions {
        padding: 1.25rem;
        margin-bottom: 1.5rem;
      }

      .transactions h2 {
        font-size: 1.125rem;
        margin-bottom: 1rem;
      }

      .table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }

      table {
        min-width: 600px;
        font-size: 0.875rem;
      }

      th {
        padding: 0.625rem 0.5rem;
        font-size: 0.8125rem;
      }

      td {
        padding: 0.875rem 0.5rem;
      }

      .type-badge {
        font-size: 0.8125rem;
        padding: 0.1875rem 0.625rem;
      }

      .delete-btn {
        padding: 0.375rem 0.75rem;
        font-size: 0.8125rem;
      }

      /* Charts */
      .charts-section {
        gap: 1rem;
        margin-bottom: 1.5rem;
      }

      .chart-card {
        padding: 1.25rem;
      }

      .chart-card h2 {
        font-size: 1rem;
        margin-bottom: 1rem;
      }

      /* Add Button */
      .add-btn {
        width: 56px;
        height: 56px;
        font-size: 1.75rem;
        bottom: 1.5rem;
        right: 1.5rem;
      }

      /* Toast */
      .toast {
        left: 1rem;
        right: 1rem;
        transform: none;
        padding: 0.875rem 1.25rem;
        font-size: 0.9375rem;
      }

      .toast.show {
        top: 1rem;
      }

      .toast svg {
        width: 18px;
        height: 18px;
      }

      /* Empty State */
      .empty-state {
        padding: 2rem 1rem;
      }

      .empty-state svg {
        width: 48px;
        height: 48px;
      }

      .empty-state p {
        font-size: 0.9375rem;
      }
    }

    /* Mobile */
    @media (max-width: 480px) {
      /* Navbar */
      nav {
        padding: 0.75rem 0.875rem;
      }

      .nav-brand {
        font-size: 1rem;
      }

      .nav-brand svg {
        width: 24px;
        height: 24px;
      }

      .nav-menu {
        gap: 0.5rem;
      }

      .user-badge span {
        display: none;
      }

      .user-avatar {
        width: 32px;
        height: 32px;
      }

      /* Dashboard */
      .dashboard {
        padding: 0.875rem;
      }

      .dashboard-header h1 {
        font-size: 1.25rem;
      }

      .dashboard-header p {
        font-size: 0.875rem;
      }

      /* Cards */
      .card {
        padding: 1rem;
      }

      .card h2 {
        font-size: 0.75rem;
      }

      .card p {
        font-size: 1.5rem;
      }

      .card-icon {
        width: 36px;
        height: 36px;
        font-size: 1.125rem;
      }

      /* Transactions */
      .transactions {
        padding: 1rem;
      }

      .transactions h2 {
        font-size: 1rem;
      }

      table {
        font-size: 0.8125rem;
      }

      th, td {
        padding: 0.5rem 0.375rem;
      }

      /* Charts */
      .chart-card {
        padding: 1rem;
      }

      .chart-card h2 {
        font-size: 0.9375rem;
      }

      /* Add Button */
      .add-btn {
        width: 52px;
        height: 52px;
        font-size: 1.5rem;
        bottom: 1rem;
        right: 1rem;
      }

      /* Toast */
      .toast {
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
      }
    }

    /* Extra Small Mobile */
    @media (max-width: 360px) {
      .dashboard-header h1 {
        font-size: 1.125rem;
      }

      .card p {
        font-size: 1.375rem;
      }

      .add-btn {
        width: 48px;
        height: 48px;
        font-size: 1.375rem;
      }
    }

    /* Landscape Mode */
    @media (max-height: 600px) and (orientation: landscape) {
      .dashboard {
        padding: 1rem;
      }

      .dashboard-header {
        margin-bottom: 1rem;
      }

      .summary {
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
      }

      .card {
        padding: 0.875rem;
      }

      .add-btn {
        width: 48px;
        height: 48px;
        bottom: 1rem;
        right: 1rem;
      }
    }
  </style>
</head>

<body>
  <nav>
    <div class="nav-container">
      <div class="nav-brand">
        <svg viewBox="0 0 32 32" fill="none">
          <rect width="32" height="32" rx="8" fill="url(#gradient)"/>
          <path d="M16 8L20 16L16 24L12 16L16 8Z" fill="white" opacity="0.9"/>
          <defs>
            <linearGradient id="gradient" x1="0" y1="0" x2="32" y2="32">
              <stop offset="0%" stop-color="#6366f1"/>
              <stop offset="100%" stop-color="#8b5cf6"/>
            </linearGradient>
          </defs>
        </svg>
        <span>ExpenseFlow</span>
      </div>
      <ul class="nav-menu">
        <li>
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="14" height="14" rx="2"/>
            <path d="M3 8H17M8 3V8" stroke-linecap="round"/>
          </svg>
          <span>Dashboard</span>
        </li>
        <li onclick="window.location.href='logout.php'">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M13 3H16C17.1 3 18 3.9 18 5V15C18 16.1 17.1 17 16 17H13M8 13L12 9L8 5M12 9H2" stroke-linecap="round"/>
          </svg>
          <span>Logout</span>
        </li>
        <li class="user-badge">
          <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
          <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Success Toast Notification -->
  <div id="successToast" class="toast">
    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
      <circle cx="10" cy="10" r="8"/>
      <path d="M6 10L9 13L14 7" stroke-linecap="round"/>
    </svg>
    <span>Transaction added successfully!</span>
  </div>

  <section class="dashboard">
    <div class="dashboard-header">
      <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h1>
      <p>Here's your financial overview</p>
    </div>

    <div class="summary">
      <div class="card">
        <div class="card-header">
          <div>
            <h2>Total Income</h2>
            <p id="totalIncome">₹0</p>
          </div>
          <div class="card-icon income">💰</div>
        </div>
      </div>
      <div class="card">
        <div class="card-header">
          <div>
            <h2>Total Expense</h2>
            <p id="totalExpense">₹0</p>
          </div>
          <div class="card-icon expense">💸</div>
        </div>
      </div>
      <div class="card">
        <div class="card-header">
          <div>
            <h2>Balance</h2>
            <p id="balance">₹0</p>
          </div>
          <div class="card-icon balance">💵</div>
        </div>
      </div>
    </div>

    <div class="filter-section">
      <label>Filter by Month:</label>
      <select id="filterMonth">
        <option value="All">All Months</option>
      </select>
    </div>

    <div class="transactions">
      <h2>Recent Transactions</h2>
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Date</th>
              <th>Type</th>
              <th>Category</th>
              <th>Description</th>
              <th>Amount</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="transactionTable">
            <tr>
              <td colspan="6">
                <div class="empty-state">
                  <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="32" cy="32" r="28"/>
                    <path d="M32 20V32L40 40" stroke-linecap="round"/>
                  </svg>
                  <p>Loading transactions...</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="charts-section">
      <div class="chart-card">
        <h2>Category-wise Expense</h2>
        <canvas id="expenseChart"></canvas>
      </div>
      <div class="chart-card">
        <h2>Income vs Expense</h2>
        <canvas id="pieChart"></canvas>
      </div>
    </div>
  </section>

  <button class="add-btn" onclick="window.location.href='../public/add-expense.html'" title="Add Transaction">+</button>

  <script>
    let transactions = [];
    const transactionTable = document.getElementById('transactionTable');
    const totalIncomeEl = document.getElementById('totalIncome');
    const totalExpenseEl = document.getElementById('totalExpense');
    const balanceEl = document.getElementById('balance');
    const filterMonth = document.getElementById('filterMonth');

    // Fetch transactions
    async function fetchTransactions(month = 'All') {
      try {
        const response = await fetch(`get-transactions.php?month=${month}`);
        const data = await response.json();
        if (data.success) {
          transactions = data.transactions;
          renderDashboard();
        }
      } catch (error) {
        console.error('Error fetching transactions:', error);
        transactionTable.innerHTML = '<tr><td colspan="6"><div class="empty-state"><p>Error loading transactions</p></div></td></tr>';
      }
    }

    // Populate month filter
    function populateMonthFilter() {
      const months = [...new Set(transactions.map(t => t.date.substring(0, 7)))].sort().reverse();
      filterMonth.innerHTML = `<option value="All">All Months</option>` + 
        months.map(m => `<option value="${m}">${new Date(m + '-01').toLocaleDateString('en-US', {month: 'long', year: 'numeric'})}</option>`).join('');
    }

    filterMonth.addEventListener('change', () => fetchTransactions(filterMonth.value));

    function renderDashboard() {
      let totalIncome = 0, totalExpense = 0;
      transactionTable.innerHTML = '';

      if (transactions.length === 0) {
        transactionTable.innerHTML = '<tr><td colspan="6"><div class="empty-state"><svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2"><rect x="8" y="12" width="48" height="40" rx="4"/><path d="M8 24H56M20 12V24M44 12V24"/></svg><p>No transactions yet. Start by adding one!</p></div></td></tr>';
      } else {
        transactions.forEach((t) => {
          if (t.type === 'Income') totalIncome += parseFloat(t.amount);
          else totalExpense += parseFloat(t.amount);
          
          const row = document.createElement('tr');
          row.innerHTML = `
            <td>${new Date(t.date).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})}</td>
            <td><span class="type-badge ${t.type.toLowerCase()}">${t.type}</span></td>
            <td>${t.category}</td>
            <td>${t.description || '-'}</td>
            <td style="font-weight: 600; color: ${t.type === 'Income' ? 'var(--success)' : 'var(--danger)'}">₹${parseFloat(t.amount).toFixed(2)}</td>
            <td class="action-btns">
              <button class="delete-btn" onclick="deleteTransaction(${t.id})">Delete</button>
            </td>
          `;
          transactionTable.appendChild(row);
        });
      }

      totalIncomeEl.innerText = `₹${totalIncome.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
      totalExpenseEl.innerText = `₹${totalExpense.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
      const balance = totalIncome - totalExpense;
      balanceEl.innerText = `₹${balance.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
      balanceEl.style.color = balance >= 0 ? 'var(--success)' : 'var(--danger)';

      populateMonthFilter();
      updateCharts();
    }

    // Delete transaction
    async function deleteTransaction(id) {
      if (confirm('Are you sure you want to delete this transaction?')) {
        try {
          const formData = new FormData();
          formData.append('id', id);
          const response = await fetch('delete-transaction.php', {
            method: 'POST',
            body: formData
          });
          const data = await response.json();
          if (data.success) {
            fetchTransactions(filterMonth.value);
          } else {
            alert(data.message || 'Failed to delete transaction');
          }
        } catch (error) {
          console.error('Error deleting transaction:', error);
          alert('Error deleting transaction');
        }
      }
    }

    // Charts
    let expenseChart, pieChart;
    function updateCharts() {
      const catTotals = {};
      transactions.filter(t => t.type === 'Expense').forEach(t => {
        catTotals[t.category] = (catTotals[t.category] || 0) + parseFloat(t.amount);
      });

      const categories = Object.keys(catTotals);
      const amounts = Object.values(catTotals);

      if (expenseChart) expenseChart.destroy();
      const ctx1 = document.getElementById('expenseChart').getContext('2d');
      expenseChart = new Chart(ctx1, {
        type: 'bar',
        data: {
          labels: categories,
          datasets: [{
            label: 'Expenses',
            data: amounts,
            backgroundColor: 'rgba(99, 102, 241, 0.8)',
            borderRadius: 8,
            borderSkipped: false,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: 'rgba(30, 41, 59, 0.95)',
              padding: 12,
              borderColor: 'rgba(148, 163, 184, 0.1)',
              borderWidth: 1,
              titleColor: '#f1f5f9',
              bodyColor: '#94a3b8',
              displayColors: false,
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              grid: { color: 'rgba(148, 163, 184, 0.1)' },
              ticks: { color: '#94a3b8' }
            },
            x: {
              grid: { display: false },
              ticks: { color: '#94a3b8' }
            }
          }
        }
      });

      const incomeTotal = transactions.filter(t => t.type === 'Income').reduce((a, b) => a + parseFloat(b.amount), 0);
      const expenseTotal = transactions.filter(t => t.type === 'Expense').reduce((a, b) => a + parseFloat(b.amount), 0);

      if (pieChart) pieChart.destroy();
      const ctx2 = document.getElementById('pieChart').getContext('2d');
      pieChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
          labels: ['Income', 'Expense'],
          datasets: [{
            data: [incomeTotal, expenseTotal],
            backgroundColor: ['rgba(16, 185, 129, 0.8)', 'rgba(239, 68, 68, 0.8)'],
            borderWidth: 0,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: {
              position: 'bottom',
              labels: { color: '#94a3b8', padding: 20, font: { size: 13 } }
            },
            tooltip: {
              backgroundColor: 'rgba(30, 41, 59, 0.95)',
              padding: 12,
              borderColor: 'rgba(148, 163, 184, 0.1)',
              borderWidth: 1,
              titleColor: '#f1f5f9',
              bodyColor: '#94a3b8',
            }
          }
        }
      });
    }

    // Initial load
    fetchTransactions();

    // Show success toast if redirected from add-expense
    window.addEventListener('DOMContentLoaded', () => {
      const urlParams = new URLSearchParams(window.location.search);
      const fromAdd = document.referrer.includes('add-expense.html');
      
      if (fromAdd || urlParams.get('success') === 'true') {
        showSuccessToast();
        // Clean URL without reloading
        if (urlParams.get('success')) {
          window.history.replaceState({}, document.title, window.location.pathname);
        }
      }
    });

    function showSuccessToast() {
      const toast = document.getElementById('successToast');
      toast.classList.add('show');
      setTimeout(() => {
        toast.classList.remove('show');
      }, 3000);
    }
  </script>

  <!-- Theme Switcher -->
  <script src="../public/js/theme-switcher.js"></script>
</body>
</html>
