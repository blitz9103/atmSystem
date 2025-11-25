<?php
require_once __DIR__ . '/../logic/atm_logic.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Redirect if not logged in
if (empty($_SESSION['accountNumber'])) {
    header("Location: /pages/login.php");
    exit;
}

$fullname = $_SESSION['fullname'];
$accountNumber = $_SESSION['accountNumber'];
$balance = getBalance($accountNumber);

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $toATM = preg_replace('/\D/', '', trim($_POST['toATM'] ?? '')); // sanitize numbers only
    $amount = (float) $_POST['amount'];
    $desc = $_POST['description'] ?? null;

    // Pre-check if recipient exists
    $sql = "SELECT AccountID FROM Accounts WHERE AccountNumber = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$toATM]);
    $recipient = $stmt->fetch();

    if (!$recipient) {
        $message = "Error: Recipient account not found";
    } elseif ($amount < 100) {
        $message = "Error: Minimum transfer amount is ₱100";
    } elseif ($amount > 50000) {
        $message = "Error: Maximum transfer amount is ₱50,000 per transaction";
    } else {
        $res = transfer($accountNumber, $toATM, $amount, $desc);
        if ($res === true) {
            $message = "Transfer successful!";
            $balance = getBalance($accountNumber); // refresh balance
        } else {
            $message = "Error: " . $res;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transfer Funds - ATM System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a237e;
            --primary-light: #534bae;
            --primary-dark: #000051;
            --secondary: #00b8d4;
            --secondary-light: #62ebff;
            --secondary-dark: #0088a3;
            --success: #00c853;
            --warning: #ffab00;
            --danger: #ff1744;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --sidebar-width: 280px;
            --header-height: 70px;
            --border-radius: 12px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Layout */
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            position: fixed;
            height: 100vh;
            z-index: 100;
            transition: var(--transition);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-header h3 {
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .sidebar-header h3 i {
            color: var(--secondary);
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 14px 24px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            border-left: 4px solid transparent;
        }

        .sidebar-menu a:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: white;
            border-left-color: var(--secondary);
        }

        .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.12);
            color: white;
            border-left-color: var(--secondary);
        }

        .sidebar-menu a i {
            width: 24px;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 30px;
            transition: var(--transition);
        }

        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-light);
        }

        .page-header h1 {
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-header h1 i {
            color: var(--secondary);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
        }

        /* Cards */
        .card-custom {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            overflow: hidden;
            background-color: white;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 18px 24px;
            border-bottom: none;
        }

        .card-body-custom {
            padding: 24px;
        }

        /* Balance Card */
        .balance-card {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: var(--box-shadow);
        }

        .balance-label {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .balance-amount {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .account-number {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Form Styling */
        .form-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-control-custom {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background-color: white;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: var(--border-radius);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(26, 35, 126, 0.3);
        }

        .btn-secondary-custom {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
            padding: 12px 24px;
            border-radius: var(--border-radius);
            font-weight: 500;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            width: 100%;
            margin-top: 16px;
        }

        .btn-secondary-custom:hover {
            background-color: rgba(26, 35, 126, 0.05);
            color: var(--primary-dark);
        }

        /* Message Styling */
        .message {
            padding: 16px 20px;
            border-radius: var(--border-radius);
            margin-bottom: 24px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .message.success {
            background-color: rgba(0, 200, 83, 0.1);
            color: var(--success);
            border: 1px solid rgba(0, 200, 83, 0.2);
        }

        .message.error {
            background-color: rgba(255, 23, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(255, 23, 68, 0.2);
        }

        /* Quick Amounts */
        .quick-amounts {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .amount-btn {
            background: white;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
        }

        .amount-btn:hover {
            border-color: var(--primary);
            background-color: rgba(26, 35, 126, 0.05);
        }

        .amount-btn.active {
            border-color: var(--primary);
            background-color: rgba(26, 35, 126, 0.1);
            color: var(--primary);
            font-weight: 600;
        }

        /* Transfer Info */
        .transfer-info {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            border-left: 4px solid var(--primary);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-top: 25px;
        }

        .transfer-info h6 {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .transfer-info ul {
            margin: 0;
            padding-left: 20px;
            color: var(--primary-dark);
        }

        .transfer-info li {
            margin-bottom: 5px;
        }

        /* Recent Contacts */
        .recent-contacts {
            margin-bottom: 24px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            padding: 12px;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            margin-bottom: 10px;
            cursor: pointer;
            transition: var(--transition);
        }

        .contact-item:hover {
            border-color: var(--primary);
            background-color: rgba(26, 35, 126, 0.05);
        }

        .contact-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--warning), #ffd740);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 12px;
        }

        .contact-details {
            flex: 1;
        }

        .contact-name {
            font-weight: 600;
            margin-bottom: 2px;
        }

        .contact-account {
            font-size: 0.85rem;
            color: var(--gray);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            .quick-amounts {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .balance-amount {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            .quick-amounts {
                grid-template-columns: 1fr;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .user-info {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-university"></i> ATM SYSTEM</h3>
            </div>
            
    <div class="sidebar-menu">
        <a href="dashboard.php" class="<?= ($currentPage == 'dashboard.php') ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="withdraw.php" class="<?= ($currentPage == 'withdraw.php') ? 'active' : '' ?>">
            <i class="fas fa-money-bill"></i> Withdraw
        </a>
        <a href="deposit.php" class="<?= ($currentPage == 'deposit.php') ? 'active' : '' ?>">
            <i class="fas fa-wallet"></i> Deposit
        </a>
        <a href="transfer.php" class="<?= ($currentPage == 'transfer.php') ? 'active' : '' ?>">
            <i class="fas fa-exchange-alt"></i> Fund Transfer
        </a>
        <a href="transaction.php" class="<?= ($currentPage == 'transaction.php') ? 'active' : '' ?>">
            <i class="fas fa-clock"></i> History
        </a>
    </div>
</div>
     
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="page-header">
                <h1><i class="fas fa-exchange-alt"></i> Transfer Funds</h1>
                
                <div class="user-info">
                    <div class="user-avatar">
                        <?php 
                            // Get initials from fullname
                            $initials = '';
                            $nameParts = explode(' ', $fullname);
                            foreach($nameParts as $part) {
                                $initials .= strtoupper(substr($part, 0, 1));
                            }
                            echo substr($initials, 0, 2);
                        ?>
                    </div>
                    <div>
                        <div class="fw-bold"><?= htmlspecialchars($fullname) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($accountNumber) ?></small>
                    </div>
                </div>
            </div>
            
            <!-- Balance Card -->
            <div class="balance-card">
                <div class="balance-label">Current Balance</div>
                <div class="balance-amount">₱<?= number_format($balance, 2) ?></div>
                <div class="account-number">Account: <?= htmlspecialchars($accountNumber) ?></div>
            </div>
            
            <!-- Form Container -->
            <div class="form-container">
                <!-- Messages -->
                <?php if ($message): ?>
                    <div class="message <?= strpos($message, 'Error') === 0 ? 'error' : 'success' ?>">
                        <i class="fas <?= strpos($message, 'Error') === 0 ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>
                
                <!-- Transfer Form -->
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-paper-plane me-2"></i> Transfer Details</h5>
                    </div>
                    <div class="card-body-custom">
                        <form method="post" id="transferForm">
                            <!-- Recent Contacts (Sample Data) -->
                            <div class="form-group">
                                <label class="form-label"><i class="fas fa-users"></i> Recent Contacts</label>
                                <div class="recent-contacts">
                                    <div class="contact-item" data-account="1234567890">
                                        <div class="contact-avatar">JD</div>
                                        <div class="contact-details">
                                            <div class="contact-name">John Doe</div>
                                            <div class="contact-account">1234567890</div>
                                        </div>
                                    </div>
                                    <div class="contact-item" data-account="0987654321">
                                        <div class="contact-avatar">MS</div>
                                        <div class="contact-details">
                                            <div class="contact-name">Maria Santos</div>
                                            <div class="contact-account">0987654321</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Recipient Account -->
                            <div class="form-group">
                                <label for="toATM" class="form-label"><i class="fas fa-user-circle"></i> Recipient Account Number</label>
                                <input type="text" id="toATM" name="toATM" class="form-control-custom" placeholder="Enter recipient's account number" required>
                            </div>
                            
                            <!-- Quick Amount Selection -->
                            <div class="form-group">
                                <label class="form-label"><i class="fas fa-bolt"></i> Quick Amounts</label>
                                <div class="quick-amounts">
                                    <?php
                                    $quickAmounts = [500, 1000, 2000, 5000, 10000, 20000];
                                    foreach ($quickAmounts as $amount):
                                    ?>
                                    <div class="amount-btn" data-amount="<?= $amount ?>">₱<?= number_format($amount) ?></div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <!-- Amount Input -->
                            <div class="form-group">
                                <label for="amount" class="form-label"><i class="fas fa-money-bill-wave"></i> Amount</label>
                                <input type="text" id="amount" name="amount" class="form-control-custom" placeholder="Enter transfer amount" required>
                                <small class="text-muted mt-1 d-block">Minimum: ₱100 | Maximum: ₱50,000 per transaction</small>
                            </div>
                            
                            <!-- Description Input -->
                            <div class="form-group">
                                <label for="description" class="form-label"><i class="fas fa-pen"></i> Description (Optional)</label>
                                <input type="text" id="description" name="description" class="form-control-custom" placeholder="e.g., Payment for services, Gift">
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn-primary-custom">
                                <i class="fas fa-paper-plane"></i> Process Transfer
                            </button>
                            
                            <!-- Back Button -->
                            <a href="dashboard.php" class="btn-secondary-custom">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </form>
                    </div>
                </div>
                
                <!-- Transfer Information -->
                <div class="transfer-info">
                    <h6><i class="fas fa-info-circle"></i> Transfer Information</h6>
                    <ul>
                        <li>Transfers are processed instantly</li>
                        <li>Double-check the recipient account number</li>
                        <li>Keep transaction details for your records</li>
                        <li>Contact support for any transfer issues</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Quick amount buttons functionality
            const amountButtons = document.querySelectorAll('.amount-btn');
            const amountInput = document.getElementById('amount');
            const accountInput = document.getElementById('toATM');
            const contactItems = document.querySelectorAll('.contact-item');
            
            amountButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    amountButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Set the input value
                    amountInput.value = this.getAttribute('data-amount');
                });
            });
            
            // Contact items functionality
            contactItems.forEach(contact => {
                contact.addEventListener('click', function() {
                    const accountNumber = this.getAttribute('data-account');
                    accountInput.value = accountNumber;
                });
            });
            
            // Form validation
            const form = document.getElementById('transferForm');
            form.addEventListener('submit', function(e) {
                const amount = parseFloat(amountInput.value);
                const toAccount = accountInput.value.trim();
                
                // Basic validation
                if (toAccount.length === 0) {
                    e.preventDefault();
                    alert('Please enter a recipient account number.');
                    return;
                }
                
                if (isNaN(amount) || amount <= 0) {
                    e.preventDefault();
                    alert('Please enter a valid transfer amount.');
                    return;
                }
                
                if (amount < 100) {
                    e.preventDefault();
                    alert('Minimum transfer amount is ₱100.');
                    return;
                }
                
                if (amount > 50000) {
                    e.preventDefault();
                    alert('Maximum transfer amount is ₱50,000 per transaction.');
                    return;
                }
                
                // Format the amount to 2 decimal places
                amountInput.value = amount.toFixed(2);
                
                // Confirm transfer
                if (!confirm(`Are you sure you want to transfer ₱${amount.toFixed(2)} to account ${toAccount}?`)) {
                    e.preventDefault();
                }
            });
            
            // Format amount input
            amountInput.addEventListener('input', function() {
                // Remove any non-numeric characters except decimal point
                this.value = this.value.replace(/[^0-9.]/g, '');
                
                // Remove active class from quick amount buttons when user types manually
                amountButtons.forEach(btn => btn.classList.remove('active'));
            });
            
            // Format account input (numbers only)
            accountInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });
    </script>
</body>
</html>