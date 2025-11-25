<?php
require_once __DIR__ . '/../logic/atm_logic.php'; // Your functions: getTransactions(), getBalance(), etc.
if (session_status() === PHP_SESSION_NONE) session_start();

// Ensure user is logged in
if (empty($_SESSION['accountNumber'])) {
    header("Location: login.php");
    exit;
}

// Define essential variables
$accountNumber = $_SESSION['accountNumber'];
$fullname = $_SESSION['fullname'];

// Fetch transactions (replace with your function)
$transactions = getTransactions($accountNumber); // Should return an array
if (!is_array($transactions)) $transactions = []; // Safety fallback

// Total transaction count
$totalTransactions = count($transactions);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - ATM System</title>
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

        /* User Info Card */
        .user-info-card {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: white;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: var(--box-shadow);
        }

        .user-info-card h5 {
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .user-detail-item {
            display: flex;
            flex-direction: column;
        }

        .user-detail-label {
            font-size: 0.85rem;
            opacity: 0.8;
            margin-bottom: 5px;
        }

        .user-detail-value {
            font-weight: 600;
            font-size: 1.1rem;
        }

        /* Filter Section */
        .filter-section {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: var(--box-shadow);
        }

        .filter-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-controls {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
        }

        .btn-filter {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-filter:hover {
            background: var(--primary-dark);
        }

        /* Transaction Table */
        .transaction-table {
            width: 100%;
            border-collapse: collapse;
        }

        .transaction-table th {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            padding: 14px 16px;
            text-align: left;
            border: none;
        }

        .transaction-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--gray-light);
            vertical-align: middle;
        }

        .transaction-table tr:last-child td {
            border-bottom: none;
        }

        .transaction-table tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        /* Transaction Type Badges */
        .transaction-type {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .type-deposit {
            background-color: rgba(0, 200, 83, 0.15);
            color: var(--success);
        }

        .type-withdrawal {
            background-color: rgba(255, 23, 68, 0.15);
            color: var(--danger);
        }

        .type-transfer {
            background-color: rgba(255, 171, 0, 0.15);
            color: var(--warning);
        }

        /* Amount Styling */
        .amount-positive {
            color: var(--success);
            font-weight: 600;
        }

        .amount-negative {
            color: var(--danger);
            font-weight: 600;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state h4 {
            margin-bottom: 10px;
            font-weight: 600;
        }

        /* Back Button */
        .btn-back {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
            padding: 10px 20px;
            border-radius: var(--border-radius);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            margin-top: 20px;
        }

        .btn-back:hover {
            background-color: rgba(26, 35, 126, 0.05);
            color: var(--primary-dark);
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
            .user-details {
                grid-template-columns: 1fr;
            }
            
            .filter-controls {
                grid-template-columns: 1fr;
            }
            
            .transaction-table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 576px) {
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
                <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="withdraw.php"><i class="fas fa-money-bill-wave"></i> Withdraw</a>
                <a href="deposit.php"><i class="fas fa-wallet"></i> Deposit</a>
                <a href="transfer.php"><i class="fas fa-exchange-alt"></i> Fund Transfer</a>
                <a href="history.php" class="active"><i class="fas fa-clock"></i> History</a>
            </div>
            
            <div class="sidebar-footer">
                <a href="logout.php" class="text-white d-flex align-items-center">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="page-header">
                <h1><i class="fas fa-history"></i> Transaction History</h1>
                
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
            
            <!-- User Info Card -->
            <div class="user-info-card">
                <h5><i class="fas fa-user-circle"></i> Account Information</h5>
                <div class="user-details">
                    <div class="user-detail-item">
                        <span class="user-detail-label">Full Name</span>
                        <span class="user-detail-value"><?= htmlspecialchars($fullname) ?></span>
                    </div>
                    <div class="user-detail-item">
                        <span class="user-detail-label">Account Number</span>
                        <span class="user-detail-value"><?= htmlspecialchars($accountNumber) ?></span>
                    </div>
                    <div class="user-detail-item">
                        <span class="user-detail-label">Total Transactions</span>
                        <span class="user-detail-value"><?= count($transactions) ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Filter Section -->
            <div class="filter-section">
                <h5 class="filter-title"><i class="fas fa-filter"></i> Filter Transactions</h5>
                <div class="filter-controls">
                    <select class="form-control-custom" id="typeFilter">
                        <option value="">All Transaction Types</option>
                        <option value="deposit">Deposit</option>
                        <option value="withdrawal">Withdrawal</option>
                        <option value="transfer">Transfer</option>
                    </select>
                    
                    <input type="date" class="form-control-custom" id="dateFromFilter" placeholder="From Date">
                    
                    <input type="date" class="form-control-custom" id="dateToFilter" placeholder="To Date">
                    
                    <button class="btn-filter" id="applyFilters">
                        <i class="fas fa-check"></i> Apply Filters
                    </button>
                </div>
            </div>
            
            <!-- Transactions Card -->
            <div class="card-custom">
                <div class="card-header-custom">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Recent Transactions</h5>
                </div>
                <div class="card-body-custom">
                    <?php if (empty($transactions)): ?>
                        <div class="empty-state">
                            <i class="fas fa-receipt"></i>
                            <h4>No Transactions Found</h4>
                            <p>You haven't made any transactions yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="transaction-table">
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>From Account</th>
                                        <th>To Account</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transactions as $t): 
                                        // Determine transaction type styling
                                        $typeClass = '';
                                        $amountClass = '';
                                        $typeText = htmlspecialchars($t['Type']);
                                        
                                        if (strtolower($t['Type']) === 'deposit') {
                                            $typeClass = 'type-deposit';
                                            $amountClass = 'amount-positive';
                                        } elseif (strtolower($t['Type']) === 'withdrawal') {
                                            $typeClass = 'type-withdrawal';
                                            $amountClass = 'amount-negative';
                                        } elseif (strtolower($t['Type']) === 'transfer') {
                                            $typeClass = 'type-transfer';
                                            // Determine if it's incoming or outgoing transfer
                                            if ($t['AccountToID'] == $accountNumber) {
                                                $amountClass = 'amount-positive';
                                            } else {
                                                $amountClass = 'amount-negative';
                                            }
                                        }
                                        
                                        // Format date
                                        $date = date('M j, Y g:i A', strtotime($t['CreatedAt']));
                                    ?>
                                    <tr>
                                        <td><?= $date ?></td>
                                        <td><span class="transaction-type <?= $typeClass ?>"><?= $typeText ?></span></td>
                                        <td class="<?= $amountClass ?>">₱<?= number_format($t['Amount'], 2) ?></td>
                                        <td><?= htmlspecialchars($t['AccountFromID'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($t['AccountToID'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($t['Description'] ?? '') ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    
                    <a href="dashboard.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filter functionality
            const typeFilter = document.getElementById('typeFilter');
            const dateFromFilter = document.getElementById('dateFromFilter');
            const dateToFilter = document.getElementById('dateToFilter');
            const applyFiltersBtn = document.getElementById('applyFilters');
            const transactionRows = document.querySelectorAll('.transaction-table tbody tr');
            
            applyFiltersBtn.addEventListener('click', function() {
                const selectedType = typeFilter.value.toLowerCase();
                const dateFrom = dateFromFilter.value ? new Date(dateFromFilter.value) : null;
                const dateTo = dateToFilter.value ? new Date(dateToFilter.value) : null;
                
                transactionRows.forEach(row => {
                    let showRow = true;
                    const rowType = row.querySelector('.transaction-type').textContent.toLowerCase();
                    const rowDateText = row.cells[0].textContent;
                    const rowDate = new Date(rowDateText);
                    
                    // Type filter
                    if (selectedType && rowType !== selectedType) {
                        showRow = false;
                    }
                    
                    // Date from filter
                    if (dateFrom && rowDate < dateFrom) {
                        showRow = false;
                    }
                    
                    // Date to filter
                    if (dateTo && rowDate > dateTo) {
                        showRow = false;
                    }
                    
                    // Show/hide row
                    row.style.display = showRow ? '' : 'none';
                });
            });
            
            // Reset filters when page loads
            typeFilter.value = '';
            dateFromFilter.value = '';
            dateToFilter.value = '';
        });
    </script>
</body>
</html>