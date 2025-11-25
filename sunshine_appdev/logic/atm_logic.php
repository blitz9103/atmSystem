<?php
// logic/atm_logic.php
require_once __DIR__ . '/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/**
 * Create user + account
 * @param PDO $pdo
 */
function createAccount($fullname, $email, $atmNumber, $pin, $address) {
    global $pdo;
    // Basic validation should be done by caller
    $pdo->beginTransaction();
    try {
        // Insert user
        $sqlUser = "INSERT INTO Users (FullName, Email, Address) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sqlUser);
        $stmt->execute([$fullname, $email, $address]);
        $userId = $pdo->lastInsertId();

        // Hash PIN
        $pinHash = password_hash($pin, PASSWORD_DEFAULT);

        // Insert account with zero balance
        $sqlAcc = "INSERT INTO Accounts (UserID, AccountNumber, PINHash, Balance) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sqlAcc);
        $stmt->execute([$userId, $atmNumber, $pinHash, 0.00]);
        $pdo->commit();
        return true;
    } catch (PDOException $e) {
        $pdo->rollBack();
        // duplicate ATM number or email will trigger exception
        return $e->getMessage();
    }
}

/**
 * Login by ATM number and PIN. Returns account row or false.
 */
function loginByATM($atmNumber, $pin) {
    global $pdo;
    $sql = "SELECT a.AccountID, a.UserID, a.AccountNumber, a.PINHash, a.Balance, u.FullName, u.Email
            FROM Accounts a
            JOIN Users u ON a.UserID = u.UserID
            WHERE a.AccountNumber = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$atmNumber]);
    $row = $stmt->fetch();
    if (!$row) return false;
    if (password_verify($pin, $row['PINHash'])) {
        // set session
        $_SESSION['accountNumber'] = $row['AccountNumber'];
        $_SESSION['accountId'] = $row['AccountID'];
        $_SESSION['fullname'] = $row['FullName'];
        return $row;
    }
    return false;
}

/**
 * Get balance by account number
 */
function getBalance($accountNumber) {
    global $pdo;
    $sql = "SELECT Balance FROM Accounts WHERE AccountNumber = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$accountNumber]);
    $row = $stmt->fetch();
    return $row ? (float)$row['Balance'] : null;
}

/**
 * Record transaction - inserts into Transactions table
 */
function recordTransaction($fromAccountId, $toAccountId, $amount, $type, $description = null) {
    global $pdo;
    $sql = "INSERT INTO Transactions (AccountFromID, AccountToID, Amount, Type, Description, CreatedAt)
            VALUES (?, ?, ?, ?, ?, GETDATE())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$fromAccountId, $toAccountId, $amount, $type, $description]);
}

/**
 * Deposit (atomic)
 */
function deposit($accountNumber, $amount, $description = null) {
    global $pdo;
    if ($amount <= 0) return "Invalid amount";
    try {
        $pdo->beginTransaction();

        $sql = "SELECT AccountID, Balance FROM Accounts WITH (UPDLOCK) WHERE AccountNumber = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$accountNumber]);
        $a = $stmt->fetch();
        if (!$a) throw new Exception("Account not found");

        $newBalance = $a['Balance'] + $amount;
        $sqlUpd = "UPDATE Accounts SET Balance = ? WHERE AccountID = ?";
        $stmt = $pdo->prepare($sqlUpd);
        $stmt->execute([$newBalance, $a['AccountID']]);

        recordTransaction($a['AccountID'], null, $amount, 'deposit', $description);
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return $e->getMessage();
    }
}

/**
 * Withdraw (atomic)
 */
function withdraw($accountNumber, $amount, $description = null) {
    global $pdo;
    if ($amount <= 0) return "Invalid amount";
    try {
        $pdo->beginTransaction();

        $sql = "SELECT AccountID, Balance FROM Accounts WITH (UPDLOCK) WHERE AccountNumber = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$accountNumber]);
        $a = $stmt->fetch();
        if (!$a) throw new Exception("Account not found");

        if ($a['Balance'] < $amount) throw new Exception("Insufficient funds");

        $newBalance = $a['Balance'] - $amount;
        $sqlUpd = "UPDATE Accounts SET Balance = ? WHERE AccountID = ?";
        $stmt = $pdo->prepare($sqlUpd);
        $stmt->execute([$newBalance, $a['AccountID']]);

        recordTransaction($a['AccountID'], null, $amount, 'withdraw', $description);
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return $e->getMessage();
    }
}

/**
 * Transfer from one account number to another (atomic)
 */
function transfer($fromAccountNumber, $toAccountNumber, $amount, $description = null) {
    global $pdo;
    if ($amount <= 0) return "Invalid amount";
    try {
        $pdo->beginTransaction();

        // lock both rows in an order to prevent deadlocks: order by AccountNumber
        $accs = [$fromAccountNumber, $toAccountNumber];
        sort($accs, SORT_STRING);

        // fetch both with UPDLOCK
        $sql = "SELECT AccountID, AccountNumber, Balance FROM Accounts WITH (UPDLOCK) WHERE AccountNumber IN (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$accs[0], $accs[1]]);
        $rows = $stmt->fetchAll();

        // map by acc number
        $map = [];
        foreach ($rows as $r) $map[$r['AccountNumber']] = $r;

        if (!isset($map[$fromAccountNumber]) || !isset($map[$toAccountNumber])) {
            throw new Exception("One or both accounts not found");
        }

        $from = $map[$fromAccountNumber];
        $to = $map[$toAccountNumber];

        if ($from['Balance'] < $amount) throw new Exception("Insufficient funds");

        // update balances
        $sqlUpd = "UPDATE Accounts SET Balance = ? WHERE AccountID = ?";
        $stmt = $pdo->prepare($sqlUpd);
        $stmt->execute([$from['Balance'] - $amount, $from['AccountID']]);
        $stmt->execute([$to['Balance'] + $amount, $to['AccountID']]);

        recordTransaction($from['AccountID'], $to['AccountID'], $amount, 'transfer', $description);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return $e->getMessage();
    }
}

/**
 * Get transactions for an account
 */
function getTransactions($accountNumber, $limit = 100) {
    global $pdo;
    $sql = "SELECT a.AccountID
            FROM Accounts a
            WHERE a.AccountNumber = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$accountNumber]);
    $a = $stmt->fetch();
    if (!$a) return [];

    // Ensure limit is a safe integer
    $limit = (int)$limit;

    $sql = "
        SELECT t.TransactionID, t.AccountFromID, t.AccountToID, 
               t.Amount, t.Type, t.Description, t.CreatedAt
        FROM Transactions t
        WHERE t.AccountFromID = ? OR t.AccountToID = ?
        ORDER BY t.CreatedAt DESC
        OFFSET 0 ROWS FETCH NEXT $limit ROWS ONLY
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$a['AccountID'], $a['AccountID']]);
    return $stmt->fetchAll();
}

