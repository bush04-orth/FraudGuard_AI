
<?php
$pageTitle = 'Dashboard';
$activePage = 'dashboard';

include 'includes/header.php';
include 'includes/sidebar.php';

/*
|--------------------------------------------------------------------------
| Model Evaluation Results
|--------------------------------------------------------------------------
| Final test results of the selected CatBoostClassifier model.
*/
$metrics = [
    [
        'name' => 'Precision',
        'value' => '85.30%',
        'icon' => '◎',
        'color' => 'blue',
        'description' => 'Fraud prediction accuracy'
    ],
    [
        'name' => 'Recall',
        'value' => '81.68%',
        'icon' => '▥',
        'color' => 'cyan',
        'description' => 'Actual fraud detected'
    ],
    [
        'name' => 'F1 Score',
        'value' => '83.45%',
        'icon' => '🏆',
        'color' => 'green',
        'description' => 'Precision and recall balance'
    ],
    [
        'name' => 'PR-AUC',
        'value' => '90.13%',
        'icon' => '↗',
        'color' => 'purple',
        'description' => 'Precision-recall performance'
    ],
];

/*
|--------------------------------------------------------------------------
| API Connection Check
|--------------------------------------------------------------------------
| Checks whether the Flask API root endpoint is reachable.
*/
$apiUrl = 'http://127.0.0.1:5000/';

$apiStatus = 'Unavailable';
$apiMessage = 'Cannot connect to the Flask API.';
$apiConnected = false;

$context = stream_context_create([
    'http' => [
        'timeout' => 2,
        'ignore_errors' => true
    ]
]);

$apiResponse = @file_get_contents($apiUrl, false, $context);

if ($apiResponse !== false) {
    $apiData = json_decode($apiResponse, true);

    if (
        is_array($apiData) &&
        isset($apiData['status']) &&
        $apiData['status'] === 'success'
    ) {
        $apiConnected = true;
        $apiStatus = 'Reachable';
        $apiMessage = 'Flask API responded successfully.';
    } else {
        $apiStatus = 'Response received';
        $apiMessage = 'API responded, but its status could not be confirmed.';
    }
}

?>

