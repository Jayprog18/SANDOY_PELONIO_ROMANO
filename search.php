<?php
$connection = new mysqli("localhost", "root", "", "finalproject");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$results = [];
$searched = false;
$error = null;

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["query"]) && $_GET["query"] !== '') {
    $searched = true;
    $searchType = $_GET["type"] ?? "id";
    $query = trim($_GET["query"]);

    if ($searchType === "id") {
        $numericId = intval(preg_replace('/\D+/', '', $query));
        $stmt = $connection->prepare("SELECT * FROM tickets WHERE id = ?");
        $stmt->bind_param("i", $numericId);
    } elseif ($searchType === "fname" || $searchType === "lname") {
        $searchQuery = "%$query%";
        $stmt = $connection->prepare("SELECT * FROM tickets WHERE name LIKE ?");
        $stmt->bind_param("s", $searchQuery);
    }

    if (isset($stmt)) {
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
        $stmt->close();
    }
}

$dept_names = [
    1 => 'College of Education',
    2 => 'College of Agriculture',
    3 => 'College of Forestry',
    4 => 'College of Hospitality and Tourism',
    5 => 'College of Arts and Science',
    6 => "Registrar's Office",
    7 => 'Administrative Office',
    8 => "Cashier's / Accounting Office",
    9 => 'College of Technology and Engineering',
];

$connection->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>MIS Help Desk | Search Ticket</title>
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
    .page-title { margin-bottom: 2rem; }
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
    .search-bar input::placeholder { color: #a0a3b8; opacity: 0.65; }
    .search-bar input:focus { border-color: var(--accent); }
    .search-bar select {
      padding: 0.85rem 1rem;
      border: 1px solid var(--border);
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.9);
      color: var(--text);
      font-family: 'DM Mono', monospace;
      font-size: 0.9rem;
      outline: none;
      cursor: pointer;
    }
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
    .search-bar button:hover { opacity: 0.9; }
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
      gap: 1rem;
    }
    .ticket-num {
      font-family: 'DM Mono', monospace;
      font-size: 1.3rem;
      font-weight: 500;
      color: var(--accent);
    }
    .priority-badge {
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 0.35rem 0.9rem;
      border-radius: 100px;
    }
    .p-Normal { background: rgba(91,106,240,0.1); color: #5b6af0; border: 1px solid rgba(91,106,240,0.3); }
    .p-High   { background: rgba(240,169,78,0.1);  color: #f0a94e; border: 1px solid rgba(240,169,78,0.3); }
    .p-Urgent { background: rgba(31,90,125,0.1);   color: #1f5a7d; border: 1px solid rgba(31,90,125,0.3); }
    .result-body { padding: 1.8rem; }
    .field { margin-bottom: 1.2rem; }
    .field:last-child { margin-bottom: 0; }
    .field-label {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 0.3rem;
    }
    .field-value { font-size: 0.95rem; color: var(--text); line-height: 1.5; }
    .fields-row {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 1.2rem;
    }
    .update-btn {
      display: inline-block;
      padding: 0.85rem 2rem;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      color: white;
      text-decoration: none;
      border-radius: 10px;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 0.9rem;
      transition: opacity 0.2s;
    }
    .update-btn:hover { opacity: 0.9; }
    .not-found {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 3rem;
      text-align: center;
      box-shadow: var(--shadow);
    }
    .not-found .icon { font-size: 2.5rem; margin-bottom: 1rem; }
    .not-found p {
      font-family: 'DM Mono', monospace;
      font-size: 0.8rem;
      color: var(--muted);
    }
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
      .search-bar select, .search-bar input, .search-bar button { width: 100%; }
    }
    @media (max-width: 600px) {
      .fields-row { grid-template-columns: 1fr; }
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
          <a href="search.php" class="nav-link active">Search</a>
          <a href="delete.php" class="nav-link">Delete</a>
          <a href="diy_corner.html" class="nav-link">DIY Corner</a>
          <a href="viewguide.php" class="nav-link">Guides</a>
        </div>
      </div>
      <a href="index.html" class="back-btn">Back</a>
    </div>
  </header>

  <div class="page-title">
    <div class="page-tag">Lookup</div>
    <h1>Search a <span>Ticket</span></h1>
  </div>

  <form method="GET" class="search-bar">
    <select name="type">
      <option value="id" <?= (isset($_GET['type']) && $_GET['type'] === 'id') ? 'selected' : '' ?>>Ticket ID</option>
      <option value="fname" <?= (isset($_GET['type']) && $_GET['type'] === 'fname') ? 'selected' : '' ?>>First Name</option>
      <option value="lname" <?= (isset($_GET['type']) && $_GET['type'] === 'lname') ? 'selected' : '' ?>>Last Name</option>
    </select>
    <input type="text" name="query"
           placeholder="Enter search term (e.g., #0001, Juan, dela Cruz)"
           value="<?= htmlspecialchars($_GET['query'] ?? '') ?>"
           required>
    <button type="submit">Search →</button>
  </form>

  <?php if ($searched): ?>
    <?php if (!empty($results)): ?>
      <?php foreach ($results as $row): ?>
        <div class="result-card">
          <div class="result-header">
            <span class="ticket-num">#<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></span>
            <span class="priority-badge p-<?= htmlspecialchars($row['priority']) ?>">
              <?= htmlspecialchars($row['priority']) ?>
            </span>
          </div>
          <div class="result-body">
            <div class="field">
              <div class="field-label">Issue</div>
              <div class="field-value"><?= htmlspecialchars($row['issue']) ?></div>
            </div>
            <?php if (!empty($row['description'])): ?>
            <div class="field">
              <div class="field-label">Description</div>
              <div class="field-value"><?= nl2br(htmlspecialchars($row['description'])) ?></div>
            </div>
            <?php endif; ?>
            <div class="fields-row">
              <div class="field">
                <div class="field-label">Full Name</div>
                <div class="field-value"><?= htmlspecialchars($row['name']) ?></div>
              </div>
              <div class="field">
                <div class="field-label">Email</div>
                <div class="field-value"><?= htmlspecialchars($row['email']) ?></div>
              </div>
              <div class="field">
                <div class="field-label">Department</div>
                <div class="field-value"><?= htmlspecialchars($dept_names[$row['dept']] ?? $row['dept']) ?></div>
              </div>
            </div>
            <div style="margin-top: 1.5rem; text-align: right;">
              <a href="update_ticket.php?id=<?= $row['id'] ?>" class="update-btn">Update Ticket →</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="not-found">
        <div class="icon">🔍</div>
        <p>No tickets found matching your search. Please check the search term and try again.</p>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>