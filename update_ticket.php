<?php
$connection = new mysqli("localhost", "root", "", "finalproject");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$ticket = null;
$searched = false;
$updated = false;
$error = null;
$message = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST["id"]);
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $issue = trim($_POST["issue"]);
    $dept = trim($_POST["dept"]);
    $priority = trim($_POST["priority"]);
    $phone = trim($_POST["phone_no"]);
    $description = trim($_POST["description"]);

    $stmt = $connection->prepare("UPDATE tickets SET name=?, email=?, issue=?, dept=?, priority=?, phone_no=?, description=? WHERE id=?");
    $stmt->bind_param("sssssssi", $name, $email, $issue, $dept, $priority, $phone, $description, $id);

    if ($stmt->execute()) {
        $updated = true;
        $message = "Ticket #" . str_pad($id, 4, '0', STR_PAD_LEFT) . " has been updated successfully.";
    } else {
        $error = $stmt->error;
    }
    $stmt->close();

    $ticket = [
        'id' => $id,
        'name' => $name,
        'email' => $email,
        'issue' => $issue,
        'dept' => $dept,
        'priority' => $priority,
        'phone_no' => $phone,
        'description' => $description,
    ];
    $searched = true;
} elseif (isset($_GET["id"]) && $_GET["id"] !== '') {
    $searched = true;
    $id = intval($_GET["id"]);
    $stmt = $connection->prepare("SELECT * FROM tickets WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $ticket = $result->fetch_assoc();
    }
    $stmt->close();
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
  <title>MIS Help Desk | Update Ticket</title>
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
      max-width: 860px;
      margin: 0 auto;
      padding: 2rem;
    }
    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      padding-bottom: 1rem;
    }
    .logo-area {
      display: flex;
      align-items: center;
      gap: 0.9rem;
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
      font-size: 1rem;
      font-weight: 700;
    }
    .logo-text small {
      display: block;
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: 0.12em;
    }
    .back-btn {
      font-family: 'DM Mono', monospace;
      font-size: 0.8rem;
      color: var(--muted);
      text-decoration: none;
      border: 1px solid var(--border);
      padding: 0.6rem 1rem;
      border-radius: 999px;
      transition: all 0.2s;
    }
    .back-btn:hover {
      color: var(--accent);
      border-color: var(--accent);
    }
    .nav-links {
      display: flex;
      gap: 0.85rem;
      flex-wrap: wrap;
    }
    .nav-link {
      font-family: 'DM Mono', monospace;
      font-size: 0.75rem;
      color: var(--muted);
      text-decoration: none;
      padding: 0.5rem 0.85rem;
      border-radius: 999px;
      border: 1px solid transparent;
      transition: all 0.2s;
    }
    .nav-link:hover {
      background: rgba(36, 105, 168, 0.08);
      color: var(--accent);
      border-color: rgba(36, 105, 168, 0.16);
    }
    .page-title {
      margin-bottom: 1.2rem;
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
      font-size: 0.95rem;
      color: var(--muted);
      margin-top: 0.8rem;
      max-width: 700px;
      line-height: 1.75;
    }
    .hero-card {
      background: rgba(255, 255, 255, 0.92);
      border: 1px solid var(--border);
      border-radius: calc(var(--radius) + 4px);
      box-shadow: 0 22px 52px rgba(36, 41, 47, 0.1);
      padding: 1.35rem;
      margin-bottom: 1.75rem;
    }
    .search-bar {
      display: grid;
      grid-template-columns: minmax(200px, 280px) minmax(0, 1fr) auto;
      gap: 0.85rem;
      align-items: center;
    }
    .search-bar input {
      width: 100%;
      background: #f8fafc;
      border: 1px solid var(--border);
      border-radius: 12px;
      color: var(--text);
      font-family: 'DM Mono', monospace;
      font-size: 0.95rem;
      padding: 0.95rem 1rem;
      outline: none;
    }
    .search-bar button {
      background: var(--accent);
      color: white;
      border: none;
      border-radius: 12px;
      padding: 0.95rem 1.4rem;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      cursor: pointer;
    }
    .search-bar button:hover { opacity: 0.94; }
    .form-card {
      background: rgba(255,255,255,0.96);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 2rem;
      box-shadow: 0 22px 40px rgba(36, 41, 47, 0.08);
      margin-top: 1rem;
    }
    .form-row {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 1rem;
    }
    .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }
    input, select, textarea {
      background: rgba(248, 250, 252, 0.9);
      border: 1px solid var(--border);
      border-radius: 12px;
      color: var(--text);
      font-family: 'DM Mono', monospace;
      font-size: 0.95rem;
      padding: 0.95rem 1rem;
      outline: none;
      backdrop-filter: blur(10px);
    }
    input:focus, select:focus, textarea:focus { border-color: var(--accent); }
    textarea {
      min-height: 150px;
      resize: vertical;
      line-height: 1.7;
    }
    .button-row {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin-top: 1.25rem;
    }
    .button-primary {
      background: var(--accent);
      color: white;
      border: none;
      border-radius: 12px;
      padding: 0.95rem 1.5rem;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      cursor: pointer;
      transition: opacity 0.2s ease;
    }
    .button-primary:hover:not(:disabled) { opacity: 0.92; }
    .button-primary:disabled { opacity: 0.5; cursor: not-allowed; }
    .button-secondary {
      background: transparent;
      border: 1px solid var(--border);
      border-radius: 12px;
      color: var(--text);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.95rem 1.4rem;
    }
    .status {
      font-family: 'DM Mono', monospace;
      font-size: 0.88rem;
      margin-bottom: 1rem;
      padding: 1rem 1.15rem;
      border-radius: 12px;
    }
    .status.success {
      color: #1f7a3d;
      background: #ecf9ef;
      border: 1px solid #c6ebd3;
    }
    .status.error {
      color: #b02a37;
      background: #fdecea;
      border: 1px solid #f5c6cb;
    }
    @media (max-width: 760px) {
      .hero-card, .form-card { padding: 1.5rem; }
      .form-row { grid-template-columns: 1fr; }
      .search-bar { grid-template-columns: 1fr; }
      .button-row { justify-content: stretch; }
    }
  </style>