<div class="page-content">

    <!-- PAGE INTRODUCTION -->
    <section class="hero-section content-section">

        <div class="hero-content">

            <span class="hero-label">
                AI-POWERED FINANCIAL SECURITY
            </span>

            <h1>
                Intelligent Protection<br>
                for a <span>Digital World</span>
            </h1>

            <p>
                Detect fraudulent transactions, monitor financial risks
                and improve transaction security with machine learning.
            </p>

            <a href="predict.php" class="btn btn-primary">
                Detect a Transaction <span>→</span>
            </a>

        </div>

        <div class="hero-visual" aria-hidden="true">
            <div class="hero-shield">🔒</div>
            <div class="hero-orbit orbit-one"></div>
            <div class="hero-orbit orbit-two"></div>
        </div>

    </section>


    <!-- MODEL PERFORMANCE -->
    <section class="content-section">

        <div class="section-heading">
            <div>
                <h2 class="section-title">Model Performance</h2>

                <p class="section-subtitle">
                    Final test evaluation results of the selected machine learning model
                </p>
            </div>

            <span class="badge badge-success">
                Final Test Results
            </span>
        </div>

        <div class="grid-4">

            <?php foreach ($metrics as $metric): ?>

                <div class="stat-card metric-card">

                    <div class="stat-icon <?= htmlspecialchars($metric['color']) ?>">
                        <?= htmlspecialchars($metric['icon']) ?>
                    </div>

                    <div class="stat-label">
                        <?= htmlspecialchars($metric['name']) ?>
                    </div>

                    <div class="stat-value">
                        <?= htmlspecialchars($metric['value']) ?>
                    </div>

                    <div class="stat-description">
                        <?= htmlspecialchars($metric['description']) ?>
                    </div>

                    <div class="metric-source">
                        CatBoostClassifier · Test Set
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <p class="section-subtitle" style="margin-top: 12px;">
            Evaluation metrics are based on the final held-out test dataset.
        </p>

    </section>


    <!-- ANALYTICS AND SYSTEM STATUS -->
    <section class="grid-2 content-section">

        <!-- ANALYTICS -->
        <div class="panel analytics-section">

            <div class="section-heading">

                <div>
                    <h2 class="section-title">
                        Fraud Detection Analytics
                    </h2>

                    <p class="section-subtitle">
                        Illustrative transaction trend
                    </p>
                </div>

                <span class="badge badge-info">
                    Sample Data
                </span>

            </div>


            <div class="analytics-legend">

                <span>
                    <i class="legend-dot legitimate"></i>
                    Legitimate
                </span>

                <span>
                    <i class="legend-dot fraudulent"></i>
                    Fraudulent
                </span>

            </div>


            <div class="chart-container dashboard-chart">

                <svg
                    viewBox="0 0 600 220"
                    role="img"
                    aria-label="Illustrative transaction trend chart"
                    preserveAspectRatio="xMidYMid meet"
                >

                    <g
                        stroke="rgba(148,181,215,0.12)"
                        stroke-width="1"
                    >
                        <line x1="35" y1="30" x2="580" y2="30"/>
                        <line x1="35" y1="75" x2="580" y2="75"/>
                        <line x1="35" y1="120" x2="580" y2="120"/>
                        <line x1="35" y1="165" x2="580" y2="165"/>
                    </g>


                    <!-- Legitimate trend -->
                    <polyline
                        fill="none"
                        stroke="#3995ff"
                        stroke-width="3.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        points="35,105 125,82 215,94 305,52 395,75 485,60 575,35"
                    />


                    <!-- Fraudulent trend -->
                    <polyline
                        fill="none"
                        stroke="#a78bfa"
                        stroke-width="3.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        points="35,170 125,150 215,163 305,137 395,155 485,128 575,145"
                    />


                    <!-- Legitimate points -->
                    <g fill="#3995ff">
                        <circle cx="35" cy="105" r="4"/>
                        <circle cx="125" cy="82" r="4"/>
                        <circle cx="215" cy="94" r="4"/>
                        <circle cx="305" cy="52" r="4"/>
                        <circle cx="395" cy="75" r="4"/>
                        <circle cx="485" cy="60" r="4"/>
                        <circle cx="575" cy="35" r="4"/>
                    </g>


                    <!-- Fraudulent points -->
                    <g fill="#a78bfa">
                        <circle cx="35" cy="170" r="4"/>
                        <circle cx="125" cy="150" r="4"/>
                        <circle cx="215" cy="163" r="4"/>
                        <circle cx="305" cy="137" r="4"/>
                        <circle cx="395" cy="155" r="4"/>
                        <circle cx="485" cy="128" r="4"/>
                        <circle cx="575" cy="145" r="4"/>
                    </g>

                </svg>

            </div>


            <div class="chart-days">
                <span>Mon</span>
                <span>Tue</span>
                <span>Wed</span>
                <span>Thu</span>
                <span>Fri</span>
                <span>Sat</span>
                <span>Sun</span>
            </div>

            <p class="section-subtitle" style="margin-top: 15px;">
                Illustrative chart only. Live transaction analytics
                have not been connected to this chart yet.
            </p>

        </div>


        <!-- SYSTEM STATUS -->
        <div class="panel system-panel">

            <h2 class="section-title">
                System Status
            </h2>

            <p class="section-subtitle">
                Current dashboard and API availability
            </p>


            <!-- API STATUS -->
            <div class="system-status">

                <div class="status-icon">
                    <?= $apiConnected ? '✓' : '!' ?>
                </div>

                <div>
                    <strong>
                        <?= $apiConnected ? 'API Connection Active' : 'API Connection Unavailable' ?>
                    </strong>

                    <p class="section-subtitle">
                        <?= htmlspecialchars($apiMessage) ?>
                    </p>
                </div>

            </div>


            <div class="system-details">

                <div>
                    <span>Dashboard Interface</span>
                    <span class="badge badge-success">
                        Loaded
                    </span>
                </div>


                <div>
                    <span>Fraud Detection API</span>

                    <span class="badge <?= $apiConnected ? 'badge-success' : 'badge-warning' ?>">
                        <?= htmlspecialchars($apiStatus) ?>
                    </span>
                </div>


                <div>
                    <span>ML Model</span>

                    <span class="badge badge-info">
                        CatBoostClassifier
                    </span>
                </div>


                <div>
                    <span>Model Features</span>

                    <span class="badge badge-info">
                        51 Features
                    </span>
                </div>


                <div>
                    <span>Classification Threshold</span>

                    <span class="badge badge-info">
                        0.918
                    </span>
                </div>

            </div>


            <p class="section-subtitle" style="margin-top: 18px;">
                Note: API reachability is checked through its root endpoint.
                A separate live model-health endpoint is not currently available.
            </p>

        </div>

    </section>

</div>

<?php include 'includes/footer.php'; ?>
