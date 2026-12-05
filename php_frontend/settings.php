
<?php
$pageTitle = 'Settings';
$activePage = 'settings';

$apiConnected = false;
$modelName = 'CatBoostClassifier';
$modelThreshold = '0.918';
$apiMessage = 'Not connected';

$ch = curl_init('http://127.0.0.1:5000/');
if ($ch !== false) {
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 3,
        CURLOPT_CONNECTTIMEOUT => 2
    ]);
    $apiResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($apiResponse !== false && $httpCode === 200) {
        $apiConnected = true;
        $apiMessage = 'Connected';
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<style>
.settings-page {
    padding:24px;
}
.settings-heading {
    margin-bottom:24px;
}
.settings-heading h1 {
    font-size:27px;
    margin:0 0 7px;
}
.settings-heading p {
    color:var(--text-soft);
    margin:0;
}
.settings-layout {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}
.settings-card {
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:15px;
    padding:22px;
    margin-bottom:18px;
}
.settings-card h3 {
    margin:0 0 7px;
    font-size:17px;
}
.settings-description {
    color:var(--muted);
    font-size:13px;
    margin:0 0 20px;
}
.settings-field {
    margin-bottom:17px;
}
.settings-field label {
    display:block;
    font-size:13px;
    color:var(--text-soft);
    margin-bottom:8px;
}
.settings-field input,
.settings-field select {
    width:100%;
    padding:12px;
    border:1px solid var(--border);
    border-radius:9px;
    background:var(--bg-soft);
    color:var(--text);
    outline:none;
    font-size:14px;
}
.settings-field input:focus,
.settings-field select:focus {
    border-color:var(--primary);
}
.settings-option {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    padding:14px 0;
    border-bottom:1px solid var(--border);
}
.settings-option:last-child {
    border-bottom:none;
}
.settings-option strong {
    display:block;
    font-size:14px;
    margin-bottom:4px;
}
.settings-option small {
    color:var(--muted);
    font-size:12px;
}
.settings-option input[type="checkbox"] {
    width:18px;
    height:18px;
    accent-color:var(--primary);
    cursor:pointer;
}
.settings-btn {
    padding:11px 18px;
    border:0;
    border-radius:9px;
    background:var(--primary);
    color:white;
    font-weight:600;
    cursor:pointer;
}
.settings-btn.secondary {
    background:var(--surface-light);
    border:1px solid var(--border);
}
.settings-status {
    margin-top:12px;
    color:var(--success);
    font-size:13px;
    min-height:18px;
}
.settings-info-row {
    display:flex;
    justify-content:space-between;
    gap:15px;
    padding:13px 0;
    border-bottom:1px solid var(--border);
    font-size:13px;
}
.settings-info-row:last-child {
    border-bottom:none;
}
.settings-info-row span {
    color:var(--text-soft);
}
.settings-info-row strong {
    text-align:right;
}
.settings-badge {
    color:var(--success);
}
.settings-badge.offline {
    color:var(--danger);
}
.settings-note {
    color:var(--muted);
    font-size:12px;
    line-height:1.6;
    margin-top:16px;
}
@media(max-width:850px) {
    .settings-layout {
        grid-template-columns:1fr;
    }
}
@media(max-width:600px) {
    .settings-page {
        padding:15px;
    }
    .settings-heading h1 {
        font-size:23px;
    }
    .settings-card {
        padding:17px;
    }
}
</style>

<div class="page-content settings-page">

    <div class="settings-heading">
        <h1>Settings</h1>
        <p>Manage your FraudGuard AI preferences and system information</p>
    </div>

    <div class="settings-layout">

        <!-- Profile Settings -->
        <section class="settings-card">
            <h3>Profile Settings</h3>
            <p class="settings-description">
                Manage your administrator profile information.
            </p>

            <div class="settings-field">
                <label for="adminName">Administrator Name</label>
                <input type="text" id="adminName"
                       placeholder="Enter administrator name">
            </div>

            <div class="settings-field">
                <label for="adminEmail">Email Address</label>
                <input type="email" id="adminEmail"
                       placeholder="Enter email address">
            </div>

            <div class="settings-field">
                <label for="adminRole">Role</label>
                <input type="text" id="adminRole"
                       value="System Administrator" readonly>
            </div>

            <button class="settings-btn" id="saveProfile">
                Save Profile
            </button>

            <div class="settings-status" id="profileStatus"></div>
        </section>

        <!-- Appearance -->
        <section class="settings-card">
            <h3>Appearance</h3>
            <p class="settings-description">
                Customize your dashboard appearance.
            </p>

            <div class="settings-option">
                <div>
                    <strong>Dark Theme</strong>
                    <small>Use a dark dashboard appearance.</small>
                </div>
                <input type="checkbox" id="darkTheme" checked>
            </div>

            <div class="settings-option">
                <div>
                    <strong>Compact Dashboard</strong>
                    <small>Preference saved for future layout integration.</small>
                </div>
                <input type="checkbox" id="compactMode">
            </div>

            <div class="settings-status" id="appearanceStatus"></div>
        </section>

        <!-- Notifications -->
        <section class="settings-card">
            <h3>Notification Preferences</h3>
            <p class="settings-description">
                Choose which notification preferences you want.
            </p>

            <div class="settings-option">
                <div>
                    <strong>Fraud Detection Alerts</strong>
                    <small>Preference for high-risk transaction alerts.</small>
                </div>
                <input type="checkbox" id="fraudAlerts" checked>
            </div>

            <div class="settings-option">
                <div>
                    <strong>Security Notifications</strong>
                    <small>Preference for security-related notifications.</small>
                </div>
                <input type="checkbox" id="securityAlerts" checked>
            </div>

            <div class="settings-option">
                <div>
                    <strong>System Updates</strong>
                    <small>Preference for system update notifications.</small>
                </div>
                <input type="checkbox" id="systemAlerts">
            </div>

            <button class="settings-btn" id="saveNotifications">
                Save Preferences
            </button>

            <div class="settings-status" id="notificationStatus"></div>
        </section>

        <!-- System Information -->
        <section class="settings-card">
            <h3>System Information</h3>
            <p class="settings-description">
                Current FraudGuard AI system configuration.
            </p>

            <div class="settings-info-row">
                <span>Project Name</span>
                <strong>FraudGuard AI</strong>
            </div>

            <div class="settings-info-row">
                <span>ML Model</span>
                <strong><?= htmlspecialchars($modelName) ?></strong>
            </div>

            <div class="settings-info-row">
                <span>Model Threshold</span>
                <strong><?= htmlspecialchars($modelThreshold) ?></strong>
            </div>

            <div class="settings-info-row">
                <span>API Status</span>
                <strong class="settings-badge <?= $apiConnected ? '' : 'offline' ?>">
                    <?= htmlspecialchars($apiMessage) ?>
                </strong>
            </div>

            <div class="settings-info-row">
                <span>Backend</span>
                <strong>Python Flask</strong>
            </div>

            <div class="settings-info-row">
                <span>Frontend</span>
                <strong>PHP</strong>
            </div>
        </section>

    </div>

    <!-- About -->
    <section class="settings-card">
        <h3>About FraudGuard AI</h3>
        <p class="settings-description">
            An intelligent machine learning-based financial transaction
            fraud detection platform.
        </p>

        <div class="settings-info-row">
            <span>Platform</span>
            <strong>Fraud Detection System</strong>
        </div>

        <div class="settings-info-row">
            <span>Model Type</span>
            <strong>CatBoost Classifier</strong>
        </div>

        <div class="settings-info-row">
            <span>Model Features</span>
            <strong>51</strong>
        </div>

        <div class="settings-info-row">
            <span>Version</span>
            <strong>1.0.0</strong>
        </div>

        <p class="settings-note">
            Profile and notification preferences are stored in this browser.
            They are not yet connected to a server-side user account or
            notification delivery system.
        </p>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const storageKey = 'fraudguard_settings';

    const controls = [
        'adminName',
        'adminEmail',
        'darkTheme',
        'compactMode',
        'fraudAlerts',
        'securityAlerts',
        'systemAlerts'
    ];

    function getSettings() {
        try {
            return JSON.parse(localStorage.getItem(storageKey)) || {};
        } catch (error) {
            return {};
        }
    }

    function saveSettings(data) {
        try {
            localStorage.setItem(storageKey, JSON.stringify(data));
            return true;
        } catch (error) {
            return false;
        }
    }

    const saved = getSettings();

    controls.forEach(function (id) {
        const element = document.getElementById(id);

        if (saved[id] !== undefined) {
            if (element.type === 'checkbox') {
                element.checked = saved[id];
            } else {
                element.value = saved[id];
            }
        }
    });

    document.getElementById('saveProfile').addEventListener('click', function () {
        const data = getSettings();

        data.adminName = document.getElementById('adminName').value.trim();
        data.adminEmail = document.getElementById('adminEmail').value.trim();

        if (data.adminEmail &&
            !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.adminEmail)) {
            document.getElementById('profileStatus').textContent =
                'Please enter a valid email address.';
            return;
        }

        const success = saveSettings(data);

        document.getElementById('profileStatus').textContent = success
            ? 'Profile preferences saved in this browser.'
            : 'Unable to save settings in this browser.';
    });

    document.getElementById('saveNotifications').addEventListener('click', function () {
        const data = getSettings();

        ['fraudAlerts', 'securityAlerts', 'systemAlerts'].forEach(function (id) {
            data[id] = document.getElementById(id).checked;
        });

        const success = saveSettings(data);

        document.getElementById('notificationStatus').textContent = success
            ? 'Notification preferences saved in this browser.'
            : 'Unable to save preferences.';
    });

    ['darkTheme', 'compactMode'].forEach(function (id) {
        document.getElementById(id).addEventListener('change', function () {
            const data = getSettings();
            data[id] = this.checked;

            const success = saveSettings(data);

            document.getElementById('appearanceStatus').textContent = success
                ? 'Appearance preference saved.'
                : 'Unable to save preference.';
        });
    });

});
</script>

<?php include 'includes/footer.php'; ?>
