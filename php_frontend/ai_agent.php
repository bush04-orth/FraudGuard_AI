
<?php
$pageTitle = 'AI Security Agent';
$activePage = 'ai_agent';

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
    background: linear-gradient(120deg, rgba(57,149,255,.17), rgba(66,217,232,.07));
    margin-bottom: 24px;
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

.ai-notice {
    padding: 14px 18px;
    border: 1px solid rgba(246,185,75,.3);
    background: rgba(246,185,75,.08);
    border-radius: 12px;
    color: var(--warning);
    margin-bottom: 24px;
    font-size: 13px;
    line-height: 1.6;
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
}

.ai-card h3 {
    font-size: 16px;
    margin: 0 0 12px;
}

.ai-card p {
    color: var(--text-soft);
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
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

.ai-panel {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
}

.ai-panel h2 {
    font-size: 19px;
    margin: 0 0 17px;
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
}

.risk-low {
    color: var(--success);
}

.risk-medium {
    color: var(--warning);
}

.ai-recommendations {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.ai-tip {
    padding: 17px;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: var(--surface-light);
}

.ai-tip strong {
    display: block;
    margin-bottom: 7px;
    font-size: 14px;
}

.ai-tip p {
    color: var(--text-soft);
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
}

.ai-footer-note {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.7;
    margin-top: 18px;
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
}
</style>

<div class="page-content ai-page">

    <section class="ai-hero">
        <h1>AI Security Agent</h1>
        <p>
            Your intelligent security assistant for understanding
            potential financial risks, reviewing suspicious behavior
            and improving fraud prevention practices.
        </p>
    </section>

    <div class="ai-notice">
        <strong>Current Mode: Security Guidance</strong><br>
        This module currently provides predefined security guidance.
        It is not connected to a live AI chatbot or automated security
        monitoring engine.
    </div>

    <section class="ai-grid">

        <div class="ai-card">
            <div class="ai-icon">🛡️</div>
            <h3>Security Risk Assessment</h3>
            <p>
                Review common security risk factors and understand
                how they may affect financial systems.
            </p>
        </div>

        <div class="ai-card">
            <div class="ai-icon">🔍</div>
            <h3>Suspicious Activity Analysis</h3>
            <p>
                Learn about unusual transaction patterns,
                repeated failed logins and unfamiliar access behavior.
            </p>
        </div>

        <div class="ai-card">
            <div class="ai-icon">🤖</div>
            <h3>Fraud Prevention Guidance</h3>
            <p>
                Explore practical recommendations to reduce
                financial fraud and strengthen account security.
            </p>
        </div>

    </section>

    <section class="ai-panel">

        <h2>Security Risk Indicators</h2>

        <div class="risk-row">
            <span class="risk-label">Repeated Failed Login Attempts</span>
            <span class="risk-value risk-medium">Requires Review</span>
        </div>

        <div class="risk-row">
            <span class="risk-label">Unusual Transaction Amount</span>
            <span class="risk-value risk-medium">Requires Review</span>
        </div>

        <div class="risk-row">
            <span class="risk-label">Unrecognized Device or Location</span>
            <span class="risk-value risk-medium">Requires Review</span>
        </div>

        <div class="risk-row">
            <span class="risk-label">Strong Password Practices</span>
            <span class="risk-value risk-low">Recommended</span>
        </div>

        <p class="ai-footer-note">
            These are general risk indicators, not results from
            a live scan of your website or customer accounts.
        </p>

    </section>

    <section class="ai-panel">

        <h2>AI-Assisted Security Recommendations</h2>

        <div class="ai-recommendations">

            <div class="ai-tip">
                <strong>1. Monitor Transaction Patterns</strong>
                <p>
                    Review unusual transaction amounts, locations
                    and transaction frequency.
                </p>
            </div>

            <div class="ai-tip">
                <strong>2. Enable Multi-Factor Authentication</strong>
                <p>
                    Add an extra verification layer to protect
                    employee and administrator accounts.
                </p>
            </div>

            <div class="ai-tip">
                <strong>3. Review Failed Login Attempts</strong>
                <p>
                    Investigate repeated unsuccessful login attempts
                    before unauthorized access occurs.
                </p>
            </div>

            <div class="ai-tip">
                <strong>4. Protect Sensitive Information</strong>
                <p>
                    Use secure data storage, access controls
                    and encrypted communication.
                </p>
            </div>

        </div>

    </section>

</div>

<?php include 'includes/footer.php'; ?>
