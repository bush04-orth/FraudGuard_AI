
<?php
$pageTitle = 'Transaction Detection';
$activePage = 'predict';

$result = null;
$error = null;

// Load dataset city list
$cityOptions = json_decode(
    file_get_contents(__DIR__ . '/cities.json'),
    true
) ?? [];

// Handle prediction form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Separate selected City and State
    if (!empty($_POST['city']) && strpos($_POST['city'], '|') !== false) {

        $selectedLocation = explode('|', $_POST['city'], 2);

        $_POST['city'] = trim($selectedLocation[0]);
        $_POST['state'] = trim($selectedLocation[1]);
    }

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

                if (!empty($curlError)) {
                    $error .= ' Details: ' . $curlError;
                }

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

                    if (
                        isset($apiResult['errors']) &&
                        is_array($apiResult['errors']) &&
                        !empty($apiResult['errors'])
                    ) {
                        $error .= ' Details: ' . implode(' | ', $apiResult['errors']);
                    }
                }
            }
        }
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<section class="page-content predict-page">

    <!-- TRANSACTION DETECTION HERO HEADER -->
    <section class="transactions-hero detection-hero">

        <div class="transactions-hero-content">

            <span class="transactions-hero-label">
                INTELLIGENT FRAUD PREVENTION
            </span>

            <h1>
                Transaction <span>Detection</span>
            </h1>

            <p>
                Analyze financial transactions with FraudGuard AI.
                Detect suspicious activities, assess fraud risk and
                protect every transaction with intelligent machine learning.
            </p>

        </div>

        <div class="transactions-hero-icon">
            <span>⌕</span>
        </div>

    </section>


    <!-- MAIN LAYOUT -->
    <div class="predict-layout">

        <!-- LEFT: TRANSACTION FORM -->
        <div class="panel predict-form-panel">

            <div class="predict-panel-heading">

                <div>
                    <h2 class="section-title">
                        Transaction Analysis
                    </h2>

                    <p class="section-subtitle">
                        Provide the required information to analyze a transaction.
                    </p>
                </div>

                <span class="predict-step-badge">
                    15 Required Fields
                </span>

            </div>


            <?php if ($error): ?>

                <div class="alert alert-warning predict-alert">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>


            <form method="POST" action="predict.php" id="predictionForm">

                <!-- SECTION 1 -->
                <div class="predict-form-section">

                    <div class="predict-section-heading">

                        <div class="predict-section-icon">↗</div>

                        <div>
                            <h3>Transaction Details</h3>
                            <p>Basic information about the transaction</p>
                        </div>

                    </div>


                    <div class="predict-fields-grid">

                        <div class="form-group">

                            <label for="customer_id">Customer ID</label>

                            <input
                                type="text"
                                id="customer_id"
                                name="customer_id"
                                class="form-control"
                                placeholder="FG_CUSTOMER_001"
                                maxlength="100"
                                value="<?= htmlspecialchars($_POST['customer_id'] ?? '') ?>"
                                required
                            >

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

                            <label for="amount">Transaction Amount ($)</label>

                            <input
                                type="number"
                                id="amount"
                                name="amount"
                                class="form-control"
                                step="0.01"
                                min="0"
                                placeholder="250.50"
                                value="<?= htmlspecialchars($_POST['amount'] ?? '') ?>"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="category">Transaction Category</label>

                            <select
                                id="category"
                                name="category"
                                class="form-control"
                                required
                            >

                                <option value="">Select Category</option>

                                <?php
                                $categories = [
                                    'misc_net',
                                    'grocery_pos',
                                    'entertainment',
                                    'gas_transport',
                                    'misc_pos',
                                    'grocery_net',
                                    'shopping_net',
                                    'shopping_pos',
                                    'food_dining',
                                    'personal_care',
                                    'health_fitness',
                                    'travel',
                                    'kids_pets',
                                    'home'
                                ];
                                ?>

                                <?php foreach ($categories as $category): ?>

                                    <option
                                        value="<?= htmlspecialchars($category) ?>"
                                        <?= (($_POST['category'] ?? '') === $category) ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $category))) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>

                </div>


                <!-- SECTION 2 -->
                <div class="predict-form-section">

                    <div class="predict-section-heading">

                        <div class="predict-section-icon">♙</div>

                        <div>
                            <h3>Customer & Merchant Details</h3>
                            <p>Customer profile and merchant information</p>
                        </div>

                    </div>


                    <div class="predict-fields-grid">

                        <div class="form-group">

                            <label for="gender">Customer Gender</label>

                            <select
                                id="gender"
                                name="gender"
                                class="form-control"
                                required
                            >

                                <option value="">Select Gender</option>

                                <option
                                    value="F"
                                    <?= (($_POST['gender'] ?? '') === 'F') ? 'selected' : '' ?>
                                >
                                    Female
                                </option>

                                <option
                                    value="M"
                                    <?= (($_POST['gender'] ?? '') === 'M') ? 'selected' : '' ?>
                                >
                                    Male
                                </option>

                            </select>

                        </div>


                        <div class="form-group">

                            <label for="dob">Date of Birth</label>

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

                            <label for="city">City</label>

                            <select
                                id="city"
                                name="city"
                                class="form-control"
                                required
                            >

                                <option value="">Select a city</option>

                                <?php foreach ($cityOptions as $city): ?>

                                    <?php
                                    $cityValue = $city['city'] . '|' . $city['state'];

                                    $selectedCity =
                                        (($_POST['city'] ?? '') === $city['city']);
                                    ?>

                                    <option
                                        value="<?= htmlspecialchars($cityValue) ?>"
                                        <?= $selectedCity ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($city['city'] . ', ' . $city['state']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="form-group">

                            <label for="state">State Code (USA)</label>

                            <input
                                type="text"
                                id="state"
                                name="state"
                                class="form-control"
                                maxlength="2"
                                placeholder="Auto-selected from city"
                                value="<?= htmlspecialchars($_POST['state'] ?? '') ?>"
                                readonly
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="city_pop">City Population</label>

                            <input
                                type="number"
                                id="city_pop"
                                name="city_pop"
                                class="form-control"
                                min="0"
                                step="1"
                                placeholder="850000"
                                value="<?= htmlspecialchars($_POST['city_pop'] ?? '') ?>"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="merchant">Merchant</label>

                            <input
                                type="text"
                                id="merchant"
                                name="merchant"
                                class="form-control"
                                placeholder="Merchant name"
                                value="<?= htmlspecialchars($_POST['merchant'] ?? '') ?>"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="job">Customer Occupation</label>

                            <input
                                type="text"
                                id="job"
                                name="job"
                                class="form-control"
                                placeholder="Software Engineer"
                                value="<?= htmlspecialchars($_POST['job'] ?? '') ?>"
                                required
                            >

                        </div>

                    </div>

                </div>


                <!-- SECTION 3 -->
                <div class="predict-form-section">

                    <div class="predict-section-heading">

                        <div class="predict-section-icon">⌖</div>

                        <div>
                            <h3>Location Information</h3>
                            <p>Customer and merchant geographic coordinates</p>
                        </div>

                    </div>


                    <div class="predict-fields-grid">

                        <div class="form-group">

                            <label for="lat">Customer Latitude</label>

                            <input
                                type="number"
                                id="lat"
                                name="lat"
                                class="form-control"
                                step="any"
                                placeholder="40.7128"
                                value="<?= htmlspecialchars($_POST['lat'] ?? '') ?>"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="longitude">Customer Longitude</label>

                            <input
                                type="number"
                                id="longitude"
                                name="longitude"
                                class="form-control"
                                step="any"
                                placeholder="-74.0060"
                                value="<?= htmlspecialchars($_POST['longitude'] ?? '') ?>"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="merch_lat">Merchant Latitude</label>

                            <input
                                type="number"
                                id="merch_lat"
                                name="merch_lat"
                                class="form-control"
                                step="any"
                                placeholder="40.7580"
                                value="<?= htmlspecialchars($_POST['merch_lat'] ?? '') ?>"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="merch_long">Merchant Longitude</label>

                            <input
                                type="number"
                                id="merch_long"
                                name="merch_long"
                                class="form-control"
                                step="any"
                                placeholder="-73.9855"
                                value="<?= htmlspecialchars($_POST['merch_long'] ?? '') ?>"
                                required
                            >

                        </div>

                    </div>

                </div>


                <button
                    type="submit"
                    class="btn btn-primary prediction-button"
                    id="predictionButton"
                >
                    Analyze Transaction
                </button>

                <p class="predict-form-note">
                    Your transaction details will be processed by the FraudGuard AI
                    machine learning model.
                </p>

            </form>

        </div>


        <!-- RIGHT: PREDICTION RESULT -->
        <div class="panel predict-result-panel">

            <div class="predict-panel-heading">

                <div>
                    <h2 class="section-title">
                        Prediction Result
                    </h2>

                    <p class="section-subtitle">
                        AI-powered transaction risk assessment
                    </p>
                </div>

                <span class="predict-step-badge">
                    Live Analysis
                </span>

            </div>


            <?php if ($result): ?>

                <?php
                $isFraud = ($result['prediction'] === 'FRAUD');

                $fraudPercentage = max(
                    0,
                    min(100, (float) $result['fraud_percentage'])
                );

                $thresholdPercentage = isset($result['threshold'])
                    ? ((float) $result['threshold'] * 100)
                    : null;
                ?>


                <div class="prediction-result-content <?= $isFraud ? 'fraud' : 'legitimate' ?>">

                    <div class="prediction-result-icon">
                        <?= $isFraud ? '!' : '✓' ?>
                    </div>

                    <span class="prediction-result-label">
                        FRAUD DETECTION RESULT
                    </span>

                    <h3>
                        <?= $isFraud ? 'Potential Fraud' : 'Legitimate' ?>
                    </h3>

                    <p class="prediction-result-description">
                        <?= $isFraud
                            ? 'The model has identified this transaction as potentially fraudulent.'
                            : 'The model has not detected fraudulent activity in this transaction.'
                        ?>
                    </p>

                </div>


                <!-- FRAUD PROBABILITY -->
                <div class="fraud-probability">

                    <div class="probability-heading">

                        <span>Fraud Probability</span>

                        <strong>
                            <?= number_format($fraudPercentage, 2) ?>%
                        </strong>

                    </div>


                    <div class="probability-track">

                        <div
                            class="probability-fill"
                            style="width: <?= $fraudPercentage ?>%;"
                        ></div>

                    </div>

                </div>


                <!-- RESULT METADATA -->
                <div class="prediction-metadata">

                    <div>
                        <span>Fraud Detected</span>
                        <strong><?= $isFraud ? 'YES' : 'NO' ?></strong>
                    </div>

                    <div>
                        <span>Transaction Status</span>
                        <strong><?= $isFraud ? 'HIGH RISK' : 'LEGITIMATE' ?></strong>
                    </div>

                    <div>
                        <span>ML Model</span>
                        <strong>
                            <?= htmlspecialchars($result['model'] ?? 'CatBoostClassifier') ?>
                        </strong>
                    </div>

                    <div>
                        <span>Decision Threshold</span>
                        <strong>
                            <?= $thresholdPercentage !== null
                                ? number_format($thresholdPercentage, 2) . '%'
                                : 'N/A'
                            ?>
                        </strong>
                    </div>

                    <div>
                        <span>Features Analyzed</span>
                        <strong>
                            <?= htmlspecialchars((string) ($result['features_used'] ?? 'N/A')) ?>
                        </strong>
                    </div>

                    <div>
                        <span>Transaction ID</span>
                        <strong class="transaction-id">
                            <?= htmlspecialchars($result['transaction_id'] ?? 'N/A') ?>
                        </strong>
                    </div>

                </div>


                <div class="result-disclaimer">
                    <strong>Important:</strong>
                    FraudGuard AI provides a machine learning-based risk prediction.
                    A legitimate result does not guarantee that a transaction is
                    completely safe. Further verification may be required.
                </div>


            <?php else: ?>

                <div class="result-empty-state">

                    <div class="result-icon">⌕</div>

                    <h3>Awaiting Analysis</h3>

                    <p>
                        Your prediction result will appear here after you
                        submit the transaction details for analysis.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>


<?php if ($result): ?>

<div class="fg-modal-overlay" id="fraudResultModal">

    <div class="fg-modal-box <?= $isFraud ? 'fg-fraud' : 'fg-safe' ?>">

        <button type="button" class="fg-modal-close" id="closeFraudModal">
            &times;
        </button>

        <div class="fg-modal-icon">
            <?= $isFraud ? '!' : '✓' ?>
        </div>

        <span class="fg-modal-eyebrow">
            FRAUDGUARD AI · ANALYSIS COMPLETE
        </span>

        <h2>
            <?= $isFraud ? 'Fraud Detected!' : 'Transaction Safe!' ?>
        </h2>

        <p class="fg-modal-message">
            <?= $isFraud
                ? 'Our AI model has identified this transaction as potentially fraudulent.'
                : 'Our AI model has not detected fraudulent activity in this transaction.'
            ?>
        </p>

        <div class="fg-modal-probability">
            <span>Fraud Probability</span>
            <strong><?= number_format($fraudPercentage, 2) ?>%</strong>
        </div>

        <button type="button" class="fg-modal-report-btn" id="viewFraudReport">
            View Full Report <span>→</span>
        </button>

        <p class="fg-modal-note">
            AI-based risk assessment · Not a guarantee
        </p>

    </div>

</div>

<?php endif; ?>


<!-- CITY AND STATE SELECTION + MODAL CONTROLS -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const citySelect = document.getElementById('city');
    const stateInput = document.getElementById('state');

    function updateState() {

        const selectedValue = citySelect.value;

        if (selectedValue && selectedValue.includes('|')) {

            const locationParts = selectedValue.split('|');

            stateInput.value = locationParts[1] || '';

        } else {

            stateInput.value = '';

        }
    }

    citySelect.addEventListener('change', updateState);

    // Restore state when the page reloads after form submission
    updateState();


    // FraudGuard AI Result Modal Controls
    const resultModal = document.getElementById('fraudResultModal');
    const closeModalButton = document.getElementById('closeFraudModal');
    const viewReportButton = document.getElementById('viewFraudReport');
    const resultPanel = document.querySelector('.predict-result-panel');

    function closeResultModal() {

        if (resultModal) {
            resultModal.classList.add('fg-modal-hidden');
        }
    }

    if (closeModalButton) {
        closeModalButton.addEventListener('click', closeResultModal);
    }

    if (viewReportButton) {

        viewReportButton.addEventListener('click', function () {

            closeResultModal();

            if (resultPanel) {
                resultPanel.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        });
    }

    if (resultModal) {

        resultModal.addEventListener('click', function (event) {

            if (event.target === resultModal) {
                closeResultModal();
            }
        });
    }


    // Prevent repeated submission while analysis is processing
    const predictionForm = document.getElementById('predictionForm');
    const predictionButton = document.getElementById('predictionButton');

    predictionForm.addEventListener('submit', function () {

        predictionButton.disabled = true;
        predictionButton.textContent = 'Analyzing Transaction...';

    });

});
</script>


<?php include 'includes/footer.php'; ?>
