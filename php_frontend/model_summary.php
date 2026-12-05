
<?php
$pageTitle = 'Model Summary';
$activePage = 'model_summary';

include 'includes/header.php';
include 'includes/sidebar.php';

$charts = [
    [
        'title' => 'Class Distribution',
        'description' => 'Distribution of legitimate and fraudulent transactions in the dataset.',
        'file' => '01_class_distribution.png'
    ],
    [
        'title' => 'Amount Distribution',
        'description' => 'Transaction amount distribution and its relationship with fraud.',
        'file' => '02_amount_distribution.png'
    ],
    [
        'title' => 'Category Fraud Analysis',
        'description' => 'Fraud patterns across different transaction categories.',
        'file' => '03_category_fraud_analysis.png'
    ],
    [
        'title' => 'Precision-Recall Threshold Analysis',
        'description' => 'Analysis of precision and recall at different classification thresholds.',
        'file' => '04_precision_recall_threshold_analysis.png'
    ],
    [
        'title' => 'Top 20 Feature Importances',
        'description' => 'The most influential features used by the trained model.',
        'file' => '05_top_20_feature_importances.png'
    ],
    [
        'title' => 'Confusion Matrix',
        'description' => 'Comparison of actual and predicted transaction classes on the test dataset.',
        'file' => '06_final_test_confusion_matrix.png'
    ]
];
?>

<style>
.model-page {
    padding: 28px;
}

.model-hero {
    padding: 28px;
    border: 1px solid var(--border);
    border-radius: 18px;
    background: linear-gradient(120deg, rgba(57,149,255,.17), rgba(66,217,232,.07));
    margin-bottom: 25px;
}

.model-hero h1 {
    font-size: 28px;
    margin: 0 0 10px;
}

.model-hero p {
    color: var(--text-soft);
    line-height: 1.7;
    margin: 0;
}

.model-overview {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 23px;
    margin-bottom: 25px;
}

.model-overview h2,
.chart-section h2 {
    font-size: 19px;
    margin: 0 0 18px;
}

.model-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

.model-info-item {
    padding: 17px;
    background: var(--surface-light);
    border: 1px solid var(--border);
    border-radius: 12px;
}

.model-info-item span {
    display: block;
    color: var(--text-soft);
    font-size: 12px;
    margin-bottom: 8px;
}

.model-info-item strong {
    font-size: 16px;
}

.metrics-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.metric-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 15px;
    padding: 19px;
}

.metric-card p {
    color: var(--text-soft);
    font-size: 12px;
    margin: 0 0 12px;
}

.metric-card h3 {
    font-size: 25px;
    margin: 0;
}

.metric-card small {
    display: block;
    color: var(--muted);
    margin-top: 8px;
    font-size: 11px;
}

.chart-section {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 23px;
    margin-bottom: 24px;
}

.chart-section > p {
    color: var(--text-soft);
    font-size: 13px;
    line-height: 1.7;
    margin: -8px 0 20px;
}

.charts-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.chart-card {
    background: var(--surface-light);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 17px;
    min-width: 0;
}

.chart-card h3 {
    font-size: 15px;
    margin: 0 0 9px;
}

.chart-card p {
    color: var(--text-soft);
    font-size: 12px;
    line-height: 1.6;
    min-height: 38px;
}

.chart-card img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: contain;
    background: #fff;
    border-radius: 9px;
    margin-top: 12px;
}

.chart-missing {
    background: rgba(255,100,124,.08);
    border: 1px dashed rgba(255,100,124,.4);
    border-radius: 9px;
    padding: 25px 12px;
    color: var(--danger);
    text-align: center;
    font-size: 12px;
}

.threshold-note {
    margin-top: 20px;
    padding: 17px;
    border-radius: 12px;
    background: rgba(57,149,255,.09);
    border: 1px solid rgba(57,149,255,.22);
    color: var(--text-soft);
    font-size: 13px;
    line-height: 1.7;
}

@media(max-width: 1100px) {
    .metrics-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media(max-width: 750px) {
    .model-page {
        padding: 16px;
    }

    .charts-grid {
        grid-template-columns: 1fr;
    }

    .model-info-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .metrics-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 450px) {
    .model-info-grid,
    .metrics-grid {
        grid-template-columns: 1fr;
    }

    .model-hero h1 {
        font-size: 23px;
    }
}
</style>

<div class="page-content model-page">

    <section class="model-hero">
        <h1>Machine Learning Model Summary</h1>
        <p>
            Explore the trained CatBoost fraud detection model,
            its evaluation performance, dataset analysis and
            important machine learning visualizations.
        </p>
    </section>

    <section class="model-overview">
        <h2>Model Overview</h2>

        <div class="model-info-grid">

            <div class="model-info-item">
                <span>Selected ML Algorithm</span>
                <strong>CatBoost Classifier</strong>
            </div>

            <div class="model-info-item">
                <span>Total Model Features</span>
                <strong>51 Features</strong>
            </div>

            <div class="model-info-item">
                <span>Classification Threshold</span>
                <strong>0.918</strong>
            </div>

            <div class="model-info-item">
                <span>Evaluation Dataset</span>
                <strong>Final Test Set</strong>
            </div>

            <div class="model-info-item">
                <span>Model Type</span>
                <strong>Supervised Learning</strong>
            </div>

            <div class="model-info-item">
                <span>Application</span>
                <strong>Financial Fraud Detection</strong>
            </div>

        </div>
    </section>

    <section class="metrics-grid">

        <div class="metric-card">
            <p>Precision</p>
            <h3>85.30%</h3>
            <small>Fraud prediction accuracy</small>
        </div>

        <div class="metric-card">
            <p>Recall</p>
            <h3>81.68%</h3>
            <small>Fraud detection coverage</small>
        </div>

        <div class="metric-card">
            <p>F1-Score</p>
            <h3>83.45%</h3>
            <small>Precision-recall balance</small>
        </div>

        <div class="metric-card">
            <p>PR-AUC</p>
            <h3>90.13%</h3>
            <small>Precision-recall performance</small>
        </div>

        <div class="metric-card">
            <p>ROC-AUC</p>
            <h3>99.74%</h3>
            <small>Class discrimination ability</small>
        </div>

    </section>

    <section class="chart-section">
        <h2>Machine Learning Visualizations</h2>
        <p>
            Original visualizations generated during the
            Google Colab machine learning workflow.
        </p>

        <div class="charts-grid">

            <?php foreach ($charts as $chart): ?>
                <?php
                    $chartPath = 'charts/' . $chart['file'];
                    $chartExists = file_exists(__DIR__ . '/' . $chartPath);
                ?>

                <div class="chart-card">
                    <h3><?= htmlspecialchars($chart['title']) ?></h3>

                    <p><?= htmlspecialchars($chart['description']) ?></p>

                    <?php if ($chartExists): ?>
                        <img
                            src="<?= htmlspecialchars($chartPath) ?>"
                            alt="<?= htmlspecialchars($chart['title']) ?>"
                            loading="lazy"
                        >
                    <?php else: ?>
                        <div class="chart-missing">
                            Chart image not found:
                            <?= htmlspecialchars($chartPath) ?>
                        </div>
                    <?php endif; ?>
                </div>

            <?php endforeach; ?>

        </div>

        <div class="threshold-note">
            <strong>Classification Threshold: 0.918</strong><br>
            The selected threshold is used by the fraud detection
            system to classify transactions based on the model's
            predicted fraud probability.
        </div>

    </section>

</div>

<?php include 'includes/footer.php'; ?>
