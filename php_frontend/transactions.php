 
<?php
$pageTitle = 'Transaction History';
$activePage = 'transactions';

$apiUrl = "http://127.0.0.1:5000/transactions";

$transactions = [];
$error = "";

$ch = curl_init($apiUrl);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {

    $error = "Unable to connect to FraudGuard AI API.";

} else {

    $data = json_decode($response, true);

    if (
        $httpCode === 200 &&
        is_array($data) &&
        isset($data["transactions"]) &&
        is_array($data["transactions"])
    ) {

        $transactions = $data["transactions"];

    } else {

        $error = "Could not load transaction history.";

    }
}

include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/sidebar.php";
?>

<section class="page-content transactions-page">

    <!-- PAGE INTRODUCTION -->
    <section class="transactions-hero">

        <div class="transactions-hero-content">

            <span class="transactions-hero-label">
                FINANCIAL ACTIVITY MONITORING
            </span>

            <h1>
                Transaction <span>History</span>
            </h1>

            <p>
                Review analyzed transactions, monitor fraud predictions
                and track suspicious financial activities through
                FraudGuard AI.
            </p>

        </div>

        <div class="transactions-hero-icon">
            <span>▤</span>
        </div>

    </section>


    <!-- TRANSACTION SUMMARY -->
    <div class="transactions-summary">

        <div class="transaction-summary-card">

            <div class="summary-icon total-icon">▤</div>

            <div>
                <p>Total Transactions</p>
                <h2><?= count($transactions) ?></h2>
            </div>

        </div>

        <div class="transaction-summary-card">

            <div class="summary-icon fraud-icon">!</div>

            <div>
                <p>Fraud Detected</p>

                <h2>
                    <?php
                    $fraudCount = 0;

                    foreach ($transactions as $txn) {
                        if ((int)($txn["prediction"] ?? 0) === 1) {
                            $fraudCount++;
                        }
                    }

                    echo $fraudCount;
                    ?>
                </h2>
            </div>

        </div>

        <div class="transaction-summary-card">

            <div class="summary-icon safe-icon">✓</div>

            <div>
                <p>Legitimate Transactions</p>

                <h2>
                    <?= count($transactions) - $fraudCount ?>
                </h2>
            </div>

        </div>

    </div>


    <!-- RECENT TRANSACTIONS -->
    <div class="transactions-table-card">

        <div class="transactions-table-header">

            <div>
                <h2>Recent Transactions</h2>

                <p>
                    Transaction records analyzed by the FraudGuard AI model.
                </p>
            </div>

            <span class="live-status">
                <span></span>
                API Connected
            </span>

        </div>


        <?php if ($error): ?>

            <div class="transactions-message error-message">
                <?= htmlspecialchars($error) ?>
            </div>


        <?php elseif (empty($transactions)): ?>

            <div class="transactions-message">
                No transactions found.
            </div>


        <?php else: ?>

            <div class="transactions-table-wrapper">

                <table class="transactions-table">

                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Amount</th>
                            <th>Prediction</th>
                            <th>Fraud Probability</th>
                            <th>Date</th>
                        </tr>
                    </thead>


                    <tbody>

                        <?php foreach ($transactions as $txn): ?>

                            <?php
                            $isFraud = (int)($txn["prediction"] ?? 0) === 1;

                            $amount = (float)($txn["amount"] ?? 0);

                            $probability = (float)($txn["fraud_probability"] ?? 0);
                            $probability = max(0, min(1, $probability)) * 100;

                            $customerId = $txn["customer_id"] ?? "N/A";
                            $createdAt = $txn["created_at"] ?? "N/A";
                            ?>

                            <tr>

                                <td class="customer-id">
                                    <?= htmlspecialchars((string)$customerId) ?>
                                </td>


                                <td class="transaction-amount">
                                    $<?= number_format($amount, 2) ?>
                                </td>


                                <td>

                                    <?php if ($isFraud): ?>

                                        <span class="transaction-badge fraud-badge">
                                            <span></span>
                                            FRAUD
                                        </span>

                                    <?php else: ?>

                                        <span class="transaction-badge safe-badge">
                                            <span></span>
                                            LEGITIMATE
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <div class="probability-cell">

                                        <span>
                                            <?= number_format($probability, 2) ?>%
                                        </span>

                                        <div class="probability-track">

                                            <div
                                                class="probability-fill <?= $isFraud ? 'probability-danger' : 'probability-safe' ?>"
                                                style="width: <?= number_format($probability, 2, '.', '') ?>%;">
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                <td class="transaction-date">
                                    <?= htmlspecialchars((string)$createdAt) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>


            <div class="transactions-table-footer">

                <span>
                    Showing <?= count($transactions) ?> transaction records
                </span>

                <span>
                    FraudGuard AI · Transaction Monitoring
                </span>

            </div>

        <?php endif; ?>

    </div>

</section>

<?php include __DIR__ . "/includes/footer.php"; ?>