</head>
<body>
<div class="wrapper">
  <header>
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
    <a href="index.html" class="back-btn">← Back</a>
  </header>

  <div class="page-title">
    <div class="page-tag">Update</div>
    <h1>Update an Existing <span>Ticket</span></h1>
    <p>Find a ticket by ID and change the details. Use the form below to update ticket information without creating a new record.</p>
  </div>

  <div class="hero-card">
    <form method="GET" class="search-bar">
      <input type="number" name="id" placeholder="Enter Ticket ID—#0001 or 1" min="1" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>" required>
      <button type="submit">Load Ticket</button>
    </form>
  </div>

  <?php if ($searched && !$ticket): ?>
    <div class="status error">No ticket found with ID #<?= intval($_GET['id']) ?>.</div>
  <?php endif; ?>

  <?php if ($ticket): ?>
    <?php if ($updated): ?>
      <div class="status success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="form-card">
      <form method="POST">
        <input type="hidden" name="id" value="<?= intval($ticket['id']) ?>">

        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="name" value="<?= htmlspecialchars($ticket['name']) ?>" required>
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" value="<?= htmlspecialchars($ticket['email']) ?>" required>
        </div>

        <div class="form-group">
          <label>Issue</label>
          <input type="text" name="issue" value="<?= htmlspecialchars($ticket['issue']) ?>" required>
        </div>

        <div class="form-group">
          <label>Department</label>
          <select name="dept" required>
            <option value="" disabled <?= empty($ticket['dept']) ? 'selected' : '' ?>>Choose department</option>
            <?php foreach ($dept_names as $key => $label): ?>
              <option value="<?= $key ?>" <?= $ticket['dept'] == $key ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Contact Number</label>
          <input type="text" name="phone_no" value="<?= htmlspecialchars($ticket['phone_no']) ?>" required>
        </div>

        <div class="form-group">
          <label>Priority</label>
          <select name="priority" required>
            <option value="Normal" <?= $ticket['priority'] === 'Normal' ? 'selected' : '' ?>>Normal</option>
            <option value="High" <?= $ticket['priority'] === 'High' ? 'selected' : '' ?>>High</option>
            <option value="Urgent" <?= $ticket['priority'] === 'Urgent' ? 'selected' : '' ?>>Urgent</option>
          </select>
        </div>

        <div class="form-group" style="grid-column: 1 / -1;">
          <label>Description</label>
          <textarea name="description" required><?= htmlspecialchars($ticket['description']) ?></textarea>
        </div>

        <div class="button-row">
          <button type="submit" id="saveBtn" class="button-primary" disabled>Save Changes</button>
          <a href="search.php" class="button-secondary">View Ticket</a>
        </div>
        <?php if ($error): ?>
          <div class="status error">Error updating ticket: <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
      </form>
    </div>
  <?php endif; ?>
</div>

<script>
  <?php if ($ticket): ?>
    const form = document.querySelector('form[method="POST"]');
    const saveBtn = document.getElementById('saveBtn');
    const inputs = form.querySelectorAll('input, select, textarea');
    const initialValues = {};

    inputs.forEach(input => {
      initialValues[input.name] = input.value;
      input.addEventListener('input', checkChanges);
      input.addEventListener('change', checkChanges);
    });

    function checkChanges() {
      let changed = false;
      inputs.forEach(input => {
        if (input.value !== initialValues[input.name]) {
          changed = true;
        }
      });
      saveBtn.disabled = !changed;
    }
  <?php endif; ?>
</script>
</body>
</html>