
<?php
$pageTitle = 'Password Protection';
$activePage = 'password';

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<style>
/* =========================================
   PASSWORD PROTECTION PAGE
========================================= */

.password-page {
    padding: 30px 34px;
    max-width: 1500px;
    width: 100%;
    margin: 0 auto;
}

.password-hero {
    position: relative;
    overflow: hidden;
    padding: 30px;
    margin-bottom: 25px;
    border: 1px solid var(--border);
    border-radius: 20px;
    background: linear-gradient(
        115deg,
        rgba(24, 74, 125, 0.55),
        rgba(15, 40, 65, 0.75)
    );
}

.password-hero::after {
    content: "🔐";
    position: absolute;
    right: 55px;
    top: 25px;
    font-size: 85px;
    opacity: 0.13;
}

.password-hero .hero-label {
    display: inline-block;
    color: var(--cyan);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 12px;
}

.password-hero h1 {
    font-size: clamp(25px, 3vw, 34px);
    font-weight: 800;
    margin-bottom: 12px;
}

.password-hero h1 span {
    color: var(--primary-light);
}

.password-hero p {
    max-width: 650px;
    color: var(--text-soft);
    font-size: 13px;
    line-height: 1.8;
}

.password-grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 22px;
    margin-bottom: 22px;
}

.password-panel {
    min-width: 0;
    padding: 25px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    backdrop-filter: blur(16px);
}

.password-panel h2 {
    font-size: 17px;
    margin-bottom: 8px;
}

.password-panel .panel-description {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.7;
    margin-bottom: 22px;
}

.password-input-wrap {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 5px 7px 5px 14px;
    background: rgba(4, 15, 29, 0.7);
    border: 1px solid var(--border);
    border-radius: 11px;
}

.password-input-wrap:focus-within {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(57,149,255,0.1);
}

.password-input-wrap input {
    min-width: 0;
    flex: 1;
    padding: 11px 0;
    color: var(--text);
    background: transparent;
    border: none;
    outline: none;
    font-size: 13px;
}

.password-input-wrap input::placeholder {
    color: var(--muted);
}

.password-toggle {
    border: none;
    background: transparent;
    color: var(--primary-light);
    padding: 8px;
    font-size: 12px;
}

.strength-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 23px;
    margin-bottom: 10px;
    font-size: 12px;
}

.strength-label {
    font-weight: 700;
    color: var(--text-soft);
}

.strength-track {
    width: 100%;
    height: 8px;
    overflow: hidden;
    border-radius: 20px;
    background: rgba(148,181,215,0.12);
}

.strength-fill {
    width: 0;
    height: 100%;
    border-radius: inherit;
    transition: width 0.25s ease, background 0.25s ease;
    background: var(--danger);
}

.strength-feedback {
    margin-top: 13px;
    padding: 12px;
    border-radius: 9px;
    color: var(--text-soft);
    background: rgba(148,181,215,0.06);
    font-size: 11px;
    line-height: 1.7;
    min-height: 43px;
}

.password-checklist {
    list-style: none;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 20px;
}

.password-checklist li {
    display: flex;
    align-items: center;
    gap: 9px;
    color: var(--muted);
    font-size: 11px;
}

.password-checklist li .check-icon {
    width: 19px;
    height: 19px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 50%;
    background: rgba(148,181,215,0.1);
    font-size: 11px;
}

.password-checklist li.passed {
    color: var(--success);
}

.password-checklist li.passed .check-icon {
    background: rgba(53,211,154,0.13);
}

.generator-output {
    display: flex;
    gap: 8px;
    margin-bottom: 19px;
}

.generator-output input {
    min-width: 0;
    flex: 1;
    padding: 13px;
    color: var(--cyan);
    background: rgba(4,15,29,0.75);
    border: 1px solid var(--border);
    border-radius: 9px;
    font-size: 12px;
    letter-spacing: 1px;
}

