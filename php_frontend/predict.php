
<?php
$pageTitle = 'Transaction Detection';
$activePage = 'predict';

$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $apiUrl = 'http://127.0.0.1:5000/predict';

    $requiredFields = [
        'customer_id',
        'transaction_datetime',
        'amount',
        'category',
        'gender',
        'state',
        'merchant',
        'job',
        'city',
        'city_pop',
        'lat',
        'longitude',
        'merch_lat',
        'merch_long',
        'dob'
    ];

    $apiData = [];
    $missingFields = [];

    foreach ($requiredFields as $field) {

        if (
            !isset($_POST[$field]) ||
            trim((string) $_POST[$field]) === ''
        ) {
            $missingFields[] = $field;
        } else {
            $apiData[$field] = trim((string) $_POST[$field]);
        }
    }

    if (!empty($missingFields)) {

        $error = 'Please complete all required transaction and customer details.';

    } else {

        $numericFields = [
            'amount',
            'city_pop',
            'lat',
            'longitude',
            'merch_lat',
            'merch_long'
        ];

        foreach ($numericFields as $field) {

            if (!is_numeric($apiData[$field])) {
                $error = 'Invalid numeric value in ' . $field . '.';
                break;
            }
        }

        if ($error === null) {

            $apiData['amount'] = (float) $apiData['amount'];
            $apiData['city_pop'] = (int) $apiData['city_pop'];
            $apiData['lat'] = (float) $apiData['lat'];
            $apiData['longitude'] = (float) $apiData['longitude'];
            $apiData['merch_lat'] = (float) $apiData['merch_lat'];
            $apiData['merch_long'] = (float) $apiData['merch_long'];

            if (
                $apiData['amount'] < 0 ||
                $apiData['city_pop'] < 0
            ) {
                $error = 'Amount and city population cannot be negative.';
            }

            if (
                $apiData['lat'] < -90 || $apiData['lat'] > 90 ||
                $apiData['merch_lat'] < -90 || $apiData['merch_lat'] > 90 ||
                $apiData['longitude'] < -180 || $apiData['longitude'] > 180 ||
                $apiData['merch_long'] < -180 || $apiData['merch_long'] > 180
            ) {
                $error = 'Invalid latitude or longitude values.';
            }
        }

        if ($error === null) {

            $ch = curl_init($apiUrl);

            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($apiData),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json'
                ],
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 20
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);

            curl_close($ch);

            if ($response === false) {

                $error = 'Could not connect to FraudGuard AI API. Please check whether the Python API is running.';

            } else {

                $apiResult = json_decode($response, true);

                if (
                    $httpCode === 200 &&
                    is_array($apiResult) &&
                    isset($apiResult['status']) &&
                    $apiResult['status'] === 'success' &&
                    isset($apiResult['prediction']) &&
                    isset($apiResult['fraud_percentage'])
                ) {
                    $result = $apiResult;

                } else {

                    $error = $apiResult['message']
                        ?? 'Prediction failed. Please try again.';
                }
            }
        }
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<!-- PAGE INTRODUCTION -->
<div class="page-intro content-section">

    <div>

        <span class="hero-label">
            AI-POWERED FRAUD ANALYSIS
        </span>

        <h2 class="page-heading">
            Transaction Detection
        </h2>

        <p class="section-subtitle">
            Analyze transaction details and identify potentially
            fraudulent activity using machine learning.
        </p>

    </div>

    <span class="badge badge-info">
        CatBoost ML Model
    </span>

</div>


