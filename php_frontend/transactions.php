
<?php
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

    if ($httpCode === 200 && isset($data["transactions"])) {
        $transactions = $data["transactions"];
    } else {
        $error = "Could not load transaction history.";
    }
}

curl_close($ch);

include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/sidebar.php";
?>

<main class="main-content">

    <div class="page-header">
        <h1>Transaction History</h1>
        <p>Monitor all analyzed transactions and their fraud predictions.</p>
    </div>

    <div class="dashboard-card">
        <h2>Recent Transactions</h2>

        <?php if ($error): ?>
            <p style="color:#ff6b6b;">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php elseif (empty($transactions)): ?>
            <p>No transactions found.</p>

        <?php else: ?>

            <div style="overflow-x:auto;">

                <table style="width:100%; border-collapse:collapse; text-align:left;">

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

                        <tr>
                            <td>
                                <?= htmlspecialchars((string)$txn["customer_id"]) ?>
                            </td>

                            <td>
                                ৳<?= number_format((float)$txn["amount"], 2) ?>
                            </td>

                            <td>
                                <?php if ((int)$txn["prediction"] === 1): ?>
                                    <span style="color:#ff6b6b; font-weight:bold;">
                                        FRAUD
                                    </span>
                                <?php else: ?>
                                    <span style="color:#35d39a; font-weight:bold;">
                                        LEGITIMATE
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= number_format(
                                    (float)$txn["fraud_probability"] * 100,
                                    2
                                ) ?>%
                            </td>

                            <td>
                                <?= htmlspecialchars((string)$txn["created_at"]) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <p style="margin-top:15px;">
                Total records displayed: <?= count($transactions) ?>
            </p>

        <?php endif; ?>

    </div>

</main>

<?php include __DIR__ . "/includes/footer.php"; ?>

