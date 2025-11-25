<!-- Sidebar -->
 <head>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <!-- Your sidebar HTML here -->
    
    <!-- Your content div -->
    <div id="content" class="content">
        <!-- Page content goes here -->
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="main.js"></script>
</body>
<nav id="sidebar" class="sidebar bg-primary">
    <div class="sidebar-header d-flex align-items-center justify-content-between p-3 border-bottom border-primary border-opacity-25">
        <div class="d-flex align-items-center">
            <i class="fas fa-university fa-lg text-white me-3"></i>
            <h4 class="text-white mb-0 fw-bold">ATM System</h4>
        </div>
        <button type="button" id="sidebarCollapse" class="btn btn-sm btn-outline-light">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <ul class="nav flex-column p-3">
        <!-- Balance -->
        <li class="nav-item mb-2 <?php echo basename($_SERVER['PHP_SELF']) == 'balance.php' ? 'active' : ''; ?>">
            <a href="balance.php" class="nav-link text-white d-flex align-items-center py-3 px-3 rounded-3">
                <i class="fas fa-wallet me-3 fa-fw"></i>
                <span class="fw-medium">Balance</span>
                <i class="fas fa-chevron-right ms-auto fa-xs opacity-50"></i>
            </a>
        </li>

        <!-- Deposit -->
        <li class="nav-item mb-2 <?php echo basename($_SERVER['PHP_SELF']) == 'deposit.php' ? 'active' : ''; ?>">
            <a href="deposit.php" class="nav-link text-white d-flex align-items-center py-3 px-3 rounded-3">
                <i class="fas fa-money-bill-wave me-3 fa-fw"></i>
                <span class="fw-medium">Deposit</span>
                <i class="fas fa-chevron-right ms-auto fa-xs opacity-50"></i>
            </a>
        </li>

        <!-- Transactions -->
        <li class="nav-item mb-2 <?php echo basename($_SERVER['PHP_SELF']) == 'transaction.php' ? 'active' : ''; ?>">
            <a href="transaction.php" class="nav-link text-white d-flex align-items-center py-3 px-3 rounded-3">
                <i class="fas fa-exchange-alt me-3 fa-fw"></i>
                <span class="fw-medium">Transactions</span>
                <i class="fas fa-chevron-right ms-auto fa-xs opacity-50"></i>
            </a>
        </li>

        <!-- Withdraw -->
        <li class="nav-item mb-2 <?php echo basename($_SERVER['PHP_SELF']) == 'withdraw.php' ? 'active' : ''; ?>">
            <a href="withdraw.php" class="nav-link text-white d-flex align-items-center py-3 px-3 rounded-3">
                <i class="fas fa-hand-holding-usd me-3 fa-fw"></i>
                <span class="fw-medium">Withdraw</span>
                <i class="fas fa-chevron-right ms-auto fa-xs opacity-50"></i>
            </a>
        </li>

        <!-- Transfer -->
        <li class="nav-item mb-2 <?php echo basename($_SERVER['PHP_SELF']) == 'transfer.php' ? 'active' : ''; ?>">
            <a href="transfer.php" class="nav-link text-white d-flex align-items-center py-3 px-3 rounded-3">
                <i class="fas fa-paper-plane me-3 fa-fw"></i>
                <span class="fw-medium">Transfer</span>
                <i class="fas fa-chevron-right ms-auto fa-xs opacity-50"></i>
            </a>
        </li>
    </ul>

    <!-- User Section -->
    <div class="sidebar-footer mt-auto p-3 border-top border-primary border-opacity-25">
        <div class="d-flex align-items-center text-white">
            <div class="user-avatar bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                <i class="fas fa-user fa-sm text-white"></i>
            </div>
            <div class="user-info">
                <div class="fw-medium">Welcome Back!</div>
                <small class="opacity-75">User Account</small>
            </div>
        </div>
    </div>
</nav>