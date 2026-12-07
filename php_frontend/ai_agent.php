
<?php
$pageTitle = 'AI Security Agent';
$activePage = 'ai_agent';

/* =========================================
   FETCH EXISTING TRANSACTION API
========================================= */

$apiUrl = "http://127.0.0.1:5000/transactions";

$transactions = [];
$apiError = "";
$apiConnected = false;

$ch = curl_init($apiUrl);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    $apiError = "Unable to connect to FraudGuard AI API.";
} else {
    $data = json_decode($response, true);

    if ($httpCode === 200 && isset($data["transactions"]) && is_array($data["transactions"])) {
        $transactions = $data["transactions"];
        $apiConnected = true;
    } else {
        $apiError = "Could not load transaction information.";
    }
}

curl_close($ch);


/* =========================================
   CALCULATE SECURITY STATISTICS
========================================= */

$totalTransactions = count($transactions);
$fraudCount = 0;
$legitimateCount = 0;
$highestProbability = 0;

$fraudTransactions = [];

foreach ($transactions as $txn) {

    $prediction = (int)($txn["prediction"] ?? 0);
    $probability = (float)($txn["fraud_probability"] ?? 0);

    if ($prediction === 1) {
        $fraudCount++;
        $fraudTransactions[] = $txn;
    } else {
        $legitimateCount++;
    }

    $highestProbability = max(
        $highestProbability,
        $probability
    );
}

$fraudRate = $totalTransactions > 0
    ? ($fraudCount / $totalTransactions) * 100
    : 0;

$highestProbabilityPercent = $highestProbability * 100;

$recentFraudTransactions = array_slice($fraudTransactions, 0, 5);


/* =========================================
   DYNAMIC SECURITY STATUS
========================================= */

if (!$apiConnected) {
    $overallStatus = "API Unavailable";
    $overallClass = "status-warning";
} elseif ($fraudCount > 0) {
    $overallStatus = "Fraud Detected";
    $overallClass = "status-danger";
} else {
    $overallStatus = "No Fraud Detected";
    $overallClass = "status-success";
}


/* =========================================
   RECOMMENDATIONS
========================================= */

if (!$apiConnected) {

    $recommendations = [
        [
            "title" => "Restore API Connection",
            "description" => "Start the FraudGuard AI Flask API to retrieve transaction security information."
        ],
        [
            "title" => "Review System Availability",
            "description" => "Verify that the transaction monitoring service is responding correctly."
        ]
    ];

} elseif ($fraudCount > 0) {

    $recommendations = [
        [
            "title" => "Review Fraudulent Transactions",
            "description" => "The system has detected {$fraudCount} fraudulent transaction(s) in the retrieved records. Review them carefully."
        ],
        [
            "title" => "Verify Customer Activity",
            "description" => "Confirm suspicious transaction activity through official banking communication channels."
        ],
        [
            "title" => "Monitor High-Risk Predictions",
            "description" => "Pay attention to transactions with higher predicted fraud probabilities."
        ],
        [
            "title" => "Maintain Account Security",
            "description" => "Never share passwords, OTPs or sensitive banking credentials with anyone."
        ]
    ];

} else {

    $recommendations = [
        [
            "title" => "Continue Transaction Monitoring",
            "description" => "No fraudulent predictions were found in the currently retrieved transaction records."
        ],
        [
            "title" => "Maintain Customer Security",
            "description" => "Encourage customers to use strong passwords and multi-factor authentication."
        ],
        [
            "title" => "Review New Transactions",
            "description" => "Continue monitoring new transaction activity for unusual patterns."
        ],
        [
            "title" => "Protect Sensitive Information",
            "description" => "Never store or transmit customer passwords or OTPs through the fraud detection system."
        ]
    ];
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<style>
.ai-page {
    padding: 28px;
}

.ai-hero {
    padding: 30px;
    border: 1px solid var(--border);
    border-radius: 18px;
    background: linear-gradient(
        120deg,
        rgba(57,149,255,.17),
        rgba(66,217,232,.07)
    );
    margin-bottom: 22px;
}

.ai-hero h1 {
    margin: 0 0 10px;
    font-size: 28px;
}

.ai-hero p {
    color: var(--text-soft);
    line-height: 1.7;
    margin: 0;
}

.ai-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    margin-top: 17px;
}

