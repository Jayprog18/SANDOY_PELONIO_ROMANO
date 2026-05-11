<?php

$connection = new mysqli("localhost", "root", "", "finalproject");

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$deleted = false;
$error = null;
$deleted_id = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["id"]) &&
    $_POST["id"] !== '') {

    $id = intval($_POST["id"]);
    $deleted_id = $id;

    $stmt = $connection->prepare(
        "SELECT id FROM tickets WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {

        $deleteStmt = $connection->prepare(
            "DELETE FROM tickets WHERE id = ?"
        );

        $deleteStmt->bind_param("i", $id);

        if ($deleteStmt->execute()) {

            $deleted = true;

        } else {

            $error = $deleteStmt->error;

        }

        $deleteStmt->close();

    } else {

        $error =
        "No ticket found with ID #" .
        str_pad($id, 4, '0', STR_PAD_LEFT) . ".";

    }

    $stmt->close();
}

$connection->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

  <title>MIS Help Desk | Delete Ticket</title>

  <meta charset="UTF-8">

  <meta name="viewport"
  content="width=device-width, initial-scale=1.0">

  <!-- Fonts -->

  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap"
  rel="stylesheet">

  <!-- Icons -->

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
      --card: rgba(255,255,255,0.72);
      --border: rgba(255,255,255,0.45);
      --accent:#2469a8;
      --accent2:#0ea5e9;
      --danger:#ef4444;
      --danger2:#dc2626;
      --text:#1e293b;
      --muted:#64748b;
      --radius:22px;
    }

    body{
      font-family:'Syne',sans-serif;
      min-height:100vh;
      background:var(--bg);
      color:var(--text);
      overflow-x:hidden;
      position:relative;
    }

    /* Background */

    body::before{
      content:'';
      position:fixed;
      inset:0;
      background:url('images/ctu.jpg') no-repeat center center;
      background-size:cover;
      opacity:0.08;
      z-index:-3;
    }

    body::after{
      content:'';
      position:fixed;
      width:500px;
      height:500px;
      border-radius:50%;
      background:rgba(14,165,233,0.15);
      top:-150px;
      right:-100px;
      filter:blur(100px);
      z-index:-2;
      animation:floatBlob 8s ease-in-out infinite alternate;
    }

    @keyframes floatBlob{
      from{
        transform:translateY(0px);
      }
      to{
        transform:translateY(35px);
      }
    }

    .wrapper{
      max-width:1150px;
      margin:auto;
      padding:2rem;
      position:relative;
      z-index:2;
    }

    /* HEADER */

    header{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:3rem;
      flex-wrap:wrap;
      gap:1rem;
    }

    .logo-area{
      display:flex;
      align-items:center;
      gap:1rem;
    }

    .logo-badge{
      width:70px;
      height:70px;
      border-radius:18px;
      object-fit:cover;
      border:2px solid rgba(255,255,255,0.5);
      box-shadow:0 10px 30px rgba(0,0,0,0.08);
    }

    .logo-text{
      font-size:1.2rem;
      font-weight:800;
    }

    .logo-text small{
      display:block;
      font-family:'DM Mono',monospace;
      font-size:0.68rem;
      letter-spacing:0.15em;
      text-transform:uppercase;
      color:var(--muted);
    }

    /* NAVIGATION */

    .header-right{
      display:flex;
      align-items:center;
      gap:1rem;
      flex-wrap:wrap;
    }

    .nav-glass-holder{
      background:rgba(255,255,255,0.35);
      backdrop-filter:blur(14px);
      border-radius:60px;
      padding:0.5rem 1rem;
      border:1px solid rgba(255,255,255,0.45);
      box-shadow:0 10px 25px rgba(0,0,0,0.06);
    }

    .nav-links{
      display:flex;
      gap:0.4rem;
      flex-wrap:wrap;
    }

    .nav-link{
      text-decoration:none;
      font-family:'DM Mono',monospace;
      font-size:0.72rem;
      color:#334155;
      padding:0.65rem 1rem;
      border-radius:40px;
      transition:0.25s ease;
    }

    .nav-link:hover{
      background:rgba(255,255,255,0.7);
      color:var(--accent);
      transform:translateY(-2px);
    }

    .nav-link.active{
      background:white;
      color:var(--danger);
      font-weight:700;
      box-shadow:0 4px 12px rgba(0,0,0,0.06);
    }

    .back-btn{
      text-decoration:none;
      font-family:'DM Mono',monospace;
      color:white;
      background:linear-gradient(135deg,#2469a8,#0ea5e9);
      padding:0.8rem 1.3rem;
      border-radius:999px;
      font-size:0.75rem;
      transition:0.25s ease;
      box-shadow:0 10px 25px rgba(36,105,168,0.2);
    }

    .back-btn:hover{
      transform:translateY(-2px);
    }

    /* TITLE */

    .page-title{
      max-width:700px;
      margin-bottom:2rem;
      animation:fadeUp 0.7s ease;
    }

    .page-tag{
      display:inline-block;
      font-family:'DM Mono',monospace;
      font-size:0.7rem;
      letter-spacing:0.16em;
      text-transform:uppercase;
      color:var(--danger);
      margin-bottom:0.8rem;
    }

    .page-title h1{
      font-size:3rem;
      line-height:1.1;
      font-weight:800;
    }

    .page-title span{
      background:linear-gradient(90deg,#ef4444,#dc2626);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }

    .page-title p{
      margin-top:1rem;
      font-family:'DM Mono',monospace;
      color:var(--muted);
      line-height:1.8;
      font-size:0.82rem;
    }

    /* FORM */

    .form-card{
      max-width:700px;
      background:rgba(255,255,255,0.72);
      backdrop-filter:blur(16px);
      border:1px solid rgba(255,255,255,0.45);
      border-radius:28px;
      padding:2.5rem;
      box-shadow:0 12px 40px rgba(0,0,0,0.08);
      animation:fadeUp 0.8s ease;
    }

    .warning-box{
      background:rgba(239,68,68,0.08);
      border:1px solid rgba(239,68,68,0.18);
      padding:1.2rem 1.4rem;
      border-radius:16px;
      margin-bottom:2rem;
      display:flex;
      gap:1rem;
      align-items:flex-start;
      font-family:'DM Mono',monospace;
      font-size:0.78rem;
      color:#b91c1c;
      line-height:1.8;
    }

    .warning-box i{
      margin-top:2px;
      font-size:1rem;
    }

    .form-group{
      display:flex;
      flex-direction:column;
      gap:0.6rem;
      margin-bottom:1.8rem;
    }

    label{
      font-family:'DM Mono',monospace;
      font-size:0.75rem;
      color:var(--muted);
      letter-spacing:0.04em;
    }

    input{
      padding:1rem 1.1rem;
      border-radius:16px;
      border:1px solid rgba(0,0,0,0.08);
      background:rgba(255,255,255,0.75);
      font-family:'DM Mono',monospace;
      font-size:0.95rem;
      outline:none;
      transition:0.25s ease;
    }

    input::placeholder{
      color:#94a3b8;
    }

    input:focus{
      border-color:var(--danger);
      box-shadow:
      0 0 0 4px rgba(239,68,68,0.12),
      0 8px 20px rgba(239,68,68,0.08);
    }

    .delete-btn{
      width:100%;
      border:none;
      border-radius:16px;
      padding:1rem;
      background:linear-gradient(135deg,#ef4444,#dc2626);
      color:white;
      font-size:1rem;
      font-weight:800;
      cursor:pointer;
      transition:0.25s ease;
      box-shadow:0 12px 30px rgba(239,68,68,0.25);
    }

    .delete-btn:hover{
      transform:translateY(-2px);
    }

    /* RESULT */

    .result{
      max-width:700px;
      background:rgba(255,255,255,0.72);
      backdrop-filter:blur(16px);
      border-radius:28px;
      padding:3rem;
      text-align:center;
      box-shadow:0 12px 40px rgba(0,0,0,0.08);
      animation:fadeUp 0.7s ease;
    }

    .result .icon{
      font-size:4rem;
      margin-bottom:1rem;
    }

    .result h2{
      font-size:2rem;
      margin-bottom:1rem;
      font-weight:800;
    }

    .result p{
      font-family:'DM Mono',monospace;
      color:var(--muted);
      line-height:1.8;
      margin-bottom:2rem;
    }

    .home-btn{
      display:inline-block;
      text-decoration:none;
      background:linear-gradient(135deg,#2469a8,#0ea5e9);
      color:white;
      padding:1rem 2rem;
      border-radius:16px;
      font-weight:700;
      transition:0.25s ease;
      box-shadow:0 10px 25px rgba(36,105,168,0.2);
    }

    .home-btn:hover{
      transform:translateY(-2px);
    }

    @keyframes fadeUp{
      from{
        opacity:0;
        transform:translateY(20px);
      }
      to{
        opacity:1;
        transform:translateY(0);
      }
    }

    /* MOBILE */

    @media(max-width:768px){

      .wrapper{
        padding:1.2rem;
      }

      header{
        flex-direction:column;
        align-items:flex-start;
      }

      .page-title h1{
        font-size:2rem;
      }

      .form-card,
      .result{
        padding:2rem 1.4rem;
      }

    }

  </style>

</head>

<body>

<div class="wrapper">

  <!-- HEADER -->

  <header>

    <div class="logo-area">

      <img src="images/logo.jpg"
      alt="MIS Logo"
      class="logo-badge"
      onerror="this.style.display='none'">

      <div class="logo-text">
        MIS Help Desk
        <small>IT SUPPORT PORTAL</small>
      </div>

    </div>

    <div class="header-right">

      <div class="nav-glass-holder">

        <div class="nav-links">
            <a href="index.html" class="nav-link">Home</a>
            <a href="send_ticket.html" class="nav-link">Create</a>
            <a href="search.php" class="nav-link">Search</a>
            <a href="update_ticket.php" class="nav-link">Update</a>
            <a href="delete.php" class="nav-link active">Delete</a>
            <a href="diy_corner.html" class="nav-link">DIY Corner</a>
            <a href="viewguide.php" class="nav-link">Guides</a>
        </div>

      </div>

      <a href="index.html"
      class="back-btn">
        ← Back
      </a>

    </div>

  </header>

  <!-- SUCCESS -->

  <?php if ($deleted): ?>

    <div class="result">

      <div class="icon">
        🗑️
      </div>

      <h2>
        Ticket Deleted
      </h2>

      <p>

        Ticket
        #<?= str_pad($deleted_id, 4, '0', STR_PAD_LEFT) ?>

        has been permanently removed from the system.

      </p>

      <a href="index.html"
      class="home-btn">

        Back to Home →

      </a>

    </div>

  <!-- ERROR -->

  <?php elseif ($error && $deleted_id): ?>

    <div class="result">

      <div class="icon">
        ❌
      </div>

      <h2>
        Could Not Delete
      </h2>

      <p>

        <?= htmlspecialchars($error) ?>

      </p>

      <a href="delete.php"
      class="home-btn">

        Try Again

      </a>

    </div>

  <!-- FORM -->

  <?php else: ?>

    <div class="page-title">

      <div class="page-tag">
        Remove
      </div>

      <h1>
        Delete a <span>Ticket</span>
      </h1>

      <p>
        Enter the Ticket ID below to permanently
        remove it from the MIS Help Desk system.
      </p>

    </div>

    <div class="form-card">

      <div class="warning-box">

        <i class="fa-solid fa-triangle-exclamation"></i>

        <div>

          This action is permanent and cannot be undone.
          Please double-check the Ticket ID before deleting.

        </div>

      </div>

      <form method="POST">

        <div class="form-group">

          <label>
            Ticket ID
          </label>

          <input type="number"
          name="id"
          placeholder="Enter Ticket ID (e.g. 42)"
          min="1"
          required>

        </div>

        <button type="submit"
        class="delete-btn">

          <i class="fa-solid fa-trash"></i>
          Delete Ticket

        </button>

      </form>

    </div>

  <?php endif; ?>

</div>

</body>
</html>