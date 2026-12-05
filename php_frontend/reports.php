
<?php
$pageTitle = 'Reports & Analytics';
$activePage = 'reports';

$apiUrl = 'http://127.0.0.1:5000/transactions';
$transactions = [];
$apiError = '';

/* Fetch real transaction records from Flask API */
try {
    $response = false;

    if (function_exists('curl_init')) {
        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 5
        ]);
        $response = curl_exec($ch);

        if ($response === false) {
            $apiError = curl_error($ch);
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            $apiError = 'API returned HTTP ' . $httpCode;
            $response = false;
        }
    } else {
        $context = stream_context_create([
            'http' => ['timeout' => 10]
        ]);
        $response = @file_get_contents($apiUrl, false, $context);

        if ($response === false) {
            $apiError = 'Could not connect to the API.';
        }
    }

    if ($response !== false) {
        $decoded = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $apiError = 'Invalid JSON response from API.';
        } else {
            if (isset($decoded['transactions']) && is_array($decoded['transactions'])) {
                $transactions = $decoded['transactions'];
            } elseif (isset($decoded['data']) && is_array($decoded['data'])) {
                $transactions = $decoded['data'];
            } elseif (is_array($decoded) && array_is_list($decoded)) {
                $transactions = $decoded;
            } else {
                $apiError = 'Transaction list was not found in the API response.';
            }
        }
    }
} catch (Throwable $e) {
    $apiError = 'Unable to load transaction reports.';
}

/* Keep only valid transaction records */
$transactions = array_values(array_filter(
    $transactions,
    fn($item) => is_array($item) && isset($item['prediction'])
));

$totalTransactions = count($transactions);
$fraudCount = 0;
$legitimateCount = 0;
$totalAmount = 0;
$totalRisk = 0;
$amountRanges = [
    'Below 1,000' => 0,
    '1,000 – 9,999' => 0,
    '10,000 – 49,999' => 0,
    '50,000 and above' => 0
];

foreach ($transactions as $transaction) {
    $prediction = (int) $transaction['prediction'];
    $amount = (float) ($transaction['amount'] ?? 0);
    $risk = (float) ($transaction['fraud_probability'] ?? 0);

    if ($prediction === 1) {
        $fraudCount++;
    } else {
        $legitimateCount++;
    }

    $totalAmount += $amount;
    $totalRisk += $risk;

    if ($amount < 1000) {
        $amountRanges['Below 1,000']++;
    } elseif ($amount < 10000) {
        $amountRanges['1,000 – 9,999']++;
    } elseif ($amount < 50000) {
        $amountRanges['10,000 – 49,999']++;
    } else {
        $amountRanges['50,000 and above']++;
    }
}

$fraudRate = $totalTransactions > 0
    ? ($fraudCount / $totalTransactions) * 100 : 0;

$legitimateRate = $totalTransactions > 0
    ? ($legitimateCount / $totalTransactions) * 100 : 0;

$averageAmount = $totalTransactions > 0
    ? $totalAmount / $totalTransactions : 0;

$averageRisk = $totalTransactions > 0
    ? ($totalRisk / $totalTransactions) * 100 : 0;

/* CSV Export */
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    if ($apiError !== '') {
        http_response_code(503);
        exit('Unable to export: transaction API is unavailable.');
    }

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="fraudguard_transaction_report.csv"');

    $output = fopen('php://output', 'w');

    // UTF-8 BOM for spreadsheet compatibility
    fwrite($output, "\xEF\xBB\xBF");

    fputcsv($output, [
        'Customer ID',
        'Transaction Amount',
        'Fraud Probability',
        'Prediction',
        'Created At'
    ]);

    foreach ($transactions as $transaction) {
        fputcsv($output, [
            $transaction['customer_id'] ?? 'N/A',
            $transaction['amount'] ?? 0,
            isset($transaction['fraud_probability'])
                ? round((float)$transaction['fraud_probability'] * 100, 2) . '%'
                : 'N/A',
            ((int)$transaction['prediction'] === 1) ? 'Fraud' : 'Legitimate',
            $transaction['created_at'] ?? 'N/A'
        ]);
    }

    fclose($output);
    exit;
}

include 'includes/header.php';
include 'includes/sidebar.php';

$recentTransactions = array_slice($transactions, 0, 10);

function reportMoney($amount) {
    return number_format((float)$amount, 2);
}

function reportEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<style>
.reports-page {
    padding: 24px;
}
.report-heading {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
    flex-wrap:wrap;
    margin-bottom:24px;
}
.report-heading h1 {
    margin:0 0 7px;
    font-size:27px;
}
.report-heading p {
    color:var(--text-soft);
    margin:0;
}
.report-btn {
    display:inline-block;
    padding:11px 17px;
    border-radius:9px;
    background:var(--primary);
    color:white;
    text-decoration:none;
    font-weight:600;
}
.report-grid {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:16px;
    margin-bottom:22px;
}
.report-card, .report-panel {
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:15px;
    padding:20px;
}
.report-card .report-label {
    color:var(--text-soft);
    font-size:13px;
    margin-bottom:12px;
}
.report-card h2 {
    font-size:25px;
    margin:0 0 7px;
}
.report-card small {
    color:var(--muted);
}
.report-card.fraud h2 {color:var(--danger);}
.report-card.legit h2 {color:var(--success);}
.report-card.risk h2 {color:var(--warning);}
.report-two-columns {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
    margin-bottom:22px;
}
.report-panel h3 {
    margin:0 0 18px;
    font-size:17px;
}
.report-progress-row {
    margin-bottom:17px;
}
.report-progress-info {
    display:flex;
    justify-content:space-between;
    gap:10px;
    font-size:13px;
    margin-bottom:8px;
}
.report-track {
    height:10px;
    border-radius:20px;
    background:rgba(255,255,255,.08);
    overflow:hidden;
}
.report-fill {
    height:100%;
    border-radius:20px;
}
.report-fill.fraud-fill {background:var(--danger);}
.report-fill.legit-fill {background:var(--success);}
.report-fill.amount-fill {background:var(--primary);}
.report-table-wrap {
    overflow-x:auto;
}
.report-table {
    width:100%;
    border-collapse:collapse;
    min-width:650px;
    font-size:13px;
}
.report-table th, .report-table td {
    text-align:left;
    padding:13px 11px;
    border-bottom:1px solid var(--border);
}
.report-table th {
    color:var(--text-soft);
    font-weight:600;
}
.report-status {
    padding:5px 9px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
}
.report-status.fraud-status {
    color:var(--danger);
    background:rgba(255,100,124,.12);
}
.report-status.legit-status {
    color:var(--success);
    background:rgba(53,211,154,.12);
}
.report-notice {
    padding:14px 16px;
    border:1px solid var(--border);
    border-radius:10px;
    margin-bottom:20px;
    color:var(--text-soft);
    font-size:13px;
}
.report-error {
    border-color:var(--danger);
    color:var(--danger);
}
.report-empty {
    padding:25px;
    text-align:center;
    color:var(--text-soft);
}
@media(max-width:1000px) {
    .report-grid {grid-template-columns:repeat(2,minmax(0,1fr));}
}
@media(max-width:650px) {
    .reports-page {padding:15px;}
    .report-grid,.report-two-columns {grid-template-columns:1fr;}
    .report-heading h1 {font-size:23px;}
}
</style>

