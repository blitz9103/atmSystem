<?php
session_start();

// Include ATM functions and database connection
require_once __DIR__ . '/../logic/atm_logic.php';

// Redirect to login if not logged in
if (!isset($_SESSION['accountNumber'])) {
    header('Location: login.php');
    exit;
}

// Get the logged-in user's info
$fullname = $_SESSION['fullname'];
$accountNumber = $_SESSION['accountNumber'];

// Get real balance from DB
$balance = getBalance($accountNumber);

// Get recent transactions
$transactions = getTransactions($accountNumber, 5); // last 5 transactions
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATM Dashboard</title>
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

        /* Dashboard Stats */
        .balance-card {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border-radius: var(--border-radius);
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
        }

        .balance-label {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .balance-amount {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .account-number {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 15px;
        }

        .welcome-text {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .action-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 24px;
            text-align: center;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            cursor: pointer;
            border: 1px solid var(--gray-light);
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            border-color: var(--primary-light);
        }

        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.5rem;
            color: white;
        }

        .withdraw-icon {
            background: linear-gradient(135deg, var(--danger), #ff5252);
        }

        .deposit-icon {
            background: linear-gradient(135deg, var(--success), #69f0ae);
        }

        .transfer-icon {
            background: linear-gradient(135deg, var(--warning), #ffd740);
        }

        .history-icon {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-light));
        }

        .action-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .action-desc {
            font-size: 0.9rem;
            color: var(--gray);
        }

        /* Recent Transactions */
        .transaction-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid var(--gray-light);
        }

        .transaction-item:last-child {
            border-bottom: none;
        }

        .transaction-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .transaction-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .transaction-details h5 {
            font-size: 1rem;
            margin-bottom: 4px;
        }

        .transaction-details p {
            font-size: 0.85rem;
            color: var(--gray);
            margin: 0;
        }

        .transaction-amount {
            font-weight: 600;
        }

        .transaction-amount.positive {
            color: var(--success);
        }

        .transaction-amount.negative {
            color: var(--danger);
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
            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .balance-amount {
                font-size: 2rem;
            }
        }

        @media (max-width: 576px) {
            .quick-actions {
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
                <a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
                <a href="withdraw.php"><i class="fas fa-money-bill-wave"></i> Withdraw</a>
                <a href="deposit.php"><i class="fas fa-wallet"></i> Deposit</a>
                <a href="transfer.php"><i class="fas fa-exchange-alt"></i> Fund Transfer</a>
                <a href="transaction.php"><i class="fas fa-clock"></i>History</a>
            </div>
            
            <div class="sidebar-footer">
                <a href="login.php" class="text-white d-flex align-items-center">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="page-header">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
                
                <div class="user-info">
                    <div class="user-avatar">
                        <?php 
                            // Get initials from fullname
                            $fullname = $_SESSION['fullname'] ?? 'User';
                            $initials = '';
                            $nameParts = explode(' ', $fullname);
                            foreach($nameParts as $part) {
                                $initials .= strtoupper(substr($part, 0, 1));
                            }
                            echo substr($initials, 0, 2);
                        ?>
                    </div>
                    <div>
                        <div class="fw-bold"><?= htmlspecialchars($_SESSION['fullname'] ?? 'User') ?></div>
                        <small class="text-muted"><?= htmlspecialchars($_SESSION['accountNumber']) ?></small>
                    </div>
                </div>
            </div>
            
            <!-- Balance Card -->
            <div class="balance-card">
                <div class="balance-label">Current Balance</div>
                <div class="balance-amount">₱<?= number_format($balance, 2) ?></div>
                <div class="account-number">Account: <?= htmlspecialchars($_SESSION['accountNumber']) ?></div>
                <div class="welcome-text">Welcome back, <strong><?= htmlspecialchars($_SESSION['fullname'] ?? 'User') ?></strong>!</div>
            </div>
            
            <!-- Quick Actions -->
            <h3 class="mb-3">Quick Actions</h3>
            <div class="quick-actions">
                <div class="action-card" onclick="window.location.href='withdraw.php'">
                    <div class="action-icon withdraw-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="action-title">Withdraw</div>
                    <div class="action-desc">Take out money from your account</div>
                </div>
                
                <div class="action-card" onclick="window.location.href='deposit.php'">
                    <div class="action-icon deposit-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="action-title">Deposit</div>
                    <div class="action-desc">Add money to your account</div>
                </div>
                
                <div class="action-card" onclick="window.location.href='transfer.php'">
                    <div class="action-icon transfer-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <div class="action-title">Transfer</div>
                    <div class="action-desc">Send money to another account</div>
                </div>
                
                <div class="action-card" onclick="window.location.href='transaction.php'">
                    <div class="action-icon history-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="action-title">History</div>
                    <div class="action-desc">View your transaction history</div>
                </div>
            </div>
            
            <!-- Recent Transactions & Security Tips -->
            <div class="row mt-5">
                <div class="col-md-8">
                    <div class="card card-custom">
                        <div class="card-header-custom">
                            <h5 class="mb-0"><i class="fas fa-history me-2"></i> Recent Transactions</h5>
                        </div>
                        <div class="card-body-custom">
                            <?php if (empty($transactions)): ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="fas fa-receipt fa-3x mb-3"></i>
                                    <h5>No Transactions Found</h5>
                                    <p>You haven't made any transactions yet.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($transactions as $t): 
                                    // Determine type and styling
                                    $type = strtolower($t['Type']);
                                    $amountClass = '';
                                    $icon = '';
                                    $bgColor = '';

                                    if ($type === 'deposit') {
                                        $amountClass = 'positive';
                                        $icon = 'fas fa-arrow-down';
                                        $bgColor = 'var(--success)';
                                    } elseif ($type === 'withdrawal') {
                                        $amountClass = 'negative';
                                        $icon = 'fas fa-arrow-up';
                                        $bgColor = 'var(--danger)';
                                    } elseif ($type === 'transfer') {
                                        // Check if this is incoming or outgoing
                                        if ($t['AccountToID'] == $accountNumber) {
                                            $amountClass = 'positive';
                                        } else {
                                            $amountClass = 'negative';
                                        }
                                        $icon = 'fas fa-exchange-alt';
                                        $bgColor = 'var(--warning)';
                                    }

                                    $dateText = date('F j, Y', strtotime($t['CreatedAt']));
                                    $amountText = ($amountClass === 'positive' ? '+' : '-') . '₱' . number_format($t['Amount'], 2);
                                    $description = htmlspecialchars($t['Description'] ?? $t['Type']);
                                ?>
                                <div class="transaction-item">
                                    <div class="transaction-info">
                                        <div class="transaction-icon" style="background: <?= $bgColor ?>;">
                                            <i class="<?= $icon ?>"></i>
                                        </div>
                                        <div class="transaction-details">
                                            <h5><?= $description ?></h5>
                                            <p><?= $dateText ?></p>
                                        </div>
                                    </div>
                                    <div class="transaction-amount <?= $amountClass ?>"><?= $amountText ?></div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card card-custom">
                        <div class="card-header-custom">
                            <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i> Security Tips</h5>
                        </div>
                        <div class="card-body-custom">
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Never share your PIN with anyone
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Always check your transaction history
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Use secure networks for banking
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Log out after each session
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Report suspicious activity immediately
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple script to handle responsive sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            // In a real implementation, you would add a menu toggle button for mobile
            // and handle the sidebar show/hide functionality
            
            // Add click handlers for action cards
            document.querySelectorAll('.action-card').forEach(card => {
                card.addEventListener('click', function() {
                    const link = this.getAttribute('onclick');
                    if (link) {
                        const url = link.match(/window\.location\.href='([^']+)'/)[1];
                        window.location.href = url;
                    }
                });
            });
        });
    </script>
</body>
</html>