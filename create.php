<?php
$connection = new mysqli("localhost", "root", "", "finalproject");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: send_ticket.html");
    exit();
}

$name = trim($_POST["fname"]) . " " . trim($_POST["lname"]);
$email = trim($_POST["email"]);
$issue = trim($_POST["issue"]);
$dept = trim($_POST["dept"]);
$phone = trim($_POST["phone_no"]);
$priority = trim($_POST["priority"]);
$desc = trim($_POST["desc"]);

$stmt = $connection->prepare("INSERT INTO tickets (name, email, issue, dept, phone_no, priority, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $name, $email, $issue, $dept, $phone, $priority, $desc);
$success = $stmt->execute();
$ticket_id = $success ? $connection->insert_id : null;
$error = $success ? null : $stmt->error;
$stmt->close();
$connection->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>MIS Help Desk | Ticket Created</title>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #ffffe0;
      --surface: #ffffff;
      --card: #ffffff;
      --border: #d9dee4;
      --accent: #2469a8;
      --accent2: #1f5a7d;
      --accent3: #5b6af0;
      --text: #24292f;
      --muted: #6b7280;
      --radius: 16px;
    }
    body {
      font-family: 'Syne', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding-top: 80px;
    }
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('images/ctu.jpg') no-repeat center center;
      background-size: contain;
      filter: blur(1px);
      opacity: 0.3;
      z-index: -1;
    }
    .logo-area {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .logo-badge {
      width: 64px;
      height: 64px;
      border-radius: 16px;
      object-fit: cover;
      display: block;
      border: 1px solid var(--border);
    }
    .logo-text {
      font-size: 0.9rem;
      font-weight: 700;
      color: var(--text);
      line-height: 1.2;
    }
    .logo-text small {
      display: block;
      font-family: 'DM Mono', monospace;
      font-size: 0.6rem;
      color: var(--muted);
      font-weight: 400;
      letter-spacing: 0.1em;
      text-transform: uppercase;
    }
    .card {
      position: relative;
      z-index: 1;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 3rem;
      max-width: 480px;
      width: 90%;
      text-align: center;
    }
    .icon { font-size: 3.5rem; margin-bottom: 1.5rem; }
    .tag {
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--accent3);
      margin-bottom: 0.8rem;
    }
    h1 {
      font-size: 1.8rem;
      font-weight: 800;
      letter-spacing: -1px;
      margin-bottom: 0.8rem;
    }
    .ticket-id {
      background: rgba(91,106,240,0.1);
      border: 1px solid rgba(91,106,240,0.25);
      border-radius: 10px;
      padding: 1rem 1.5rem;
      margin: 1.5rem 0;
      font-family: 'DM Mono', monospace;
    }
    .ticket-id small {
      display: block;
      font-size: 0.65rem;
      color: var(--muted);
      letter-spacing: 0.1em;
      text-transform: uppercase;
      margin-bottom: 0.4rem;
    }
    .ticket-id strong {
      font-size: 2rem;
      color: var(--accent);
      letter-spacing: -1px;
    }
    p {
      font-family: 'DM Mono', monospace;
      font-size: 0.8rem;
      color: var(--muted);
      line-height: 1.7;
      margin-bottom: 1.5rem;
    }
    .progress {
      width: 100%;
      height: 4px;
      background: var(--border);
      border-radius: 100px;
      overflow: hidden;
      margin-bottom: 2rem;
    }
    .progress-bar {
      height: 100%;
      background: linear-gradient(90deg, var(--accent), var(--accent3));
      border-radius: 100px;
      width: 0;
      animation: fill 1.2s ease forwards;
    }
    @keyframes fill { to { width: 100%; } }
    .home-btn {
      display: inline-block;
      text-decoration: none;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 0.9rem;
      color: white;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      padding: 0.85rem 2rem;
      border-radius: 10px;
      transition: opacity 0.2s;
    }
    .home-btn:hover { opacity: 0.9; }
    .error-card { border-color: rgba(224,92,122,0.4); }
    .error-card h1 { color: var(--accent2); }
    .nav-bar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background: var(--card);
      border-bottom: 1px solid var(--border);
      padding: 1rem 2rem;
      z-index: 10;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .nav-links {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }
    .nav-link {
      font-family: 'DM Mono', monospace;
      font-size: 0.7rem;
      color: var(--muted);
      text-decoration: none;
      padding: 0.4rem 0.8rem;
      border-radius: 6px;
      transition: all 0.2s;
      border: 1px solid transparent;
    }
    .nav-link:hover {
      color: var(--text);
      background: var(--surface);
      border-color: var(--border);
    }
    body { padding-top: 80px; }
  </style>
</head>
<body>
<div class="nav-bar">
  <div class="logo-area">
    <img src="images/logo.jpg" alt="MIS Help Desk logo" class="logo-badge">
    <div class="logo-text">MIS Help Desk <small>IT Support Portal</small></div>
  </div>
  <div class="nav-links">
    <a href="index.html" class="nav-link">Home</a>
    <a href="send_ticket.html" class="nav-link">Create</a>
    <a href="search.php" class="nav-link">Search</a>
    <a href="delete.php" class="nav-link">Delete</a>
    <a href="diy_corner.html" class="nav-link">DIY Corner</a>
    <a href="viewguide.php" class="nav-link">Guides</a>
  </div>
</div>
<div class="card <?= $success ? '' : 'error-card' ?>">
  <?php if ($success): ?>
    <div class="icon">✅</div>
    <div class="tag">Ticket Submitted</div>
    <h1>You're all set!</h1>
    <div class="ticket-id">
      <small>Your Ticket ID</small>
      <strong>#<?= str_pad($ticket_id, 4, '0', STR_PAD_LEFT) ?></strong>
    </div>
    <p>Your ticket has been submitted successfully. Please save your Ticket ID — you'll need it to search or delete your ticket later.</p>
    <div class="progress"><div class="progress-bar"></div></div>
    <a href="index.html" class="home-btn">Back to Home →</a>
  <?php else: ?>
    <div class="icon">❌</div>
    <div class="tag">Something went wrong</div>
    <h1>Submission Failed</h1>
    <p>There was a database error: <?= htmlspecialchars($error) ?></p>
    <a href="send_ticket.html" class="home-btn">Try Again →</a>
  <?php endif; ?>
</div>
</body>
</html>