<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Simple ATM</title>
  <link rel="stylesheet" href="/styles.css" />
  <style>
    body {font-family: Arial, sans-serif; margin: 0; padding:0; background:#f5f5f5}
    .container {max-width:900px;margin:30px auto;background:#fff;padding:20px;border-radius:6px;box-shadow:0 4px 14px rgba(0,0,0,0.06)}
    header {display:flex;justify-content:space-between;align-items:center}
    nav a {margin-left:8px;text-decoration:none;color:#2563eb}
    nav a:hover {text-decoration:underline}
    .success{color:green}
    .error{color:red}
    label{display:block;margin-top:8px}
    input[type=text], input[type=password], input[type=email], textarea {width:100%;padding:8px;margin-top:4px;border:1px solid #ccc;border-radius:4px}
    button{padding:10px 16px;border:none;border-radius:4px;background:#2563eb;color:white;cursor:pointer}
    table{width:100%;border-collapse:collapse}
    th,td{padding:8px;border-bottom:1px solid #eee;text-align:left}
  </style>
</head>
<body>
<div class="container">
<header>
  <h2>ATM</h2>
  <nav>
    <?php if (isset($_SESSION['fullname'])): ?>
      <span>Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?></span>
      <a href="dashboard.php">Dashboard</a>
      <a href="login.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="signup.php">Signup</a>
    <?php endif; ?>
  </nav>
</header>
<hr/>
