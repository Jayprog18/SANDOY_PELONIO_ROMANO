<?php
$success = isset($_GET['success']) && $_GET['success'] == 1;
$guide_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$error = isset($_GET['error']) ? urldecode($_GET['error']) : null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>MIS Help Desk | Guide Status</title>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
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
      --border: rgba(255,255,255,0.4);

      --accent:#2469a8;
      --accent2:#0ea5e9;
      --accent3:#22c55e;

      --text:#1e293b;
      --muted:#64748b;

      --radius:22px;

    }

    body{

      font-family:'Syne',sans-serif;
      background:var(--bg);
      min-height:100vh;
      color:var(--text);

      display:flex;
      align-items:center;
      justify-content:center;

      overflow:hidden;
      position:relative;

    }

    body::before{

      content:'';
      position:fixed;
      inset:0;

      background:url('images/ctu.jpg')
      no-repeat center center;

      background-size:cover;

      opacity:0.08;

      z-index:-3;

    }

    body::after{

      content:'';
      position:fixed;

      width:500px;
      height:500px;

      background:rgba(14,165,233,0.18);

      border-radius:50%;

      top:-120px;
      right:-120px;

      filter:blur(100px);

      z-index:-2;

      animation:float 8s ease-in-out infinite alternate;

    }

    @keyframes float{
      from{transform:translateY(0);}
      to{transform:translateY(40px);}
    }

    /* NAV */

    .nav{

      position:fixed;
      top:0;
      left:0;
      right:0;

      display:flex;
      justify-content:space-between;
      align-items:center;

      padding:1rem 2rem;

      background:rgba(255,255,255,0.55);
      backdrop-filter:blur(14px);

      border-bottom:1px solid rgba(0,0,0,0.05);

      z-index:10;

    }

    .logo{

      display:flex;
      align-items:center;
      gap:0.8rem;

    }

    .logo img{

      width:45px;
      height:45px;

      border-radius:12px;

    }

    .logo span{

      font-weight:800;

    }

    .nav a{

      margin-left:1rem;
      text-decoration:none;

      font-family:'DM Mono',monospace;
      font-size:0.75rem;

      color:var(--muted);

      padding:0.4rem 0.8rem;

      border-radius:10px;

      transition:0.2s;

    }

    .nav a:hover{

      color:var(--accent);
      background:white;

    }

    /* CARD */

    .card{

      width:90%;
      max-width:520px;

      background:var(--card);

      backdrop-filter:blur(18px);

      border:1px solid var(--border);

      border-radius:var(--radius);

      padding:3rem 2.5rem;

      text-align:center;

      box-shadow:0 20px 50px rgba(0,0,0,0.08);

      animation:fadeUp 0.6s ease;

    }

    @keyframes fadeUp{
      from{opacity:0; transform:translateY(20px);}
      to{opacity:1; transform:translateY(0);}
    }

    .icon{
      font-size:3.5rem;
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

    /* ID BOX */

    .guide-id{

      background:rgba(34,197,94,0.08);

      border:1px solid rgba(34,197,94,0.25);

      border-radius:14px;

      padding:1.2rem;

      margin:1.5rem 0;

    }

    .guide-id small{

      display:block;

      font-family:'DM Mono',monospace;

      font-size:0.65rem;

      color:var(--muted);

      text-transform:uppercase;

      margin-bottom:0.3rem;

    }

    .guide-id strong{

      font-size:2rem;

      color:var(--accent3);

    }

    /* BUTTONS */

    .btns{

      display:flex;
      gap:0.8rem;
      justify-content:center;
      flex-wrap:wrap;

      margin-top:1rem;

    }

    .btn{

      text-decoration:none;

      font-family:'Syne',sans-serif;
      font-weight:700;

      padding:0.9rem 1.5rem;

      border-radius:12px;

      transition:0.2s;

      font-size:0.85rem;

    }

    .btn-primary{

      color:white;

      background:linear-gradient(135deg,var(--accent),var(--accent2));

    }

    .btn-secondary{

      color:var(--text);

      border:1px solid var(--border);

      background:rgba(255,255,255,0.7);

    }

    .btn:hover{
      opacity:0.85;
      transform:translateY(-2px);
    }

    /* PROGRESS */

    .progress{

      width:100%;
      height:4px;

      background:var(--border);

      border-radius:100px;

      overflow:hidden;

      margin-bottom:1.5rem;

    }

    .progress-bar{

      height:100%;

      width:0;

      background:linear-gradient(90deg,var(--accent),var(--accent3));

      animation:fill 1.2s ease forwards;

    }

    @keyframes fill{
      to{width:100%;}
    }

  </style>

</head>

<body>

<!-- NAV -->
<div class="nav">

  <div class="logo">

    <img src="images/logo.jpg">

    <span>MIS Help Desk</span>

  </div>

  <div>

    <a href="index.html">Home</a>
    <a href="send_ticket.html">Create</a>
    <a href="update.php">Update</a>
    <a href="search.php">Search</a>
    <a href="delete.php">Delete</a>
    <a href="diy_corner.html">DIY</a>
    <a href="viewguide.php">Guides</a>

  </div>

</div>

<!-- CARD -->
<div class="card">

<?php if ($success): ?>

  <div class="icon">📚</div>

  <div class="tag">Guide Published</div>

  <h1>Guide Added!</h1>

  <div class="guide-id">

    <small>Guide ID</small>

    <strong>#<?= str_pad($guide_id, 4, '0', STR_PAD_LEFT) ?></strong>

  </div>

  <p>
    Your troubleshooting guide is now saved and available in the system.
  </p>

  <div class="progress">
    <div class="progress-bar"></div>
  </div>

  <div class="btns">

    <a href="viewguide.php" class="btn btn-secondary">
      View Guides
    </a>

    <a href="index.html" class="btn btn-primary">
      Home →
    </a>

  </div>

<?php else: ?>

  <div class="icon">⚠️</div>

  <div class="tag">Error</div>

  <h1>Failed to Add Guide</h1>

  <p><?= htmlspecialchars($error) ?></p>

  <div class="btns">

    <a href="diy_corner.html" class="btn btn-primary">
      Try Again
    </a>

  </div>

<?php endif; ?>

</div>

</body>
</html>