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

    $stmt = $connection->prepare("
        SELECT * FROM diy
        WHERE problem LIKE ? OR troubleshooting LIKE ?
        ORDER BY created_at DESC
    ");

    $stmt->bind_param("ss", $query, $query);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    $result = $connection->query("
        SELECT * FROM diy
        ORDER BY created_at DESC
    ");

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

  <title>MIS Help Desk | View Guides</title>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- FONTS -->

  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">

  <!-- FONT AWESOME -->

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
      --text:#1e293b;
      --muted:#64748b;
      --radius:20px;
    }

    body{
      font-family:'Syne',sans-serif;
      background:var(--bg);
      min-height:100vh;
      color:var(--text);
      overflow-x:hidden;
      position:relative;
    }

    /* BACKGROUND */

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
      background:rgba(56,189,248,0.18);
      border-radius:50%;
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
        transform:translateY(40px);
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
      font-size:0.7rem;
      letter-spacing:0.15em;
      color:var(--muted);
      text-transform:uppercase;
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
      border:1px solid rgba(255,255,255,0.4);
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
      color:var(--accent);
      font-weight:700;
      box-shadow:0 4px 12px rgba(0,0,0,0.06);
    }

    .back-btn{
      text-decoration:none;
      font-family:'DM Mono',monospace;
      color:white;
      background:linear-gradient(90deg,#2469a8,#0ea5e9);
      padding:0.75rem 1.2rem;
      border-radius:999px;
      font-size:0.75rem;
      transition:0.25s ease;
      box-shadow:0 8px 20px rgba(36,105,168,0.2);
    }

    .back-btn:hover{
      transform:translateY(-2px);
    }

    /* PAGE TITLE */

    .page-title{
      margin-bottom:2.5rem;
      animation:fadeUp 0.7s ease;
      max-width:700px;
    }

    .page-tag{
      display:inline-block;
      font-family:'DM Mono',monospace;
      font-size:0.7rem;
      letter-spacing:0.16em;
      text-transform:uppercase;
      color:var(--accent);
      margin-bottom:0.8rem;
    }

    .page-title h1{
      font-size:3rem;
      line-height:1.1;
      font-weight:800;
    }

    .page-title span{
      background:linear-gradient(90deg,#2469a8,#0ea5e9);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }

    .page-title p{
      margin-top:1rem;
      font-family:'DM Mono',monospace;
      color:var(--muted);
      line-height:1.7;
      font-size:0.85rem;
    }

    /* SEARCH BAR */

    .search-bar{
      display:flex;
      gap:1rem;
      background:rgba(255,255,255,0.72);
      backdrop-filter:blur(16px);
      border:1px solid rgba(255,255,255,0.4);
      border-radius:24px;
      padding:1.2rem;
      margin-bottom:2rem;
      box-shadow:0 12px 40px rgba(0,0,0,0.08);
      animation:fadeUp 0.8s ease;
    }

    .search-bar input{
      flex:1;
      border:none;
      outline:none;
      background:rgba(255,255,255,0.75);
      border-radius:16px;
      padding:1rem 1.2rem;
      font-family:'DM Mono',monospace;
      font-size:0.9rem;
      border:1px solid rgba(0,0,0,0.08);
      transition:0.25s ease;
    }

    .search-bar input:focus{
      border-color:var(--accent);
      box-shadow:
      0 0 0 4px rgba(36,105,168,0.12),
      0 8px 20px rgba(36,105,168,0.08);
    }

    .search-bar button{
      border:none;
      padding:1rem 1.5rem;
      border-radius:16px;
      background:linear-gradient(135deg,#2469a8,#0ea5e9);
      color:white;
      font-family:'Syne',sans-serif;
      font-weight:700;
      cursor:pointer;
      transition:0.25s ease;
      box-shadow:0 10px 25px rgba(36,105,168,0.25);
    }

    .search-bar button:hover{
      transform:translateY(-2px);
    }

    /* GUIDE CARD */

    .guides-list{
      display:flex;
      flex-direction:column;
      gap:1.5rem;
    }

    .guide-card{
      background:rgba(255,255,255,0.72);
      backdrop-filter:blur(16px);
      border:1px solid rgba(255,255,255,0.4);
      border-radius:25px;
      overflow:hidden;
      box-shadow:0 12px 40px rgba(0,0,0,0.08);
      animation:fadeUp 0.8s ease;
    }

    .guide-top{
      padding:1.3rem 1.8rem;
      display:flex;
      justify-content:space-between;
      align-items:center;
      background:rgba(36,105,168,0.05);
      border-bottom:1px solid rgba(0,0,0,0.05);
      flex-wrap:wrap;
      gap:1rem;
    }

    .guide-id{
      font-family:'DM Mono',monospace;
      color:var(--accent);
      font-size:0.9rem;
      font-weight:700;
    }

    .guide-badge{
      padding:0.55rem 1rem;
      border-radius:999px;
      background:rgba(36,105,168,0.08);
      color:var(--accent);
      font-size:0.7rem;
      font-family:'DM Mono',monospace;
      letter-spacing:0.1em;
      text-transform:uppercase;
      border:1px solid rgba(36,105,168,0.15);
    }

    .guide-body{
      padding:2rem;
    }

    .field{
      margin-bottom:1.8rem;
    }

    .field:last-child{
      margin-bottom:0;
    }

    .field-label{
      font-family:'DM Mono',monospace;
      font-size:0.68rem;
      letter-spacing:0.15em;
      text-transform:uppercase;
      color:var(--accent);
      margin-bottom:0.8rem;
    }

    .field-value{
      font-size:1.15rem;
      font-weight:700;
      line-height:1.6;
    }

    .field-steps{
      font-family:'DM Mono',monospace;
      line-height:2;
      color:#334155;
      white-space:pre-wrap;
      font-size:0.85rem;
      background:rgba(255,255,255,0.65);
      border:1px solid rgba(0,0,0,0.05);
      padding:1.4rem;
      border-radius:18px;
    }

    /* EMPTY STATE */

    .not-found{
      background:rgba(255,255,255,0.72);
      backdrop-filter:blur(16px);
      border-radius:25px;
      padding:4rem 2rem;
      text-align:center;
      border:1px solid rgba(255,255,255,0.4);
      box-shadow:0 12px 40px rgba(0,0,0,0.08);
    }

    .not-found i{
      font-size:3rem;
      color:var(--accent);
      margin-bottom:1rem;
    }

    .not-found h2{
      margin-bottom:0.8rem;
      font-size:1.5rem;
    }

    .not-found p{
      color:var(--muted);
      font-family:'DM Mono',monospace;
      line-height:1.7;
      font-size:0.82rem;
    }

    .btn-primary{
      display:inline-block;
      margin-top:1.5rem;
      text-decoration:none;
      padding:0.95rem 1.4rem;
      border-radius:16px;
      background:linear-gradient(135deg,#2469a8,#0ea5e9);
      color:white;
      font-weight:700;
      transition:0.25s ease;
      box-shadow:0 10px 25px rgba(36,105,168,0.25);
    }

    .btn-primary:hover{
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

      .page-title h1{
        font-size:2rem;
      }

      header{
        flex-direction:column;
        align-items:flex-start;
      }

      .header-right{
        width:100%;
        justify-content:space-between;
      }

      .search-bar{
        flex-direction:column;
      }

      .search-bar button{
        width:100%;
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
      class="logo-badge">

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
          <a href="delete.php" class="nav-link">Delete</a>
          <a href="diy_corner.html" class="nav-link">DIY Corner</a>
          <a href="viewguide.php" class="nav-link active">Guides</a>
        </div>

      </div>

      <a href="index.html" class="back-btn">
        ← Back
      </a>

    </div>

  </header>

  <!-- PAGE TITLE -->

  <div class="page-title">

    <div class="page-tag">
      Explore
    </div>

    <h1>
      Troubleshooting <span>Guides</span>
    </h1>

    <p>
      Browse community-made troubleshooting solutions and self-help tutorials for common technical issues.
    </p>

  </div>

  <!-- SEARCH -->

  <form method="GET" class="search-bar">

    <input type="text"
    name="query"
    placeholder="Search guides by keyword..."
    value="<?= htmlspecialchars($_GET['query'] ?? '') ?>">

    <button type="submit">
      <i class="fa-solid fa-magnifying-glass"></i>
      Search
    </button>

  </form>

  <!-- GUIDE LIST -->

  <div class="guides-list">

    <?php if (!empty($guides)): ?>

      <?php foreach ($guides as $guide): ?>

        <div class="guide-card">

          <div class="guide-top">

            <div class="guide-id">
              Guide #<?= str_pad($guide['id'], 4, '0', STR_PAD_LEFT) ?>
            </div>

            <div class="guide-badge">
              DIY Guide
            </div>

          </div>

          <div class="guide-body">

            <div class="field">

              <div class="field-label">
                Problem
              </div>

              <div class="field-value">
                <?= htmlspecialchars($guide['problem']) ?>
              </div>

            </div>

            <div class="field">

              <div class="field-label">
                Troubleshooting Steps
              </div>

              <div class="field-steps">
                <?= nl2br(htmlspecialchars($guide['troubleshooting'])) ?>
              </div>

            </div>

          </div>

        </div>

      <?php endforeach; ?>

    <?php else: ?>

      <div class="not-found">

        <i class="fa-solid fa-book-open"></i>

        <h2>
          No Guides Found
        </h2>

        <p>
          <?= $searched
          ? 'No troubleshooting guides matched your search.'
          : 'There are currently no DIY guides available yet.' ?>
        </p>

        <a href="diy_corner.html" class="btn-primary">
          Add a Guide
        </a>

      </div>

    <?php endif; ?>

  </div>

</div>

</body>
</html>