.password-btn {
    padding: 11px 15px;
    border: 1px solid transparent;
    border-radius: 9px;
    color: white;
    background: linear-gradient(135deg, #277ee8, #239cbf);
    font-size: 11px;
    font-weight: 700;
    transition: 0.2s ease;
}

.password-btn:hover {
    filter: brightness(1.15);
    transform: translateY(-1px);
}

.password-btn.secondary {
    color: var(--text-soft);
    background: rgba(148,181,215,0.09);
    border-color: var(--border);
}

.generator-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}

.option-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
    color: var(--text-soft);
    font-size: 12px;
}

.option-row input[type="range"] {
    width: 48%;
    accent-color: var(--primary);
}

.option-row input[type="checkbox"] {
    accent-color: var(--primary);
    width: 15px;
    height: 15px;
}

.length-value {
    color: var(--cyan);
    font-weight: 700;
}

.security-tips {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.security-tip {
    padding: 19px;
    border: 1px solid var(--border);
    border-radius: 13px;
    background: var(--surface-light);
}

.security-tip .tip-icon {
    font-size: 22px;
    margin-bottom: 12px;
}

.security-tip h3 {
    font-size: 12px;
    margin-bottom: 8px;
}

.security-tip p {
    color: var(--muted);
    font-size: 11px;
    line-height: 1.8;
}

.privacy-note {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 15px;
    margin-top: 20px;
    border: 1px solid rgba(53,211,154,0.2);
    border-radius: 11px;
    background: rgba(53,211,154,0.06);
}

.privacy-note span {
    font-size: 18px;
}

.privacy-note p {
    color: var(--text-soft);
    font-size: 11px;
    line-height: 1.8;
}

.privacy-note strong {
    color: var(--success);
}

@media(max-width: 1050px) {
    .password-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 700px) {
    .password-page {
        padding: 20px 15px;
    }

    .password-hero {
        padding: 23px;
    }

    .password-hero::after {
        right: 15px;
        font-size: 55px;
    }

    .password-panel {
        padding: 19px;
    }

    .password-checklist {
        grid-template-columns: 1fr;
    }

    .security-tips {
        grid-template-columns: 1fr;
    }

    .generator-output {
        flex-direction: column;
    }

    .generator-output input {
        width: 100%;
    }
}
</style>

<section class="page-content">

    <div class="password-page">

        <!-- PAGE INTRODUCTION -->
        <section class="password-hero">

            <span class="hero-label">
                PERSONAL SECURITY CENTER
            </span>

            <h1>
                Password <span>Protection</span>
            </h1>

            <p>
                Strengthen your digital security with password strength
                analysis, secure password generation and practical
                security recommendations.
            </p>

        </section>


        <!-- PASSWORD CHECKER AND GENERATOR -->
        <section class="password-grid">

            <!-- PASSWORD STRENGTH CHECKER -->
            <div class="password-panel">

                <h2>🔍 Password Strength Checker</h2>

                <p class="panel-description">
                    Enter a password to evaluate its basic security
                    characteristics. Your password stays in this browser.
                </p>

                <div class="password-input-wrap">

                    <input
                        type="password"
                        id="passwordInput"
                        placeholder="Enter a password to check"
                        autocomplete="new-password"
                        spellcheck="false"
                        maxlength="128"
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword"
                    >
                        Show
                    </button>

                </div>

                <div class="strength-header">

                    <span>Strength Level</span>

                    <span
                        class="strength-label"
                        id="strengthLabel"
                        aria-live="polite"
                    >
                        Not checked
                    </span>

                </div>

                <div class="strength-track">
                    <div
                        class="strength-fill"
                        id="strengthFill"
                    ></div>
                </div>

                <div
                    class="strength-feedback"
                    id="strengthFeedback"
                    aria-live="polite"
                >
                    Enter a password to see its security assessment.
                </div>

                <ul class="password-checklist">

                    <li id="checkLength">
                        <span class="check-icon">○</span>
                        At least 12 characters
                    </li>

                    <li id="checkUpper">
                        <span class="check-icon">○</span>
                        Uppercase letter (A-Z)
                    </li>

                    <li id="checkLower">
                        <span class="check-icon">○</span>
                        Lowercase letter (a-z)
                    </li>

                    <li id="checkNumber">
                        <span class="check-icon">○</span>
                        Number (0-9)
                    </li>

                    <li id="checkSymbol">
                        <span class="check-icon">○</span>
                        Special character
                    </li>

                </ul>

            </div>


            <!-- PASSWORD GENERATOR -->
            <div class="password-panel">

                <h2>⚡ Secure Password Generator</h2>

                <p class="panel-description">
                    Generate a random password using your selected
                    length and character options.
                </p>

                <div class="generator-output">

                    <input
                        type="text"
                        id="generatedPassword"
                        placeholder="Your generated password"
                        readonly
                        aria-label="Generated password"
                    >

                    <button
                        type="button"
                        class="password-btn secondary"
                        id="copyPassword"
                    >
                        Copy
                    </button>

                </div>

                <div class="option-row">

                    <label for="passwordLength">
                        Password Length
                    </label>

                    <span
                        class="length-value"
                        id="lengthValue"
                    >
                        20
                    </span>

                </div>

                <div class="option-row">

                    <input
                        type="range"
                        id="passwordLength"
                        min="12"
                        max="40"
                        value="20"
                    >

                </div>

                <div class="option-row">
                    <label for="includeUpper">Uppercase letters (A-Z)</label>
                    <input type="checkbox" id="includeUpper" checked>
                </div>

                <div class="option-row">
                    <label for="includeLower">Lowercase letters (a-z)</label>
                    <input type="checkbox" id="includeLower" checked>
                </div>

                <div class="option-row">
                    <label for="includeNumbers">Numbers (0-9)</label>
                    <input type="checkbox" id="includeNumbers" checked>
                </div>

                <div class="option-row">
                    <label for="includeSymbols">Special characters</label>
                    <input type="checkbox" id="includeSymbols" checked>
                </div>

                <div class="generator-actions">

                    <button
                        type="button"
                        class="password-btn"
                        id="generatePassword"
                    >
                        Generate Password ↻
                    </button>

                    <button
                        type="button"
                        class="password-btn secondary"
                        id="clearGenerated"
                    >
                        Clear
                    </button>

                </div>

            </div>

        </section>


        <!-- SECURITY TIPS -->
        <section class="content-section">

            <div class="section-heading">
                <div>
                    <h2 class="section-title">
                        Essential Password Security Tips
                    </h2>

                    <p class="section-subtitle">
                        Follow these practices to protect your online accounts.
                    </p>
                </div>
            </div>

            <div class="security-tips">

                <div class="security-tip">

                    <div class="tip-icon">🔑</div>

                    <h3>Use Unique Passwords</h3>

                    <p>
                        Avoid reusing the same password across multiple
                        websites and financial accounts.
                    </p>

                </div>

                <div class="security-tip">

                    <div class="tip-icon">🛡️</div>

                    <h3>Enable Two-Factor Authentication</h3>

                    <p>
                        Add an extra verification step to protect
                        important accounts from unauthorized access.
                    </p>

                </div>

                <div class="security-tip">

                    <div class="tip-icon">⚠️</div>

                    <h3>Avoid Phishing Attacks</h3>

                    <p>
                        Never enter your password through suspicious
                        links, unexpected emails or unknown websites.
                    </p>

                </div>

                <div class="security-tip">

                    <div class="tip-icon">🔒</div>

                    <h3>Use a Password Manager</h3>

                    <p>
                        Consider a reputable password manager to create
                        and store unique passwords securely.
                    </p>

                </div>

                <div class="security-tip">

                    <div class="tip-icon">📱</div>

                    <h3>Protect Your Devices</h3>

                    <p>
                        Keep your operating system, browser and
                        security software updated.
                    </p>

                </div>

                <div class="security-tip">

                    <div class="tip-icon">👁️</div>

                    <h3>Monitor Account Activity</h3>

                    <p>
                        Review account sign-in notifications and
                        investigate unfamiliar login activity.
                    </p>

                </div>

            </div>

        </section>


        <!-- PRIVACY NOTICE -->
        <div class="privacy-note">

            <span>🛡️</span>

            <p>
                <strong>Privacy Notice:</strong>
                Password strength checking and password generation
                are performed locally in your browser. This page does
                not send entered or generated passwords to the Flask
                API or save them in the FraudGuard AI database.
            </p>

        </div>

    </div>

</section>

<script>
(function () {

    "use strict";

    const passwordInput = document.getElementById("passwordInput");
    const togglePassword = document.getElementById("togglePassword");

    const strengthLabel = document.getElementById("strengthLabel");
    const strengthFill = document.getElementById("strengthFill");
    const strengthFeedback = document.getElementById("strengthFeedback");

    const checks = {
        length: document.getElementById("checkLength"),
        upper: document.getElementById("checkUpper"),
        lower: document.getElementById("checkLower"),
        number: document.getElementById("checkNumber"),
        symbol: document.getElementById("checkSymbol")
    };

    // =====================================
    // PASSWORD STRENGTH CHECKER
    // =====================================

    function updateCheck(element, passed) {

        element.classList.toggle("passed", passed);

        const icon = element.querySelector(".check-icon");

        icon.textContent = passed ? "✓" : "○";
    }

    function checkPasswordStrength() {

        const password = passwordInput.value;

        if (!password) {

            strengthLabel.textContent = "Not checked";
            strengthFill.style.width = "0%";

            strengthFeedback.textContent =
                "Enter a password to see its security assessment.";

            Object.values(checks).forEach(function (element) {
                updateCheck(element, false);
            });

            return;
        }

        const results = {
            length: password.length >= 12,
            upper: /[A-Z]/.test(password),
            lower: /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            symbol: /[^A-Za-z0-9]/.test(password)
        };

        Object.keys(results).forEach(function (key) {
            updateCheck(checks[key], results[key]);
        });

        const score = Object.values(results).filter(Boolean).length;

        let label = "";
        let color = "";
        let feedback = "";
        let percentage = 0;

        if (score <= 1) {

            label = "Very Weak";
            color = "#ff647c";
            feedback = "This password is highly vulnerable. Use a longer and more varied password.";
            percentage = 20;

        } else if (score === 2) {

            label = "Weak";
            color = "#ff8b65";
            feedback = "Your password needs improvement. Add more character types and increase its length.";
            percentage = 40;

        } else if (score === 3) {

            label = "Fair";
            color = "#f6b94b";
            feedback = "A moderate password. Improve it with additional character types and length.";
            percentage = 60;

        } else if (score === 4) {

            label = "Strong";
            color = "#3995ff";
            feedback = "Good password characteristics. Consider using a longer unique password.";
            percentage = 80;

        } else {

            label = "Very Strong";
            color = "#35d39a";
            feedback = "All five basic security checks passed. Keep this password unique and private.";
            percentage = 100;

        }

        strengthLabel.textContent = label;
        strengthLabel.style.color = color;

        strengthFill.style.width = percentage + "%";
        strengthFill.style.background = color;

        strengthFeedback.textContent = feedback;
    }

    passwordInput.addEventListener("input", checkPasswordStrength);

    togglePassword.addEventListener("click", function () {

        const isHidden = passwordInput.type === "password";

        passwordInput.type = isHidden ? "text" : "password";

        togglePassword.textContent = isHidden ? "Hide" : "Show";

    });


    // =====================================
    // SECURE RANDOM PASSWORD GENERATOR
    // =====================================

    const lengthInput = document.getElementById("passwordLength");
    const lengthValue = document.getElementById("lengthValue");

    const generatedPassword =
        document.getElementById("generatedPassword");

    const generateButton =
        document.getElementById("generatePassword");

    const copyButton =
        document.getElementById("copyPassword");

    const clearButton =
        document.getElementById("clearGenerated");

    const characterSets = {

        upper: "ABCDEFGHJKLMNPQRSTUVWXYZ",
        lower: "abcdefghijkmnopqrstuvwxyz",
        numbers: "23456789",
        symbols: "!@#$%^&*()-_=+[]{}?"

    };

    // Use the browser's cryptographically secure random source.
    function secureRandomIndex(max) {

        if (!window.crypto || !window.crypto.getRandomValues) {
            throw new Error("Secure random generation is unavailable.");
        }

        const limit = Math.floor(256 / max) * max;
        const randomArray = new Uint8Array(1);

        let value;

        do {
            window.crypto.getRandomValues(randomArray);
            value = randomArray[0];
        } while (value >= limit);

        return value % max;
    }

    function secureShuffle(array) {

        for (let i = array.length - 1; i > 0; i--) {

            const j = secureRandomIndex(i + 1);

            [array[i], array[j]] = [array[j], array[i]];

        }

        return array;
    }

    lengthInput.addEventListener("input", function () {
        lengthValue.textContent = lengthInput.value;
    });

    function generateSecurePassword() {

        const selectedSets = [];

        if (document.getElementById("includeUpper").checked) {
            selectedSets.push(characterSets.upper);
        }

        if (document.getElementById("includeLower").checked) {
            selectedSets.push(characterSets.lower);
        }

        if (document.getElementById("includeNumbers").checked) {
            selectedSets.push(characterSets.numbers);
        }

        if (document.getElementById("includeSymbols").checked) {
            selectedSets.push(characterSets.symbols);
        }

        if (selectedSets.length === 0) {

            alert("Please select at least one character type.");
            return;

        }

        const length = Number(lengthInput.value);

        if (length < 12 || length > 40) {
            alert("Password length must be between 12 and 40.");
            return;
        }

        if (length < selectedSets.length) {
            alert("Increase the password length to match your selected options.");
            return;
        }

        try {

            const passwordCharacters = [];

            // Ensure at least one character from every selected set.
            selectedSets.forEach(function (set) {

                passwordCharacters.push(
                    set[secureRandomIndex(set.length)]
                );

            });

            const combinedCharacters = selectedSets.join("");

            while (passwordCharacters.length < length) {

                passwordCharacters.push(
                    combinedCharacters[
                        secureRandomIndex(combinedCharacters.length)
                    ]
                );

            }

            secureShuffle(passwordCharacters);

            generatedPassword.value = passwordCharacters.join("");

        } catch (error) {

            generatedPassword.value = "";

            alert(
                "Secure password generation is unavailable in this browser."
            );

        }

    }

    generateButton.addEventListener(
        "click",
        generateSecurePassword
    );


    // =====================================
    // COPY GENERATED PASSWORD
    // =====================================

    copyButton.addEventListener("click", async function () {

        const password = generatedPassword.value;

        if (!password) {

            alert("Generate a password first.");
            return;

        }

        try {

            await navigator.clipboard.writeText(password);

            copyButton.textContent = "Copied!";

            setTimeout(function () {
                copyButton.textContent = "Copy";
            }, 1500);

        } catch (error) {

            generatedPassword.select();

            const copied = document.execCommand("copy");

            if (copied) {

                copyButton.textContent = "Copied!";

                setTimeout(function () {
                    copyButton.textContent = "Copy";
                }, 1500);

            } else {

                alert("Copy failed. Please copy the password manually.");

            }

        }

    });


    // =====================================
    // CLEAR GENERATED PASSWORD
    // =====================================

    clearButton.addEventListener("click", function () {

        generatedPassword.value = "";
        copyButton.textContent = "Copy";

    });

})();
</script>

<?php include 'includes/footer.php'; ?>
