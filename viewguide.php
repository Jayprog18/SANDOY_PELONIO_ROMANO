<?php
$connection = new mysqli("localhost", "root", "", "finalproject");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$guides = [];
$searched = false;
$query = '';

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["query"]) && $_GET["query"] !== '') {
    $searched = true;
    $query = "%" . trim($_GET["query"]) . "%";
    $stmt = $connection->prepare("SELECT * FROM diy WHERE problem LIKE ? OR troubleshooting LIKE ? ORDER BY created_at DESC");
    $stmt->bind_param("ss", $query, $query);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $connection->query("SELECT * FROM diy ORDER BY created_at DESC");
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $guides[] = $row;
    }
}

$connection->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>MIS Help Desk | View Guide</title>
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
      margin-bottom: 2.5rem;
      max-width: 700px;
    }
    .page-tag {
      display: inline-block;
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 0.8rem;
    }
    .page-title h1 {
      font-size: 2.4rem;
      font-weight: 800;
      letter-spacing: -1.5px;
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
      margin-top: 0.8rem;
      line-height: 1.6;
    }
    .search-bar {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 1.5rem;
      display: flex;
      gap: 0.8rem;
      margin-bottom: 2rem;
      align-items: center;
      flex-wrap: wrap;
      box-shadow: var(--shadow);
    }
    .search-bar input {
      flex: 1;
      background: rgba(255, 255, 255, 0.9);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text);
      font-family: 'DM Mono', monospace;
      font-size: 0.9rem;
      padding: 0.85rem 1rem;
      outline: none;
      transition: border-color 0.2s;
      backdrop-filter: blur(10px);
    }
    .search-bar input:focus { border-color: var(--accent); }
    .search-bar input::placeholder { color: #a0a3b8; opacity: 0.65; }
    .search-bar button {
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      color: white;
      border: none;
      border-radius: 10px;
      padding: 0.85rem 1.5rem;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 0.85rem;
      cursor: pointer;
      white-space: nowrap;
      transition: opacity 0.2s;
    }
    .search-bar button:hover { opacity: 0.85; }
    .guides-list { max-width: 700px; }
    .result-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      margin-bottom: 1.5rem;
      box-shadow: var(--shadow);
    }
    .result-header {
      padding: 1.2rem 1.8rem;
      background: rgba(36,105,168,0.05);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    .guide-num {
      font-family: 'DM Mono', monospace;
      font-size: 1.2rem;
      font-weight: 500;
      color: var(--accent);
    }
    .guide-badge {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 0.35rem 0.9rem;
      border-radius: 100px;
      background: rgba(36,105,168,0.1);
      color: var(--accent);
      border: 1px solid rgba(36,105,168,0.3);
    }
    .result-body { padding: 1.8rem; }
    .field { margin-bottom: 1.5rem; }
    .field:last-child { margin-bottom: 0; }
    .field-label {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 0.5rem;
    }
    .field-value {
      font-size: 1rem;
      color: var(--text);
      font-weight: 600;
    }
    .field-steps {
      font-family: 'DM Mono', monospace;
      font-size: 0.82rem;
      color: var(--text);
      line-height: 1.8;
      white-space: pre-wrap;
    }
    .not-found {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 3rem;
      text-align: center;
      max-width: 700px;
      box-shadow: var(--shadow);
    }
    .not-found .icon { font-size: 2.5rem; margin-bottom: 1rem; }
    .not-found p {
      font-family: 'DM Mono', monospace;
      font-size: 0.8rem;
      color: var(--muted);
    }
    .btn-primary {
      display: inline-block;
      margin-top: 1rem;
      padding: 0.8rem 1.5rem;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      color: white;
      text-decoration: none;
      border-radius: 10px;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      transition: opacity 0.2s;
    }
    .btn-primary:hover { opacity: 0.9; }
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
      .search-bar { flex-direction: column; }
      .search-bar input, .search-bar button { width: 100%; }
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
          <a href="delete.php" class="nav-link">Delete</a>
          <a href="diy_corner.html" class="nav-link">DIY Corner</a>
          <a href="viewguide.php" class="nav-link active">Guides</a>
        </div>
      </div>
      <a href="index.html" class="back-btn">Back</a>
    </div>
  </header>

  <div class="page-title">
    <div class="page-tag">Explore</div>
    <h1>Troubleshooting <span>Guides</span></h1>
    <p>Browse the repository of self-help troubleshooting guides. Use the search to find specific issues.</p>
  </div>

  <form method="GET" class="search-bar">
    <input type="text" name="query" placeholder="Search guides by keyword" value="<?= htmlspecialchars($_GET['query'] ?? '') ?>">
    <button type="submit">Search →</button>
  </form>

  <div class="guides-list">
    <?php if (!empty($guides)): ?>
      <?php foreach ($guides as $guide): ?>
        <div class="result-card">
          <div class="result-header">
            <span class="guide-num">Guide #<?= str_pad($guide['id'], 4, '0', STR_PAD_LEFT) ?></span>
            <span class="guide-badge">DIY Guide</span>
          </div>
          <div class="result-body">
            <div class="field">
              <div class="field-label">Problem</div>
              <div class="field-value"><?= htmlspecialchars($guide['problem']) ?></div>
            </div>
            <div class="field">
              <div class="field-label">Troubleshooting Steps</div>
              <div class="field-steps"><?= nl2br(htmlspecialchars($guide['troubleshooting'])) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="not-found">
        <div class="icon">📚</div>
        <p>No guides found<?= $searched ? ' matching your search' : '' ?>. Be the first to contribute!</p>
        <a href="diy_corner.html" class="btn-primary">Add a Guide →</a>
      </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>