<div class="page-content reports-page">

    <div class="report-heading">
        <div>
            <h1>Reports & Analytics</h1>
            <p>Transaction insights and fraud detection statistics</p>
        </div>

        <?php if ($apiError === ''): ?>
            <a class="report-btn" href="reports.php?export=csv">
                ↓ Download CSV Report
            </a>
        <?php endif; ?>
    </div>

    <?php if ($apiError !== ''): ?>
        <div class="report-notice report-error">
            <strong>API Connection Error:</strong>
            <?= reportEscape($apiError) ?>
            <br>Please make sure the Flask API is running on port 5000.
        </div>
    <?php else: ?>
        <div class="report-notice">
            <strong>Live Data:</strong>
            These reports are calculated from transaction records returned by the FraudGuard AI API.
            Total records: <?= number_format($totalTransactions) ?>.
        </div>
    <?php endif; ?>

    <div class="report-grid">

        <div class="report-card">
            <div class="report-label">Total Transactions</div>
            <h2><?= number_format($totalTransactions) ?></h2>
            <small>Records received from API</small>
        </div>

        <div class="report-card fraud">
            <div class="report-label">Fraudulent Transactions</div>
            <h2><?= number_format($fraudCount) ?></h2>
            <small><?= number_format($fraudRate, 2) ?>% of transactions</small>
        </div>

        <div class="report-card legit">
            <div class="report-label">Legitimate Transactions</div>
            <h2><?= number_format($legitimateCount) ?></h2>
            <small><?= number_format($legitimateRate, 2) ?>% of transactions</small>
        </div>

        <div class="report-card risk">
            <div class="report-label">Average Fraud Probability</div>
            <h2><?= number_format($averageRisk, 2) ?>%</h2>
            <small>Average model risk score</small>
        </div>

    </div>

    <div class="report-grid">

        <div class="report-card">
            <div class="report-label">Total Transaction Amount</div>
            <h2><?= reportMoney($totalAmount) ?></h2>
            <small>Sum of recorded amounts</small>
        </div>

        <div class="report-card">
            <div class="report-label">Average Transaction Amount</div>
            <h2><?= reportMoney($averageAmount) ?></h2>
            <small>Average per recorded transaction</small>
        </div>

        <div class="report-card">
            <div class="report-label">Fraud Detection Rate</div>
            <h2><?= number_format($fraudRate, 2) ?>%</h2>
            <small>Fraud predictions / total records</small>
        </div>

        <div class="report-card">
            <div class="report-label">Legitimate Rate</div>
            <h2><?= number_format($legitimateRate, 2) ?>%</h2>
            <small>Legitimate predictions / total records</small>
        </div>

    </div>

    <div class="report-two-columns">

        <div class="report-panel">
            <h3>Transaction Prediction Analysis</h3>

            <div class="report-progress-row">
                <div class="report-progress-info">
                    <span>Fraudulent</span>
                    <strong><?= number_format($fraudRate, 2) ?>%</strong>
                </div>
                <div class="report-track">
                    <div class="report-fill fraud-fill"
                         style="width:<?= min(100, $fraudRate) ?>%"></div>
                </div>
            </div>

            <div class="report-progress-row">
                <div class="report-progress-info">
                    <span>Legitimate</span>
                    <strong><?= number_format($legitimateRate, 2) ?>%</strong>
                </div>
                <div class="report-track">
                    <div class="report-fill legit-fill"
                         style="width:<?= min(100, $legitimateRate) ?>%"></div>
                </div>
            </div>

            <div class="report-notice">
                These percentages describe the predictions in your stored transaction records,
                not the model's test-set accuracy.
            </div>
        </div>

        <div class="report-panel">
            <h3>Transaction Amount Distribution</h3>

            <?php foreach ($amountRanges as $range => $count):
                $percentage = $totalTransactions > 0
                    ? ($count / $totalTransactions) * 100 : 0;
            ?>
                <div class="report-progress-row">
                    <div class="report-progress-info">
                        <span><?= reportEscape($range) ?></span>
                        <strong><?= number_format($count) ?> (<?= number_format($percentage, 1) ?>%)</strong>
                    </div>
                    <div class="report-track">
                        <div class="report-fill amount-fill"
                             style="width:<?= min(100, $percentage) ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

    <div class="report-panel" style="margin-bottom:22px;">
        <h3>Model Evaluation Performance</h3>
        <p style="color:var(--text-soft);font-size:13px;margin-top:-8px;">
            Final test-set evaluation results from the trained CatBoost model.
            These are fixed evaluation metrics, not live transaction statistics.
        </p>

        <div class="report-grid" style="margin-top:20px;margin-bottom:0;">
            <div class="report-card">
                <div class="report-label">Precision</div>
                <h2>85.30%</h2>
            </div>
            <div class="report-card">
                <div class="report-label">Recall</div>
                <h2>81.68%</h2>
            </div>
            <div class="report-card">
                <div class="report-label">F1 Score</div>
                <h2>83.45%</h2>
            </div>
            <div class="report-card">
                <div class="report-label">PR-AUC</div>
                <h2>90.13%</h2>
            </div>
        </div>
    </div>

    <div class="report-panel">
        <h3>Recent Transaction Records</h3>

        <?php if (empty($recentTransactions)): ?>
            <div class="report-empty">
                No transaction records available yet.
            </div>
        <?php else: ?>
            <div class="report-table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Amount</th>
                            <th>Fraud Probability</th>
                            <th>Prediction</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentTransactions as $transaction):
                            $isFraud = (int)$transaction['prediction'] === 1;
                            $probability = (float)($transaction['fraud_probability'] ?? 0) * 100;
                        ?>
                            <tr>
                                <td><?= reportEscape($transaction['customer_id'] ?? 'N/A') ?></td>
                                <td><?= reportMoney($transaction['amount'] ?? 0) ?></td>
                                <td><?= number_format($probability, 2) ?>%</td>
                                <td>
                                    <span class="report-status <?= $isFraud ? 'fraud-status' : 'legit-status' ?>">
                                        <?= $isFraud ? 'FRAUD' : 'LEGITIMATE' ?>
                                    </span>
                                </td>
                                <td><?= reportEscape($transaction['created_at'] ?? 'N/A') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
