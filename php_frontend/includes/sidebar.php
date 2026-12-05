
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <div class="sidebar-brand">
        <h2>FraudGuard <span>AI</span></h2>
        <p>Intelligent Fraud Detection</p>
    </div>

    <nav class="sidebar-nav">

        <p class="nav-section-title">MAIN MENU</p>

        <a href="index.php"
           class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
            <span>▦</span>
            <span>Overview</span>
        </a>

        <a href="predict.php"
           class="nav-link <?php echo ($current_page == 'predict.php') ? 'active' : ''; ?>">
            <span>⌕</span>
            <span>Transaction Detection</span>
        </a>

        <a href="transactions.php"
           class="nav-link <?php echo ($current_page == 'transactions.php') ? 'active' : ''; ?>">
            <span>▤</span>
            <span>Transaction History</span>
        </a>

        <p class="nav-section-title">SECURITY TOOLS</p>

        <a href="password_protection.php"
           class="nav-link <?php echo ($current_page == 'password_protection.php') ? 'active' : ''; ?>">
            <span>⌑</span>
            <span>Password Protection</span>
        </a>

        <a href="login_monitoring.php"
           class="nav-link <?php echo ($current_page == 'login_monitoring.php') ? 'active' : ''; ?>">
            <span>◉</span>
            <span>Login Monitoring</span>
        </a>

        <a href="ai_agent.php"
           class="nav-link <?php echo ($current_page == 'ai_agent.php') ? 'active' : ''; ?>">
            <span>✧</span>
            <span>AI Security Agent</span>
        </a>

        <p class="nav-section-title">ANALYSIS</p>

        <a href="model_summary.php"
           class="nav-link <?php echo ($current_page == 'model_summary.php') ? 'active' : ''; ?>">
            <span>▥</span>
            <span>Model Summary</span>
        </a>

        <a href="reports.php"
           class="nav-link <?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">
            <span>▧</span>
            <span>Reports & Analytics</span>
        </a>

        <p class="nav-section-title">PREFERENCES</p>

        <a href="settings.php"
           class="nav-link <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
            <span>⚙</span>
            <span>Settings</span>
        </a>

    </nav>

    <div class="sidebar-footer">
        <p>FraudGuard AI</p>
        <small>ML-Based Fraud Detection System</small>
    </div>

</aside>

<main class="main-content">
