 
<?php
$pageTitle = 'Dashboard';
$activePage = 'dashboard';

include 'includes/header.php';
include 'includes/sidebar.php';

/* Model Evaluation Results */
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

/* Flask API Connection Check */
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

    <!-- HERO SECTION -->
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

         
<div class="hero-visual bank-visual" aria-hidden="true">

    <div class="bank-glow"></div>

    <div class="bank-orbit bank-orbit-one"></div>
    <div class="bank-orbit bank-orbit-two"></div>

    <svg class="bank-illustration"
         viewBox="0 0 320 220"
         xmlns="http://www.w3.org/2000/svg">

        <defs>
            <linearGradient id="bankNeon" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#42d9e8"/>
                <stop offset="55%" stop-color="#3995ff"/>
                <stop offset="100%" stop-color="#a78bfa"/>
            </linearGradient>

            <linearGradient id="bankGlass" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#173d69"/>
                <stop offset="100%" stop-color="#091a31"/>
            </linearGradient>

            <filter id="bankGlow">
                <feGaussianBlur stdDeviation="4" result="blur"/>
                <feMerge>
                    <feMergeNode in="blur"/>
                    <feMergeNode in="SourceGraphic"/>
                </feMerge>
            </filter>
        </defs>

        <!-- Bank roof -->
        <path d="M30 76 L125 27 L220 76 Z"
              fill="url(#bankGlass)"
              stroke="url(#bankNeon)"
              stroke-width="3"
              filter="url(#bankGlow)"/>

        <path d="M43 75 H207"
              stroke="#42d9e8"
              stroke-width="3"/>

        <!-- Bank building -->
        <rect x="43" y="78" width="164" height="105"
              rx="5"
              fill="url(#bankGlass)"
              stroke="#3995ff"
              stroke-width="2"/>

        <!-- Columns -->
        <g stroke="url(#bankNeon)" stroke-width="5" fill="none">
            <path d="M65 91 V165"/>
            <path d="M96 91 V165"/>
            <path d="M127 91 V165"/>
            <path d="M158 91 V165"/>
            <path d="M189 91 V165"/>
        </g>

        <!-- Building base -->
        <path d="M31 183 H220 M24 193 H228"
              stroke="#42d9e8"
              stroke-width="4"
              stroke-linecap="round"/>

        <!-- Bank sign -->
        <rect x="85" y="52" width="82" height="19"
              rx="5"
              fill="#071b34"
              stroke="#42d9e8"/>

        <text x="126" y="66"
              fill="#e8fbff"
              font-size="12"
              text-anchor="middle"
              font-weight="bold">BANK</text>

        <!-- Security shield -->
        <path d="M239 53 L278 68 V112
                 C278 143 258 160 239 170
                 C220 160 200 143 200 112
                 V68 Z"
              fill="#102f56"
              stroke="url(#bankNeon)"
              stroke-width="3"
              filter="url(#bankGlow)"/>

        <!-- Lock shackle -->
        <path d="M226 105 V93
                 C226 75 252 75 252 93 V105"
              fill="none"
              stroke="#75eaff"
              stroke-width="6"
              stroke-linecap="round"/>

        <!-- Lock body -->
        <rect x="218" y="101" width="42" height="35"
              rx="8"
              fill="url(#bankNeon)"
              stroke="#d7fbff"
              stroke-width="1.5"/>

        <circle cx="239" cy="115" r="4" fill="#07172b"/>

        <path d="M239 118 V125"
              stroke="#07172b"
              stroke-width="3"
              stroke-linecap="round"/>

    </svg>

    <span class="bank-particle particle-one"></span>
    <span class="bank-particle particle-two"></span>
    <span class="bank-particle particle-three"></span>

