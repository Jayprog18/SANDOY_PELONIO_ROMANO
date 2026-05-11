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

$stmt = $connection->prepare("
    INSERT INTO tickets (name, email, issue, dept, phone_no, priority, description)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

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

  <title>MIS Help Desk | Ticket Status</title>

  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">

  <link rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>

    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
    }

    :root{
      --bg: linear-gradient(135deg,#f8fafc,#e2e8f0);
      --card: rgba(255,255,255,0.75);
      --accent:#2469a8;
      --accent2:#0ea5e9;
      --text:#1e293b;
      --muted:#64748b;
      --radius:22px;
    }

    body{
      font-family:'Syne',sans-serif;
      background:var(--bg);
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      position:relative;
      overflow:hidden;
      padding-top:90px;
    }

    body::before{
      content:'';
      position:fixed;
      inset:0;
      background:url('images/ctu.jpg') no-repeat center center;
      background-size:cover;
      opacity:0.08;
      z-index:-2;
    }

    body::after{
      content:'';
      position:fixed;
      width:450px;
      height:450px;
      background:rgba(14,165,233,0.18);
      border-radius:50%;
      top:-120px;
      right:-120px;
      filter:blur(100px);
      z-index:-1;
    }

    /* ===== NAVBAR ===== */

    .navbar{
      position:fixed;
      top:0;
      left:0;
      right:0;

      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;

      padding:1rem 2rem;

      background:rgba(255,255,255,0.4);
      backdrop-filter:blur(14px);

      border-bottom:1px solid rgba(0,0,0,0.05);

      z-index:10;
    }

    .logo-area{
      display:flex;
      align-items:center;
      gap:0.8rem;
    }

    .logo-area img{
      width:45px;
      height:45px;
      border-radius:12px;
    }

    .logo-text{
      font-weight:800;
      color:#1e293b;
    }

    .logo-text small{
      display:block;
      font-family:'DM Mono',monospace;
      font-size:0.65rem;
      color:#64748b;
      text-transform:uppercase;
      letter-spacing:0.12em;
    }

    .nav-glass{
      display:flex;
      gap:0.3rem;
      flex-wrap:wrap;

      background:rgba(255,255,255,0.3);
      backdrop-filter:blur(12px);

      padding:0.4rem;
      border-radius:999px;

      border:1px solid rgba(255,255,255,0.4);
    }

    .nav-link{
      text-decoration:none;
      font-family:'DM Mono',monospace;
      font-size:0.72rem;
      color:#475569;

      padding:0.6rem 1rem;
      border-radius:999px;

      transition:0.25s ease;
    }

    .nav-link:hover{
      background:rgba(255,255,255,0.7);
      color:#2469a8;
      transform:translateY(-2px);
    }

    .back-btn{
      text-decoration:none;
      font-family:'DM Mono',monospace;
      font-size:0.7rem;

      color:white;
      background:linear-gradient(135deg,#2469a8,#0ea5e9);

      padding:0.65rem 1.2rem;
      border-radius:999px;

      box-shadow:0 10px 25px rgba(36,105,168,0.25);
    }

    .back-btn:hover{
      transform:translateY(-2px);
    }

    /* ===== CARD ===== */

    .card{
      width:90%;
      max-width:520px;

      background:var(--card);
      backdrop-filter:blur(18px);

      border-radius:var(--radius);
      padding:3rem 2.5rem;

      text-align:center;

      box-shadow:0 20px 50px rgba(0,0,0,0.08);
    }

    .icon{
      font-size:3rem;
      margin-bottom:1rem;
    }

    .tag{
      font-family:'DM Mono',monospace;
      font-size:0.7rem;
      letter-spacing:0.2em;
      text-transform:uppercase;
      color:var(--accent);
      margin-bottom:0.8rem;
    }

    h1{
      font-size:2rem;
      font-weight:800;
      margin-bottom:1rem;
    }

    p{
      font-family:'DM Mono',monospace;
      font-size:0.85rem;
      color:var(--muted);
      line-height:1.7;
      margin-bottom:1.5rem;
    }

    .ticket{
      background:rgba(36,105,168,0.08);
      border:1px solid rgba(36,105,168,0.2);
      padding:1.2rem;
      border-radius:14px;
      margin:1.5rem 0;
    }

    .ticket small{
      font-family:'DM Mono',monospace;
      font-size:0.65rem;
      color:var(--muted);
      text-transform:uppercase;
      display:block;
      margin-bottom:0.3rem;
    }

    .ticket strong{
      font-size:2rem;
      color:var(--accent);
    }

    .btn{
      display:inline-block;
      margin-top:1rem;
      padding:0.9rem 2rem;
      border-radius:12px;
      text-decoration:none;
      font-weight:700;
      color:white;
      background:linear-gradient(135deg,var(--accent),var(--accent2));
    }

    .btn:hover{
      transform:translateY(-2px);
      opacity:0.9;
    }

  </style>

</head>

<body>

<!-- NAVBAR -->
<header class="navbar">

  <div class="logo-area">
    <img src="images/logo.jpg">
    <div class="logo-text">
      MIS Help Desk
      <small>IT SUPPORT PORTAL</small>
    </div>
  </div>

  <nav class="nav-glass">
    <a href="index.html" class="nav-link">Home</a>
    <a href="send_ticket.html" class="nav-link">Create</a>
    <a href="search.php" class="nav-link">Search</a>
    <a href="update_ticket.php" class="nav-link">Update</a>
    <a href="delete.php" class="nav-link">Delete</a>
    <a href="diy_corner.html" class="nav-link">DIY</a>
    <a href="viewguide.php" class="nav-link">Guides</a>
  </nav>

  <a href="index.html" class="back-btn">← Back</a>

</header>

<!-- CARD -->
<div class="card <?= $success ? '' : 'error' ?>">

<?php if ($success): ?>

  <div class="icon">
    <i class="fa-regular fa-circle-check"></i>
  </div>
  <div class="tag">Ticket Submitted</div>

  <h1>Success!</h1>

  <p>Your request has been recorded. Save your Ticket ID below.</p>

  <div class="ticket">
    <small>Your Ticket ID</small>
    <strong>#<?= str_pad($ticket_id, 4, '0', STR_PAD_LEFT) ?></strong>
  </div>

  <a href="index.html" class="btn">Back to Home →</a>

<?php else: ?>

  <div class="icon">
    <i class="fa-solid fa-triangle-exclamation"></i>
  </div>
  <div class="tag">Error</div>

  <h1>Submission Failed</h1>

  <p><?= htmlspecialchars($error) ?></p>

  <a href="send_ticket.html" class="btn">Try Again</a>

<?php endif; ?>

</div>

</body>
</html>