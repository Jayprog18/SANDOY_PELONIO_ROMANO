<?php

$connection = new mysqli("localhost", "root", "", "finalproject");

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$results = [];
$searched = false;

if ($_SERVER["REQUEST_METHOD"] === "GET" &&
    isset($_GET["query"]) &&
    $_GET["query"] !== '') {

    $searched = true;

    $searchType = $_GET["type"] ?? "id";
    $query = trim($_GET["query"]);

    if ($searchType === "id") {

        $numericId = intval(preg_replace('/\D+/', '', $query));

        $stmt = $connection->prepare(
            "SELECT * FROM tickets WHERE id = ?"
        );

        $stmt->bind_param("i", $numericId);

    }

    elseif ($searchType === "fname" ||
            $searchType === "lname") {

        $searchQuery = "%$query%";

        $stmt = $connection->prepare(
            "SELECT * FROM tickets WHERE name LIKE ?"
        );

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

    /* Glow */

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

    /* TITLE */

    .page-title{
      margin-bottom:2rem;
      animation:fadeUp 0.7s ease;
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

    /* SEARCH BAR */

    .search-bar{
      display:flex;
      gap:1rem;
      flex-wrap:wrap;
      background:rgba(255,255,255,0.72);
      backdrop-filter:blur(16px);
      border:1px solid rgba(255,255,255,0.4);
      border-radius:25px;
      padding:1.5rem;
      margin-bottom:2rem;
      box-shadow:0 12px 40px rgba(0,0,0,0.08);
      animation:fadeUp 0.8s ease;
    }

    select,
    input{
      flex:1;
      min-width:180px;
      padding:1rem;
      border-radius:14px;
      border:1px solid rgba(0,0,0,0.08);
      background:rgba(255,255,255,0.75);
      font-family:'DM Mono',monospace;
      outline:none;
      transition:0.25s ease;
    }

    input:focus,
    select:focus{
      border-color:var(--accent);
      box-shadow:
      0 0 0 4px rgba(36,105,168,0.12),
      0 8px 20px rgba(36,105,168,0.08);
    }

    button{
      border:none;
      border-radius:14px;
      padding:1rem 1.6rem;
      background:linear-gradient(135deg,#2469a8,#0ea5e9);
      color:white;
      font-family:'Syne',sans-serif;
      font-weight:700;
      cursor:pointer;
      transition:0.25s ease;
      box-shadow:0 10px 25px rgba(36,105,168,0.25);
    }

    button:hover{
      transform:translateY(-2px);
    }

    /* RESULTS */

    .result-card{
      background:rgba(255,255,255,0.72);
      backdrop-filter:blur(16px);
      border:1px solid rgba(255,255,255,0.4);
      border-radius:25px;
      overflow:hidden;
      margin-bottom:1.5rem;
      box-shadow:0 12px 40px rgba(0,0,0,0.08);
      animation:fadeUp 0.8s ease;
    }

    .result-header{
      padding:1.4rem 2rem;
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;
      gap:1rem;
      border-bottom:1px solid rgba(0,0,0,0.06);
      background:rgba(36,105,168,0.05);
    }

    .ticket-num{
      font-size:1.3rem;
      font-family:'DM Mono',monospace;
      font-weight:600;
      color:var(--accent);
    }

    .priority-badge{
      padding:0.45rem 1rem;
      border-radius:999px;
      font-size:0.7rem;
      font-family:'DM Mono',monospace;
      letter-spacing:0.12em;
      text-transform:uppercase;
    }

    .p-Normal{
      background:rgba(59,130,246,0.12);
      color:#2563eb;
    }

    .p-High{
      background:rgba(245,158,11,0.12);
      color:#d97706;
    }

    .p-Urgent{
      background:rgba(239,68,68,0.12);
      color:#dc2626;
    }

    .result-body{
      padding:2rem;
    }

    .field{
      margin-bottom:1.3rem;
    }

    .field-label{
      font-family:'DM Mono',monospace;
      font-size:0.68rem;
      text-transform:uppercase;
      letter-spacing:0.12em;
      color:var(--muted);
      margin-bottom:0.4rem;
    }

    .field-value{
      line-height:1.7;
    }

    .fields-row{
      display:grid;
      grid-template-columns:1fr 1fr 1fr;
      gap:1rem;
    }

    .update-btn{
      display:inline-block;
      margin-top:1rem;
      text-decoration:none;
      background:linear-gradient(135deg,#2469a8,#0ea5e9);
      color:white;
      padding:0.9rem 1.8rem;
      border-radius:14px;
      font-weight:700;
      transition:0.25s ease;
      box-shadow:0 10px 25px rgba(36,105,168,0.2);
    }

    .update-btn:hover{
      transform:translateY(-2px);
    }

    /* EMPTY */

    .not-found{
      background:rgba(255,255,255,0.72);
      backdrop-filter:blur(16px);
      border-radius:25px;
      padding:4rem 2rem;
      text-align:center;
      box-shadow:0 12px 40px rgba(0,0,0,0.08);
    }

    .not-found .icon{
      font-size:3rem;
      margin-bottom:1rem;
    }

    .not-found p{
      font-family:'DM Mono',monospace;
      color:var(--muted);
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

      .fields-row{
        grid-template-columns:1fr;
      }

      .page-title h1{
        font-size:2rem;
      }

      .search-bar{
        flex-direction:column;
      }

      button{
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

          <a href="index.html"
          class="nav-link">
            Home
          </a>

          <a href="send_ticket.html"
          class="nav-link">
            Create
          </a>

          <a href="search.php"
          class="nav-link active">
            Search
          </a>

          <a href="update_ticket.php"
          class="nav-link">
            Update
          </a>

          <a href="delete.php"
          class="nav-link">
            Delete
          </a>

          <a href="diy_corner.html"
          class="nav-link">
            DIY
          </a>

          <a href="viewguide.php"
          class="nav-link">
            Guides
          </a>

        </div>

      </div>

      <a href="index.html"
      class="back-btn">
        ← Back
      </a>

    </div>

  </header>

  <!-- TITLE -->

  <div class="page-title">

    <div class="page-tag">
      Lookup
    </div>

    <h1>
      Search a <span>Ticket</span>
    </h1>

  </div>

  <!-- SEARCH -->

  <form method="GET"
  class="search-bar">

    <select name="type">

      <option value="id"
      <?= (isset($_GET['type']) &&
      $_GET['type'] === 'id')
      ? 'selected' : '' ?>>

      Ticket ID

      </option>

      <option value="fname"
      <?= (isset($_GET['type']) &&
      $_GET['type'] === 'fname')
      ? 'selected' : '' ?>>

      First Name

      </option>

      <option value="lname"
      <?= (isset($_GET['type']) &&
      $_GET['type'] === 'lname')
      ? 'selected' : '' ?>>

      Last Name

      </option>

    </select>

    <input type="text"
    name="query"
    placeholder="Enter search term..."
    value="<?= htmlspecialchars($_GET['query'] ?? '') ?>"
    required>

    <button type="submit">

      <i class="fa-solid fa-magnifying-glass"></i>
      Search

    </button>

  </form>

  <!-- RESULTS -->

  <?php if ($searched): ?>

    <?php if (!empty($results)): ?>

      <?php foreach ($results as $row): ?>

        <div class="result-card">

          <div class="result-header">

            <span class="ticket-num">

              #<?= str_pad($row['id'],
              4,
              '0',
              STR_PAD_LEFT) ?>

            </span>

            <span class="priority-badge
            p-<?= htmlspecialchars($row['priority']) ?>">

              <?= htmlspecialchars($row['priority']) ?>

            </span>

          </div>

          <div class="result-body">

            <div class="field">

              <div class="field-label">
                Issue
              </div>

              <div class="field-value">
                <?= htmlspecialchars($row['issue']) ?>
              </div>

            </div>

            <?php if (!empty($row['description'])): ?>

            <div class="field">

              <div class="field-label">
                Description
              </div>

              <div class="field-value">

                <?= nl2br(
                  htmlspecialchars(
                    $row['description']
                  )
                ) ?>

              </div>

            </div>

            <?php endif; ?>

            <div class="fields-row">

              <div class="field">

                <div class="field-label">
                  Full Name
                </div>

                <div class="field-value">

                  <?= htmlspecialchars($row['name']) ?>

                </div>

              </div>

              <div class="field">

                <div class="field-label">
                  Email
                </div>

                <div class="field-value">

                  <?= htmlspecialchars($row['email']) ?>

                </div>

              </div>

              <div class="field">

                <div class="field-label">
                  Department
                </div>

                <div class="field-value">

                  <?= htmlspecialchars(
                    $dept_names[$row['dept']]
                    ?? $row['dept']
                  ) ?>

                </div>

              </div>

            </div>

            <div style="text-align:right;">

              <a href="update_ticket.php?id=<?= $row['id'] ?>"
              class="update-btn">

                <i class="fa-solid fa-pen"></i>
                Update Ticket

              </a>

            </div>

          </div>

        </div>

      <?php endforeach; ?>

    <?php else: ?>

      <div class="not-found">

        <div class="icon">
          🔍
        </div>

        <p>
          No tickets found matching your search.
        </p>

      </div>

    <?php endif; ?>

  <?php endif; ?>

</div>

</body>

</html>