</div>


    </section>


    <!-- MODEL PERFORMANCE -->
    <section class="content-section">

        <div class="section-heading">

            <div>
                <h2 class="section-title">
                    Model Performance
                </h2>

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


        <!-- FRAUD ANALYTICS -->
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


            <!-- CHART LEGEND -->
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


            <!-- ANIMATED CHART -->
            <div class="chart-container dashboard-chart">

                <svg
                    viewBox="0 0 600 220"
                    role="img"
                    aria-label="Animated illustrative transaction trend chart"
                    preserveAspectRatio="xMidYMid meet"
                >

                    <defs>

                        <linearGradient
                            id="legitimateFill"
                            x1="0"
                            y1="0"
                            x2="0"
                            y2="1"
                        >
                            <stop
                                offset="0%"
                                stop-color="#3995ff"
                                stop-opacity=".18"
                            />

                            <stop
                                offset="100%"
                                stop-color="#3995ff"
                                stop-opacity="0"
                            />

                        </linearGradient>

                    </defs>


                    <!-- GRID LINES -->
                    <g
                        stroke="rgba(148,181,215,0.12)"
                        stroke-width="1"
                    >

                        <line x1="35" y1="30" x2="580" y2="30"/>

                        <line x1="35" y1="75" x2="580" y2="75"/>

                        <line x1="35" y1="120" x2="580" y2="120"/>

                        <line x1="35" y1="165" x2="580" y2="165"/>

                    </g>


                    <!-- LEGITIMATE AREA -->
                    <path
                        class="chart-area"
                        fill="url(#legitimateFill)"
                        d="
                            M35 105
                            C80 90 90 95 125 82
                            S185 105 215 94
                            S275 55 305 52
                            S365 85 395 75
                            S455 48 485 60
                            S545 40 575 35
                            L575 190 L35 190 Z
                        "
                    />


                    <!-- LEGITIMATE ANIMATED LINE -->
                    <path
                        class="chart-line chart-line-legitimate"
                        pathLength="1"
                        fill="none"
                        stroke="#3995ff"
                        stroke-width="3.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="
                            M35 105
                            C80 90 90 95 125 82
                            S185 105 215 94
                            S275 55 305 52
                            S365 85 395 75
                            S455 48 485 60
                            S545 40 575 35
                        "
                    >

                        <animate
                            attributeName="d"
                            dur="7s"
                            repeatCount="indefinite"
                            values="
                                M35 105 C80 90 90 95 125 82 S185 105 215 94 S275 55 305 52 S365 85 395 75 S455 48 485 60 S545 40 575 35;
                                M35 115 C80 75 90 100 125 95 S185 65 215 80 S275 90 305 65 S365 45 395 60 S455 90 485 75 S545 55 575 65;
                                M35 95 C80 110 90 75 125 88 S185 115 215 100 S275 65 305 80 S365 95 395 70 S455 55 485 68 S545 85 575 45;
                                M35 105 C80 90 90 95 125 82 S185 105 215 94 S275 55 305 52 S365 85 395 75 S455 48 485 60 S545 40 575 35
                            "
                        />

                    </path>


                    <!-- FRAUDULENT ANIMATED LINE -->
                    <path
                        class="chart-line chart-line-fraud"
                        pathLength="1"
                        fill="none"
                        stroke="#a78bfa"
                        stroke-width="3.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="
                            M35 170
                            C80 155 90 160 125 150
                            S185 175 215 163
                            S275 130 305 137
                            S365 165 395 155
                            S455 120 485 128
                            S545 140 575 145
                        "
                    >

                        <animate
                            attributeName="d"
                            dur="8s"
                            repeatCount="indefinite"
                            values="
                                M35 170 C80 155 90 160 125 150 S185 175 215 163 S275 130 305 137 S365 165 395 155 S455 120 485 128 S545 140 575 145;
                                M35 160 C80 175 90 145 125 160 S185 140 215 150 S275 165 305 145 S365 130 395 150 S455 155 485 138 S545 160 575 125;
                                M35 175 C80 145 90 165 125 145 S185 160 215 170 S275 145 305 155 S365 175 395 140 S455 145 485 155 S545 125 575 155;
                                M35 170 C80 155 90 160 125 150 S185 175 215 163 S275 130 305 137 S365 165 395 155 S455 120 485 128 S545 140 575 145
                            "
                        />

                    </path>


                    <!-- BLUE MOVING GLOW POINT -->
                    <circle
                        class="chart-glow-point"
                        r="5"
                        fill="#3995ff"
                    >

                        <animateMotion
                            dur="7s"
                            repeatCount="indefinite"
                            path="
                                M35 105
                                C80 90 90 95 125 82
                                S185 105 215 94
                                S275 55 305 52
                                S365 85 395 75
                                S455 48 485 60
                                S545 40 575 35
                            "
                        />

                    </circle>


                    <!-- PURPLE MOVING GLOW POINT -->
                    <circle
                        class="chart-glow-point"
                        r="5"
                        fill="#a78bfa"
                    >

                        <animateMotion
                            dur="8s"
                            repeatCount="indefinite"
                            path="
                                M35 170
                                C80 155 90 160 125 150
                                S185 175 215 163
                                S275 130 305 137
                                S365 165 395 155
                                S455 120 485 128
                                S545 140 575 145
                            "
                        />

                    </circle>

                </svg>

            </div>


            <!-- CHART DAYS -->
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
                        <?= $apiConnected
                            ? 'API Connection Active'
                            : 'API Connection Unavailable' ?>
                    </strong>

                    <p class="section-subtitle">
                        <?= htmlspecialchars($apiMessage) ?>
                    </p>

                </div>

            </div>


            <!-- SYSTEM DETAILS -->
            <div class="system-details">

                <div>

                    <span>Dashboard Interface</span>

                    <span class="badge badge-success">
                        Loaded
                    </span>

                </div>


                <div>

                    <span>Fraud Detection API</span>

                    <span class="badge <?= $apiConnected
                        ? 'badge-success'
                        : 'badge-warning' ?>">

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
