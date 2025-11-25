<?php
require_once __DIR__ . '/../logic/atm_logic.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['accountNumber'])) {
    header("Location: /pages/login.php");
    exit;
}
include __DIR__ . '/../includes/header.php';

$balance = getBalance($_SESSION['accountNumber']);
?>
<h3>Balance</h3>
<p>Current Balance: ₱<strong><?=number_format($balance,2)?></strong></p>
<a href="dashboard.php">Back</a>

<?php include __DIR__ . '/../includes/footer.php'; ?>
