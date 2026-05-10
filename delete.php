<?php
$connection = new mysqli("localhost", "root", "", "finalproject");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$deleted = false;
$error = null;
$deleted_id = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"]) && $_POST["id"] !== '') {
    $id = intval($_POST["id"]);
    $deleted_id = $id;

    $stmt = $connection->prepare("SELECT id FROM tickets WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $deleteStmt = $connection->prepare("DELETE FROM tickets WHERE id = ?");
        $deleteStmt->bind_param("i", $id);
        if ($deleteStmt->execute()) {
            $deleted = true;
        } else {
            $error = $deleteStmt->error;
        }
        $deleteStmt->close();
    } else {
        $error = "No ticket found with ID #" . str_pad($id, 4, '0', STR_PAD_LEFT) . ".";
    }
    $stmt->close();
}

$connection->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>MIS Help Desk | Delete Ticket</title>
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
      --text: #24292f;
      --muted: #6b7280;
      --radius: 16px;
      --shadow: 0 16px 40px rgba(36, 41, 47, 0.08);
    }
    body {
      font-family: 'Syne', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      line-height: 1.5;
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
    .wrapper {
      position: relative;
      z-index: 1;
      max-width: 1100px;
      margin: 0 auto;
      padding: 2rem;
    }
    header {
      padding: 2.5rem 0 3rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .logo-area {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .logo-badge {
      width: 64px;
      height: 64px;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      font-weight: 800;
    }
    .logo-text {
      font-size: 1rem;
      font-weight: 700;
    }
    .logo-text small {
      display: block;
      font-family: 'DM Mono', monospace;
      font-size: 0.62rem;
      color: var(--muted);
      letter-spacing: 0.1em;
      text-transform: uppercase;
    }
    .back-btn {
      font-family: 'DM Mono', monospace;
      font-size: 0.75rem;
      color: var(--muted);
      text-decoration: none;
      border: 1px solid var(--border);
      padding: 0.5rem 1.1rem;
      border-radius: 100px;
      transition: all 0.2s;
      background: rgba(255,255,255,0.4);
      backdrop-filter: blur(4px);
    }
    .back-btn:hover {
      color: var(--text);
      border-color: var(--accent);
      background: rgba(255,255,255,0.7);
    }
    .nav-glass-holder {
      background: rgba(255, 255, 255, 0.35);
      backdrop-filter: blur(12px);
      border-radius: 60px;
      padding: 0.5rem 1rem;
      border: 1px solid rgba(255, 255, 255, 0.5);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
    }
    .nav-glass-holder:hover {
      background: rgba(255, 255, 255, 0.45);
      border-color: rgba(255, 255, 255, 0.7);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    }
    .nav-links {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
    }
    .nav-link {
      font-family: 'DM Mono', monospace;
      font-size: 0.7rem;
      color: #2c3e4e;
      text-decoration: none;
      padding: 0.5rem 1rem;
      border-radius: 40px;
      transition: all 0.2s;
      font-weight: 500;
      letter-spacing: 0.02em;
      background: transparent;
    }
    .nav-link:hover {
      color: var(--accent);
      background: rgba(255, 255, 255, 0.6);
      transform: translateY(-1px);
    }
    .nav-link.active {
      color: var(--accent);
      background: rgba(255, 255, 255, 0.7);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      font-weight: 600;
    }
    .header-right {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    .page-title {
      max-width: 680px;
      margin-bottom: 2rem;
    }
    .page-tag {
      display: inline-block;
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 0.6rem;
    }
    .page-title h1 {
      font-size: 2.6rem;
      font-weight: 800;
      letter-spacing: -1.5px;
      line-height: 1.1;
    }
    .page-title h1 span {
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .page-title p {
      font-family: 'DM Mono', monospace;
      font-size: 0.8rem;
      color: var(--muted);
      margin-top: 0.7rem;
      line-height: 1.6;
    }
    .form-card {
      max-width: 680px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 2.5rem;
      box-shadow: var(--shadow);
    }
    .warning-box {
      background: rgba(224, 92, 122, 0.07);
      border: 1px solid rgba(224, 92, 122, 0.22);
      border-radius: 10px;
      padding: 1rem 1.2rem;
      margin-bottom: 1.8rem;
      font-family: 'DM Mono', monospace;
      font-size: 0.78rem;
      color: #c0395a;
      display: flex;
      align-items: flex-start;
      gap: 0.7rem;
      line-height: 1.6;
    }
    .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.45rem;
      margin-bottom: 1.5rem;
    }
    label {
      font-family: 'DM Mono', monospace;
      font-size: 0.72rem;
      color: var(--muted);
    }
    input {
      background: rgba(255, 255, 255, 0.9);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text);
      font-family: 'DM Mono', monospace;
      font-size: 0.9rem;
      padding: 0.85rem 1rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
      width: 100%;
      backdrop-filter: blur(10px);
      text-align: left;
    }
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
      opacity: 0.5;
    }
    input::placeholder {
      color: #a0a3b8;
      font-weight: 400;
      opacity: 0.65;
      text-align: left;
    }
    input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(36, 105, 168, 0.15);
    }
    .delete-btn {
      width: 100%;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      color: white;
      border: none;
      border-radius: 12px;
      padding: 1rem 2rem;
      font-family: 'Syne', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      transition: opacity 0.2s, transform 0.2s;
      text-align: center;
    }
    .delete-btn:hover {
      opacity: 0.9;
      transform: translateY(-2px);
    }
    .delete-btn:active {
      transform: translateY(0);
    }
    .result {
      max-width: 680px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 3rem;
      text-align: center;
      box-shadow: var(--shadow);
    }
    .result .icon { font-size: 3rem; margin-bottom: 1rem; }
    .result h2 {
      font-size: 1.6rem;
      font-weight: 800;
      letter-spacing: -0.5px;
      margin-bottom: 0.8rem;
    }
    .result p {
      font-family: 'DM Mono', monospace;
      font-size: 0.8rem;
      color: var(--muted);
      margin-bottom: 2rem;
      line-height: 1.7;
    }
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
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        align-items: stretch;
      }
      .header-right {
        justify-content: space-between;
        flex-wrap: wrap;
      }
      .nav-glass-holder {
        flex: 1;
        overflow-x: auto;
      }
      .nav-links {
        justify-content: center;
      }
      .wrapper { padding: 1rem; }
    }
  </style>
