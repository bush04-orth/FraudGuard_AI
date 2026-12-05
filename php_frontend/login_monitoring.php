
<?php
$pageTitle = 'Login Monitoring';
$activePage = 'login_monitoring';

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<style>
.login-page {
    padding: 28px;
}

.login-hero {
    padding: 28px;
    border: 1px solid var(--border);
    border-radius: 18px;
    background: linear-gradient(120deg, rgba(57,149,255,.16), rgba(66,217,232,.06));
    margin-bottom: 25px;
}

.login-hero h1 {
    margin: 0 0 10px;
    font-size: 28px;
}

.login-hero p {
    color: var(--text-soft);
    margin: 0;
    line-height: 1.7;
}

.demo-notice {
    padding: 14px 18px;
    border: 1px solid rgba(246,185,75,.3);
    background: rgba(246,185,75,.08);
    border-radius: 12px;
    color: var(--warning);
    margin-bottom: 24px;
    font-size: 13px;
}

.login-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.login-stat {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 15px;
    padding: 21px;
}

.login-stat p {
    color: var(--text-soft);
    font-size: 13px;
    margin: 0 0 12px;
}

.login-stat h2 {
    font-size: 27px;
    margin: 0;
}

.login-stat small {
    display: block;
    margin-top: 9px;
    color: var(--muted);
}

.login-panel {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 23px;
    margin-bottom: 23px;
    overflow-x: auto;
}

.login-panel h2 {
    margin: 0 0 18px;
    font-size: 18px;
}

.login-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

.login-table th,
.login-table td {
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}

.login-table th {
    color: var(--text-soft);
    font-weight: 600;
}

.login-table td {
    color: var(--text);
}

.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.status.success {
    color: var(--success);
    background: rgba(53,211,154,.1);
}

.status.failed {
    color: var(--danger);
    background: rgba(255,100,124,.1);
}

.status.warning {
    color: var(--warning);
    background: rgba(246,185,75,.1);
}

.login-bottom-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.security-item {
    padding: 14px 0;
    border-bottom: 1px solid var(--border);
    color: var(--text-soft);
    font-size: 13px;
    line-height: 1.7;
}

.security-item:last-child {
    border-bottom: none;
}

.security-item strong {
    display: block;
    color: var(--text);
    margin-bottom: 4px;
}

@media(max-width: 1000px) {
    .login-stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {
    .login-page {
        padding: 16px;
    }

    .login-stats,
    .login-bottom-grid {
        grid-template-columns: 1fr;
    }

    .login-hero h1 {
        font-size: 23px;
    }
}
</style>

<div class="page-content login-page">

    <section class="login-hero">
        <h1>Login Monitoring</h1>
        <p>
            Monitor account access activities, review login attempts
            and identify potentially suspicious access behavior.
        </p>
    </section>

    <div class="demo-notice">
        <strong>Demo Mode:</strong>
        The activities below are illustrative sample records.
        Real-time login tracking is not connected yet.
    </div>

    <section class="login-stats">

        <div class="login-stat">
            <p>Successful Logins</p>
            <h2>128</h2>
            <small>Illustrative sample count</small>
        </div>

        <div class="login-stat">
            <p>Failed Login Attempts</p>
            <h2>17</h2>
            <small>Illustrative sample count</small>
        </div>

        <div class="login-stat">
            <p>Suspicious Activities</p>
            <h2>05</h2>
            <small>Illustrative sample count</small>
        </div>

        <div class="login-stat">
            <p>Active Sessions</p>
            <h2>12</h2>
            <small>Illustrative sample count</small>
        </div>

    </section>

    <section class="login-panel">
        <h2>Recent Login Activity</h2>

        <table class="login-table">
            <thead>
                <tr>
                    <th>User / Account</th>
                    <th>IP Address</th>
                    <th>Location</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>admin@bankdemo.com</td>
                    <td>192.168.1.10</td>
                    <td>Dhaka, BD</td>
                    <td>05 Dec 2026, 10:30 AM</td>
                    <td><span class="status success">Successful</span></td>
                </tr>

                <tr>
                    <td>staff@bankdemo.com</td>
                    <td>192.168.1.25</td>
                    <td>Chattogram, BD</td>
                    <td>05 Dec 2026, 10:15 AM</td>
                    <td><span class="status failed">Failed</span></td>
                </tr>

                <tr>
                    <td>manager@bankdemo.com</td>
                    <td>103.45.67.89</td>
                    <td>Dhaka, BD</td>
                    <td>05 Dec 2026, 09:50 AM</td>
                    <td><span class="status success">Successful</span></td>
                </tr>

                <tr>
                    <td>unknown@bankdemo.com</td>
                    <td>185.22.10.45</td>
                    <td>Unknown</td>
                    <td>05 Dec 2026, 09:35 AM</td>
                    <td><span class="status warning">Suspicious</span></td>
                </tr>

                <tr>
                    <td>staff@bankdemo.com</td>
                    <td>192.168.1.25</td>
                    <td>Chattogram, BD</td>
                    <td>05 Dec 2026, 09:20 AM</td>
                    <td><span class="status failed">Failed</span></td>
                </tr>
            </tbody>
        </table>
    </section>

    <div class="login-bottom-grid">

        <section class="login-panel">
            <h2>Suspicious Login Alerts</h2>

            <div class="security-item">
                <strong>Multiple Failed Attempts</strong>
                Several unsuccessful login attempts detected in the sample records.
            </div>

            <div class="security-item">
                <strong>Unknown Location</strong>
                An account access attempt is shown from an unknown location.
            </div>

            <div class="security-item">
                <strong>Unrecognized IP Address</strong>
                An unfamiliar IP address appears in the sample activity.
            </div>
        </section>

        <section class="login-panel">
            <h2>Security Recommendations</h2>

            <div class="security-item">
                <strong>Enable Multi-Factor Authentication</strong>
                Add an extra verification step to protect user accounts.
            </div>

            <div class="security-item">
                <strong>Use Strong Passwords</strong>
                Require strong and unique passwords for every account.
            </div>

            <div class="security-item">
                <strong>Review Login History</strong>
                Regularly investigate unusual login attempts and unfamiliar devices.
            </div>
        </section>

    </div>

</div>

<?php include 'includes/footer.php'; ?>
