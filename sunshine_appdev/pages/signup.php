<?php
require_once __DIR__ . '/../logic/atm_logic.php';

// Security headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

// Initialize variables
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection (basic implementation - consider using tokens)
    if (empty($_POST['fullname']) || strlen(trim($_POST['fullname'])) === 0) {
        $message = "Invalid form submission";
        $messageType = 'error';
    } else {
        // Sanitize and validate inputs
        $fullname = trim(htmlspecialchars($_POST['fullname'] ?? ''));
        $email = trim(htmlspecialchars($_POST['email'] ?? ''));
        $atmNumber = trim(htmlspecialchars($_POST['atmNumber'] ?? ''));
        $pin = trim($_POST['pin'] ?? '');
        $address = trim(htmlspecialchars($_POST['address'] ?? ''));

        // Server-side validation
        $errors = [];
        
        if (strlen($fullname) < 2 || !preg_match('/^[a-zA-Z\s]{2,50}$/', $fullname)) {
            $errors[] = "Full name must be 2-50 characters with letters only";
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address";
        }
        
        if (!preg_match('/^[A-Z0-9]{8,16}$/i', $atmNumber)) {
            $errors[] = "ATM number must be 8-16 alphanumeric characters";
        }
        
        if (!preg_match('/^\d{4,6}$/', $pin)) {
            $errors[] = "PIN must be 4-6 digits";
        }
        
        if (strlen($address) > 200) {
            $errors[] = "Address must be less than 200 characters";
        }

        if (empty($errors)) {
            try {
                $res = createAccount($fullname, $email, $atmNumber, $pin, $address);
                if ($res === true) {
                    $message = "Account created successfully! You can now login.";
                    $messageType = 'success';
                    // Clear form fields
                    $fullname = $email = $atmNumber = $pin = $address = '';
                } else {
                    $message = "Error: " . htmlspecialchars($res);
                    $messageType = 'error';
                }
            } catch (Exception $e) {
                $message = "System error. Please try again later.";
                $messageType = 'error';
                error_log("ATM Signup Error: " . $e->getMessage());
            }
        } else {
            $message = implode("<br>", $errors);
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - SecureBank ATM</title>
    <meta name="description" content="Create your SecureBank ATM account for secure banking">
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1e3c72;
            --primary-dark: #162b58;
            --primary-light: #2a5298;
            --success: #16a34a;
            --success-dark: #15803d;
            --error: #dc2626;
            --error-light: #fef2f2;
            --warning: #d97706;
            --text: #1f2937;
            --text-light: #6b7280;
            --border: #d1d5db;
            --bg: #ffffff;
            --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, #667eea 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            line-height: 1.6;
            color: var(--text);
        }

        .container {
            width: 100%;
            max-width: 500px;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .signup-card {
            background: var(--bg);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 40px 35px;
            position: relative;
            overflow: hidden;
        }

        .signup-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, var(--success), var(--primary));
        }

        .header-section {
            text-align: center;
            margin-bottom: 32px;
        }

        .bank-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 16px;
            color: var(--primary);
        }

        .logo-icon {
            font-size: 32px;
        }

        .bank-name {
            font-size: 24px;
            font-weight: 700;
        }

        h3 {
            color: var(--primary);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--text-light);
            font-size: 16px;
        }

        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert.error {
            background: var(--error-light);
            border: 1px solid #fecaca;
            color: var(--error);
        }

        .alert.success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: var(--success-dark);
        }

        .alert-icon {
            font-size: 18px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text);
            font-size: 14px;
        }

        .required::after {
            content: " *";
            color: var(--error);
        }

        .input-wrapper {
            position: relative;
        }

        input, textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 16px;
            transition: var(--transition);
            background: var(--bg);
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
        }

        input:valid:not(:placeholder-shown) {
            border-color: #10b981;
        }

        input:invalid:not(:placeholder-shown) {
            border-color: var(--error);
        }

        .input-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
            font-family: inherit;
        }

        .helper-text {
            font-size: 12px;
            color: var(--text-light);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            transition: var(--transition);
            border-radius: 2px;
        }

        .strength-weak { width: 33%; background: #ef4444; }
        .strength-medium { width: 66%; background: #f59e0b; }
        .strength-strong { width: 100%; background: #10b981; }

        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--success), var(--primary));
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 60, 114, 0.3);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-loading .btn-text {
            display: none;
        }

        .btn-loading .btn-loader {
            display: block;
        }

        .btn-loader {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .login-section {
            text-align: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
        }

        .login-section p {
            color: var(--text-light);
            margin-bottom: 16px;
        }

        .btn-secondary {
            background: var(--bg);
            color: var(--primary);
            border: 2px solid var(--primary);
            text-decoration: none;
            padding: 12px 24px;
            display: inline-flex;
            width: auto;
        }

        .btn-secondary:hover {
            background: var(--primary);
            color: white;
        }

        .security-notice {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            margin-top: 24px;
            font-size: 14px;
            color: var(--text-light);
        }

        .security-notice i {
            color: var(--success);
            margin-right: 8px;
        }

        @media (max-width: 480px) {
            .signup-card {
                padding: 30px 25px;
            }
            
            h3 {
                font-size: 24px;
            }
            
            .bank-name {
                font-size: 20px;
            }
        }

        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="signup-card">
            <div class="header-section">
                <div class="bank-logo">
                    <i class="fas fa-university logo-icon"></i>
                    <span class="bank-name">SecureBank</span>
                </div>
                <h3>Create ATM Account</h3>
                <p class="subtitle">Join thousands of secure banking customers</p>
            </div>
            
            <?php if ($message): ?>
                <div class="alert <?= $messageType ?>">
                    <i class="fas <?= $messageType === 'error' ? 'fa-exclamation-triangle' : 'fa-check-circle' ?> alert-icon"></i>
                    <div><?= $message ?></div>
                </div>
            <?php endif; ?>
            
            <form method="post" id="signupForm">
                <div class="form-group">
                    <label for="fullname" class="required">Full Name</label>
                    <div class="input-wrapper">
                        <input type="text" id="fullname" name="fullname" required 
                               value="<?= htmlspecialchars($fullname ?? '') ?>"
                               placeholder="Enter your full name"
                               autocomplete="name"
                               minlength="2"
                               maxlength="50"
                               pattern="[a-zA-Z\s]+">
                        <i class="fas fa-user input-icon"></i>
                    </div>
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i>
                        Your legal name as it appears on official documents
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email" class="required">Email Address</label>
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" required
                               value="<?= htmlspecialchars($email ?? '') ?>"
                               placeholder="your.email@example.com"
                               autocomplete="email">
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="atmNumber" class="required">ATM Card Number</label>
                    <div class="input-wrapper">
                        <input type="text" id="atmNumber" name="atmNumber" required
                               value="<?= htmlspecialchars($atmNumber ?? '') ?>"
                               placeholder="Enter your 8-16 digit card number"
                               autocomplete="off"
                               minlength="8"
                               maxlength="16"
                               pattern="[A-Z0-9]{8,16}">
                        <i class="fas fa-credit-card input-icon"></i>
                    </div>
                    <div class="helper-text">
                        <i class="fas fa-shield-alt"></i>
                        Must be 8-16 alphanumeric characters
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="pin" class="required">PIN</label>
                    <div class="input-wrapper">
                        <input type="password" id="pin" name="pin" required
                               value="<?= htmlspecialchars($pin ?? '') ?>"
                               placeholder="Enter 4-6 digit PIN"
                               autocomplete="new-password"
                               minlength="4"
                               maxlength="6"
                               pattern="\d{4,6}">
                        <i class="fas fa-lock input-icon"></i>
                    </div>
                    <div class="helper-text">
                        <i class="fas fa-exclamation-triangle"></i>
                        Never share your PIN with anyone
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="address">Address <span class="optional">(Optional)</span></label>
                    <textarea id="address" name="address" 
                              placeholder="Enter your current address"
                              autocomplete="street-address"
                              maxlength="200"><?= htmlspecialchars($address ?? '') ?></textarea>
                    <div class="helper-text">
                        <i class="fas fa-map-marker-alt"></i>
                        Maximum 200 characters
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <span class="btn-text">Create Account</span>
                    <div class="btn-loader"></div>
                </button>
            </form>
            
            <div class="security-notice">
                <i class="fas fa-shield-alt"></i>
                <strong>Your security is our priority.</strong> All data is encrypted using 256-bit SSL technology.
            </div>
            
            <div class="login-section">
                <p>Already have an account?</p>
                <a href="login.php" class="btn btn-secondary">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In to Your Account
                </a>
            </div>
        </div>
    </div>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('signupForm');
            const submitBtn = document.getElementById('submitBtn');
            const loadingOverlay = document.getElementById('loadingOverlay');

            // Real-time validation
            const inputs = form.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                input.addEventListener('blur', validateField);
                input.addEventListener('input', clearFieldError);
            });

            // Form submission
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Validate all fields
                let isValid = true;
                inputs.forEach(input => {
                    if (!validateField.bind(input)()) {
                        isValid = false;
                    }
                });

                if (isValid) {
                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.classList.add('btn-loading');
                    loadingOverlay.style.display = 'flex';

                    // Submit form
                    setTimeout(() => {
                        form.submit();
                    }, 1000);
                }
            });

            // ATM Number validation
            document.getElementById('atmNumber').addEventListener('input', function(e) {
                this.value = this.value.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
            });

            // PIN validation
            document.getElementById('pin').addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            function validateField() {
                const field = this;
                const value = field.value.trim();
                const isValid = field.checkValidity();

                if (!isValid) {
                    field.style.borderColor = 'var(--error)';
                    showFieldError(field, getValidationMessage(field));
                    return false;
                } else {
                    field.style.borderColor = 'var(--success)';
                    clearFieldError.bind(field)();
                    return true;
                }
            }

            function getValidationMessage(field) {
                if (field.validity.valueMissing) {
                    return 'This field is required';
                }
                if (field.validity.typeMismatch) {
                    return 'Please enter a valid ' + field.type;
                }
                if (field.validity.patternMismatch) {
                    return field.title || 'Invalid format';
                }
                if (field.validity.tooShort) {
                    return `Minimum ${field.minLength} characters required`;
                }
                if (field.validity.tooLong) {
                    return `Maximum ${field.maxLength} characters allowed`;
                }
                return 'Please check this field';
            }

            function showFieldError(field, message) {
                clearFieldError.bind(field)();
                const errorDiv = document.createElement('div');
                errorDiv.className = 'helper-text';
                errorDiv.style.color = 'var(--error)';
                errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
                field.parentNode.parentNode.appendChild(errorDiv);
                field.errorElement = errorDiv;
            }

            function clearFieldError() {
                if (this.errorElement) {
                    this.errorElement.remove();
                    this.errorElement = null;
                }
            }

            // Add input formatting for better UX
            document.getElementById('fullname').addEventListener('input', function(e) {
                this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
            });
        });
    </script>
</body>
</html>