</head>
<body>
<div class="wrapper">
  <header>
    <div class="logo-area">
      <img src="images/logo.jpg" alt="MIS Help Desk logo" class="logo-badge" onerror="this.style.display='none'">
      <div class="logo-text">MIS Help Desk <small>IT Support Portal</small></div>
    </div>
    <div class="header-right">
      <div class="nav-glass-holder">
        <div class="nav-links">
          <a href="index.html" class="nav-link">Home</a>
          <a href="send_ticket.html" class="nav-link">Create</a>
          <a href="search.php" class="nav-link">Search</a>
          <a href="delete.php" class="nav-link active">Delete</a>
          <a href="diy_corner.html" class="nav-link">DIY Corner</a>
          <a href="viewguide.php" class="nav-link">Guides</a>
        </div>
      </div>
      <a href="index.html" class="back-btn">Back</a>
    </div>
  </header>

  <?php if ($deleted): ?>
    <div class="result">
      <div class="icon">🗑️</div>
      <h2>Ticket Deleted</h2>
      <p>Ticket #<?= str_pad($deleted_id, 4, '0', STR_PAD_LEFT) ?> has been permanently removed from the system.</p>
      <a href="index.html" class="home-btn">Back to Home →</a>
    </div>
  <?php elseif ($error && $deleted_id): ?>
    <div class="result">
      <div class="icon">❌</div>
      <h2>Could Not Delete</h2>
      <p><?= htmlspecialchars($error) ?></p>
      <a href="delete.php" class="home-btn">Try Again →</a>
    </div>
  <?php else: ?>
    <div class="page-title">
      <div class="page-tag">Remove</div>
      <h1>Delete a <span>Ticket</span></h1>
      <p>Enter a Ticket ID to permanently remove it from the system.</p>
    </div>
    <div class="form-card">
      <div class="warning-box">
        ⚠️ This action is permanent and cannot be undone. Make sure you have the correct Ticket ID before proceeding.
      </div>
      <form method="POST">
        <div class="form-group">
          <label>Ticket ID</label>
          <input type="number" name="id" placeholder="Enter Ticket ID (e.g., 42)" min="1" required>
        </div>
        <button type="submit" class="delete-btn">Delete Ticket →</button>
      </form>
    </div>
  <?php endif; ?>
</div>
</body>
</html>