<!-- TRANSACTION FORM AND PREDICTION RESULT -->
<div class="grid-2 content-section">

    <!-- TRANSACTION INPUT FORM -->
    <div class="panel">

        <h2 class="section-title">
            Transaction Information
        </h2>

        <p class="section-subtitle">
            Enter the transaction and customer details below.
        </p>


        <?php if ($error): ?>

            <div class="alert alert-warning">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>


        <form method="POST" action="predict.php" id="predictionForm">

            <!-- CUSTOMER AND TRANSACTION DETAILS -->

            <div class="form-group">

                <label for="customer_id">
                    Customer ID
                </label>

                <input
                    type="text"
                    id="customer_id"
                    name="customer_id"
                    class="form-control"
                    placeholder="Example: FG_CUSTOMER_001"
                    maxlength="100"
                    value="<?= htmlspecialchars($_POST['customer_id'] ?? '') ?>"
                    required
                >

                <small>
                    Use a consistent ID for the same customer.
                    Do not enter a card number.
                </small>

            </div>


            <div class="form-group">

                <label for="amount">
                    Transaction Amount ($)
                </label>

                <div class="input-prefix">

                    <span>$</span>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        class="form-control"
                        min="0"
                        step="0.01"
                        placeholder="Enter transaction amount"
                        value="<?= htmlspecialchars($_POST['amount'] ?? '') ?>"
                        required
                    >

                </div>

            </div>


            <div class="form-group">

                <label for="transaction_datetime">
                    Transaction Date & Time
                </label>

                <input
                    type="datetime-local"
                    id="transaction_datetime"
                    name="transaction_datetime"
                    class="form-control"
                    value="<?= htmlspecialchars($_POST['transaction_datetime'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="category">
                    Merchant Category
                </label>

                <input
                    type="text"
                    id="category"
                    name="category"
                    class="form-control"
                    placeholder="Example: shopping_pos"
                    value="<?= htmlspecialchars($_POST['category'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="merchant">
                    Merchant Name
                </label>

                <input
                    type="text"
                    id="merchant"
                    name="merchant"
                    class="form-control"
                    placeholder="Enter merchant name"
                    value="<?= htmlspecialchars($_POST['merchant'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="gender">
                    Gender
                </label>

                <select
                    id="gender"
                    name="gender"
                    class="form-control"
                    required
                >

                    <option value="">Select gender</option>

                    <option value="F"
                        <?= (($_POST['gender'] ?? '') === 'F') ? 'selected' : '' ?>>
                        Female
                    </option>

                    <option value="M"
                        <?= (($_POST['gender'] ?? '') === 'M') ? 'selected' : '' ?>>
                        Male
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label for="job">
                    Customer Occupation
                </label>

                <input
                    type="text"
                    id="job"
                    name="job"
                    class="form-control"
                    placeholder="Example: Software Engineer"
                    value="<?= htmlspecialchars($_POST['job'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="dob">
                    Date of Birth
                </label>

                <input
                    type="date"
                    id="dob"
                    name="dob"
                    class="form-control"
                    value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="city">
                    Customer City
                </label>

                <input
                    type="text"
                    id="city"
                    name="city"
                    class="form-control"
                    placeholder="Enter city"
                    value="<?= htmlspecialchars($_POST['city'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="state">
                    State
                </label>

                <input
                    type="text"
                    id="state"
                    name="state"
                    class="form-control"
                    placeholder="Example: NC"
                    value="<?= htmlspecialchars($_POST['state'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="city_pop">
                    City Population
                </label>

                <input
                    type="number"
                    id="city_pop"
                    name="city_pop"
                    class="form-control"
                    min="0"
                    placeholder="Enter city population"
                    value="<?= htmlspecialchars($_POST['city_pop'] ?? '') ?>"
                    required
                >

            </div>


            <!-- CUSTOMER LOCATION -->

            <h3 class="section-title">
                Customer Location
            </h3>


            <div class="form-group">

                <label for="lat">
                    Customer Latitude
                </label>

                <input
                    type="number"
                    id="lat"
                    name="lat"
                    class="form-control"
                    min="-90"
                    max="90"
                    step="any"
                    placeholder="Example: 36.0788"
                    value="<?= htmlspecialchars($_POST['lat'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="longitude">
                    Customer Longitude
                </label>

                <input
                    type="number"
                    id="longitude"
                    name="longitude"
                    class="form-control"
                    min="-180"
                    max="180"
                    step="any"
                    placeholder="Example: -81.1781"
                    value="<?= htmlspecialchars($_POST['longitude'] ?? '') ?>"
                    required
                >

            </div>


            <!-- MERCHANT LOCATION -->

            <h3 class="section-title">
                Merchant Location
            </h3>


            <div class="form-group">

                <label for="merch_lat">
                    Merchant Latitude
                </label>

                <input
                    type="number"
                    id="merch_lat"
                    name="merch_lat"
                    class="form-control"
                    min="-90"
                    max="90"
                    step="any"
                    placeholder="Enter merchant latitude"
                    value="<?= htmlspecialchars($_POST['merch_lat'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="merch_long">
                    Merchant Longitude
                </label>

                <input
                    type="number"
                    id="merch_long"
                    name="merch_long"
                    class="form-control"
                    min="-180"
                    max="180"
                    step="any"
                    placeholder="Enter merchant longitude"
                    value="<?= htmlspecialchars($_POST['merch_long'] ?? '') ?>"
                    required
                >

            </div>


            <button
                type="submit"
                class="btn btn-primary prediction-button"
            >
                Analyze Transaction →
            </button>

        </form>

    </div>


    <!-- PREDICTION RESULT PANEL -->
    <div class="panel result-panel" id="predictionResult">

        <h2 class="section-title">
            Prediction Result
        </h2>

        <p class="section-subtitle">
            Machine learning analysis output
        </p>


        <?php if ($result): ?>

            <?php
            $isFraud = strtoupper((string) $result['prediction']) === 'FRAUD';

            $fraudProbability = (float) $result['fraud_percentage'];
            $fraudProbability = max(0, min(100, $fraudProbability));
            ?>

            <div class="result-placeholder">

                <div class="result-icon <?= $isFraud ? 'fraud-result' : 'legitimate-result' ?>">

                    <?= $isFraud ? '⚠' : '✓' ?>

                </div>


                <span class="result-label">
                    MODEL CLASSIFICATION
                </span>


                <h3 class="<?= $isFraud ? 'fraud-text' : 'legitimate-text' ?>">

                    <?= $isFraud ? 'FRAUD' : 'LEGITIMATE' ?>

                </h3>


                <p>

                    <?= $isFraud
                        ? 'This transaction has been identified as potentially fraudulent.'
                        : 'This transaction has been classified as legitimate.'
                    ?>

                </p>


                <div class="fraud-probability-section">

                    <span class="probability-label">
                        Fraud Probability
                    </span>


                    <div class="probability-value">

                        <?= number_format($fraudProbability, 2) ?>%

                    </div>


                    <div class="probability-track">

                        <div
                            class="probability-fill <?= $isFraud ? 'fraud-fill' : 'legitimate-fill' ?>"
                            style="width: <?= $fraudProbability ?>%;"
                        ></div>

                    </div>

                </div>

            </div>


        <?php else: ?>

            <div class="result-placeholder">

                <div class="result-icon">
                    ⌕
                </div>

                <h3>
                    Awaiting Transaction
                </h3>

                <p>
                    Submit transaction information to see whether
                    it is fraudulent or legitimate.
                </p>

            </div>

        <?php endif; ?>

    </div>

</div>


<!-- HOW FRAUD DETECTION WORKS -->
<div class="panel information-panel">

    <h2 class="section-title">
        How Fraud Detection Works
    </h2>


    <div class="grid-3">

        <div class="process-item">

            <div class="process-number">
                01
            </div>

            <h3>
                Input Transaction
            </h3>

            <p>
                Provide the required transaction and customer information.
            </p>

        </div>


        <div class="process-item">

            <div class="process-number">
                02
            </div>

            <h3>
                AI Analysis
            </h3>

            <p>
                The trained CatBoost model evaluates transaction patterns
                using 51 features.
            </p>

        </div>


        <div class="process-item">

            <div class="process-number">
                03
            </div>

            <h3>
                Get Prediction
            </h3>

            <p>
                Receive the fraud classification and probability score.
            </p>

        </div>

    </div>

</div>


<!-- AUTO SCROLL TO RESULT AFTER PREDICTION -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const result = document.getElementById("predictionResult");

    <?php if ($result || $error): ?>

        if (result) {
            result.scrollIntoView({
                behavior: "smooth",
                block: "center"
            });
        }

    <?php endif; ?>

});
</script>


<?php include 'includes/footer.php'; ?>
