<?php
$success = isset($_GET['success']) && $_GET['success'] == 1;
$guide_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$error = isset($_GET['error']) ? urldecode($_GET['error']) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>MIS Help Desk | Guide Added</title>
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
      color: var(--accent);
      margin-bottom: 0.8rem;
    }
    h1 {
      font-size: 1.8rem;
      font-weight: 800;
      letter-spacing: -1px;
      margin-bottom: 0.8rem;
    }
    .guide-id {
      background: rgba(240,169,78,0.1);
      border: 1px solid rgba(240,169,78,0.25);
      border-radius: 10px;
      padding: 1rem 1.5rem;
      margin: 1.5rem 0;
      font-family: 'DM Mono', monospace;
    }
    .guide-id small {
      display: block;
      font-size: 0.65rem;
      color: var(--muted);
      letter-spacing: 0.1em;
      text-transform: uppercase;
      margin-bottom: 0.4rem;
    }
    .guide-id strong {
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
      background: linear-gradient(90deg, var(--accent), #3dd6a3);
      border-radius: 100px;
      width: 0;
      animation: fill 1.2s ease forwards;
    }
    @keyframes fill { to { width: 100%; } }
    .btns {
      display: flex;
      gap: 0.8rem;
      justify-content: center;
      flex-wrap: wrap;
    }
    .btn {
      display: inline-block;
      text-decoration: none;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 0.85rem;
      padding: 0.8rem 1.5rem;
      border-radius: 10px;
      transition: opacity 0.2s;
    }
    .btn-primary {
      color: white;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
    }
    .btn-secondary {
      color: var(--muted);
      border: 1px solid var(--border);
    }
    .btn:hover { opacity: 0.85; }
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
<div class="card">
  <?php if ($success): ?>
    <div class="icon">📚</div>
    <div class="tag">Guide Published</div>
    <h1>Guide Added!</h1>
    <div class="guide-id">
      <small>Guide ID</small>
      <strong>#<?= str_pad($guide_id, 4, '0', STR_PAD_LEFT) ?></strong>
    </div>
    <p>Your troubleshooting guide has been published to the repository. Others can now find it using the Guide ID above.</p>
    <div class="progress"><div class="progress-bar"></div></div>
    <div class="btns">
      <a href="viewguide.php" class="btn btn-secondary">View Guides</a>
      <a href="index.html" class="btn btn-primary">Home →</a>
    </div>
  <?php else: ?>
    <div class="icon">❌</div>
    <div class="tag">Error</div>
    <h1>Failed to Add Guide</h1>
    <p>Database error: <?= htmlspecialchars($error) ?></p>
    <div class="btns">
      <a href="diy_corner.html" class="btn btn-primary">Try Again →</a>
    </div>
  <?php endif; ?>
</div>
</body>
</html>