.status-success {
    color: var(--success);
    background: rgba(53,211,154,.10);
}

.status-danger {
    color: #ff7777;
    background: rgba(255,90,90,.10);
}

.status-warning {
    color: var(--warning);
    background: rgba(246,185,75,.10);
}

.ai-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.ai-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 22px;
    transition: .2s ease;
}

.ai-card:hover {
    transform: translateY(-3px);
    border-color: rgba(57,149,255,.5);
}

.ai-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(57,149,255,.13);
    font-size: 21px;
    margin-bottom: 16px;
}

.ai-card h3 {
    font-size: 14px;
    margin: 0 0 9px;
    color: var(--text-soft);
}

.ai-number {
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 7px;
}

.ai-card p {
    color: var(--text-soft);
    font-size: 12px;
    line-height: 1.6;
    margin: 0;
}

.ai-panel {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
}

.ai-panel h2 {
    font-size: 18px;
    margin: 0 0 18px;
}

.risk-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}

.risk-row:last-child {
    border-bottom: none;
}

.risk-label {
    color: var(--text-soft);
}

.risk-value {
    font-weight: 700;
    text-align: right;
}

.risk-low {
    color: var(--success);
}

.risk-medium {
    color: var(--warning);
}

.risk-high {
    color: #ff7777;
}

.ai-recommendations {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.ai-tip {
    padding: 18px;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: var(--surface-light);
}

.ai-tip strong {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
}

.ai-tip p {
    color: var(--text-soft);
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
}

.ai-table-wrap {
    overflow-x: auto;
}

.ai-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 13px;
}

.ai-table th,
.ai-table td {
    padding: 14px 12px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}

.ai-table th {
    color: var(--text-soft);
    font-weight: 600;
}

.ai-table td {
    color: var(--text);
}

.ai-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.ai-badge-fraud {
    color: #ff7777;
    background: rgba(255,90,90,.10);
}

.ai-badge-legit {
    color: var(--success);
    background: rgba(53,211,154,.10);
}

.ai-empty {
    padding: 22px;
    text-align: center;
    color: var(--text-soft);
    font-size: 13px;
    line-height: 1.7;
}

.ai-footer-note {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.7;
    margin-top: 18px;
}

.ai-error {
    padding: 14px 18px;
    border: 1px solid rgba(246,185,75,.3);
    background: rgba(246,185,75,.08);
    border-radius: 12px;
    color: var(--warning);
    margin-bottom: 22px;
    font-size: 13px;
}

@media(max-width: 1000px) {
    .ai-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {
    .ai-page {
        padding: 16px;
    }

    .ai-grid,
    .ai-recommendations {
        grid-template-columns: 1fr;
    }

    .ai-hero h1 {
        font-size: 23px;
    }

    .risk-row {
        align-items: flex-start;
    }
}
</style>

<div class="page-content ai-page">

    <!-- HERO -->

    <section class="ai-hero">

        <h1>AI Security Agent</h1>

        <p>
            Your intelligent security assistant for monitoring
            detected financial fraud, reviewing suspicious
            transactions and providing security recommendations.
        </p>

        <div class="ai-status <?= $overallClass ?>">
            <span>●</span>
            <?= htmlspecialchars($overallStatus) ?>
        </div>

    </section>


    <!-- API ERROR -->

    <?php if ($apiError): ?>

        <div class="ai-error">
            <strong>Security Monitoring Unavailable</strong><br>
            <?= htmlspecialchars($apiError) ?>
        </div>

    <?php endif; ?>


    <!-- SECURITY OVERVIEW -->

    <section class="ai-grid">

        <div class="ai-card">

            <div class="ai-icon">📊</div>

            <h3>Analyzed Transactions</h3>

            <div class="ai-number">
                <?= number_format($totalTransactions) ?>
            </div>

            <p>
                Transactions retrieved from FraudGuard AI.
            </p>

        </div>


        <div class="ai-card">

            <div class="ai-icon">🚨</div>

            <h3>Fraud Detected</h3>

            <div class="ai-number" style="color:#ff7777;">
                <?= number_format($fraudCount) ?>
            </div>

            <p>
                Transactions predicted as fraudulent.
            </p>

        </div>


        <div class="ai-card">

            <div class="ai-icon">🛡️</div>

            <h3>Legitimate Transactions</h3>

            <div class="ai-number" style="color:var(--success);">
                <?= number_format($legitimateCount) ?>
            </div>

            <p>
                Transactions predicted as legitimate.
            </p>

        </div>

    </section>


    <!-- SECURITY RISK INDICATORS -->

    <section class="ai-panel">

        <h2>Security Risk Indicators</h2>

        <div class="risk-row">

            <span class="risk-label">
                Fraud Detection Activity
            </span>

            <span class="risk-value <?= $fraudCount > 0 ? 'risk-high' : 'risk-low' ?>">
                <?php if (!$apiConnected): ?>
                    Unavailable
                <?php elseif ($fraudCount > 0): ?>
                    <?= $fraudCount ?> Detected
                <?php else: ?>
                    No Fraud Detected
                <?php endif; ?>
            </span>

        </div>


        <div class="risk-row">

            <span class="risk-label">
                Recent Transaction Fraud Rate
            </span>

            <span class="risk-value <?= $fraudRate > 0 ? 'risk-medium' : 'risk-low' ?>">
                <?= number_format($fraudRate, 2) ?>%
            </span>

        </div>


        <div class="risk-row">

            <span class="risk-label">
                Highest Fraud Probability
            </span>

            <span class="risk-value <?= $highestProbabilityPercent >= 91.8 ? 'risk-high' : 'risk-medium' ?>">
                <?= number_format($highestProbabilityPercent, 2) ?>%
            </span>

        </div>


        <div class="risk-row">

            <span class="risk-label">
                FraudGuard AI API Connection
            </span>

            <span class="risk-value <?= $apiConnected ? 'risk-low' : 'risk-high' ?>">
                <?= $apiConnected ? 'Connected' : 'Disconnected' ?>
            </span>

        </div>


        <p class="ai-footer-note">
            Indicators are calculated from the transactions returned
            by the existing API (up to its configured record limit).
            Login attempts and device activity are not monitored by
            this module.
        </p>

    </section>


    <!-- SUSPICIOUS ACTIVITY -->

    <section class="ai-panel">

        <h2>Suspicious Activity Analysis</h2>

        <?php if (!$apiConnected): ?>

            <div class="ai-empty">
                Transaction analysis is currently unavailable.
            </div>

        <?php elseif (empty($recentFraudTransactions)): ?>

            <div class="ai-empty">
                <div style="font-size:30px; margin-bottom:10px;">🛡️</div>
                <strong>No Fraudulent Predictions Found</strong>
                <p>No fraudulent transactions were found in the currently retrieved records.</p>
            </div>

        <?php else: ?>

            <div class="ai-table-wrap">

                <table class="ai-table">

                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Amount</th>
                            <th>Fraud Probability</th>
                            <th>Prediction</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($recentFraudTransactions as $txn): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars((string)($txn["customer_id"] ?? "N/A")) ?>
                            </td>

                            <td>
                                ৳<?= number_format((float)($txn["amount"] ?? 0), 2) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    (float)($txn["fraud_probability"] ?? 0) * 100,
                                    2
                                ) ?>%
                            </td>

                            <td>
                                <span class="ai-badge ai-badge-fraud">
                                    FRAUD
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars((string)($txn["created_at"] ?? "N/A")) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

        <p class="ai-footer-note">
            Showing up to five fraudulent predictions from the
            retrieved transaction records.
        </p>

    </section>


    <!-- AI SECURITY RECOMMENDATIONS -->

    <section class="ai-panel">

        <h2>AI-Assisted Security Recommendations</h2>

        <div class="ai-recommendations">

            <?php foreach ($recommendations as $index => $tip): ?>

                <div class="ai-tip">

                    <strong>
                        <?= ($index + 1) ?>.
                        <?= htmlspecialchars($tip["title"]) ?>
                    </strong>

                    <p>
                        <?= htmlspecialchars($tip["description"]) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </section>


    <p class="ai-footer-note">
        FraudGuard AI provides machine-learning-based fraud
        predictions and security guidance. Predictions are
        decision-support information and should be reviewed
        before taking banking actions. This module does not
        access or store customer passwords or OTPs.
    </p>

</div>

<?php include 'includes/footer.php'; ?>
