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

    $stmt = $connection->prepare("
        UPDATE tickets
        SET name=?, email=?, issue=?, dept=?, priority=?, phone_no=?, description=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "sssssssi",
        $name,
        $email,
        $issue,
        $dept,
        $priority,
        $phone,
        $description,
        $id
    );

    if ($stmt->execute()) {

        $updated = true;

        $message =
        "Ticket #"
        . str_pad($id, 4, '0', STR_PAD_LEFT)
        . " updated successfully.";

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

}

elseif (isset($_GET["id"]) && $_GET["id"] !== '') {

    $searched = true;

    $id = intval($_GET["id"]);

    $stmt = $connection->prepare("
        SELECT * FROM tickets WHERE id = ?
    ");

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
  <meta name="viewport"
  content="width=device-width, initial-scale=1.0">

  <!-- Fonts -->

  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap"
  rel="stylesheet">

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

      --text:#1e293b;
      --muted:#64748b;

      --radius:22px;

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

      background:url('images/ctu.jpg')
      no-repeat center center;

      background-size:cover;

      opacity:0.08;

      z-index:-3;

    }

    /* GLOW */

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

      max-width:1000px;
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

      background:linear-gradient(
      90deg,
      #2469a8,
      #0ea5e9
      );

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

      margin-bottom:2.5rem;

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

      background:linear-gradient(
      90deg,
      #2469a8,
      #0ea5e9
      );

      -webkit-background-clip:text;

      -webkit-text-fill-color:transparent;

    }

    .page-title p{

      margin-top:1rem;

      font-family:'DM Mono',monospace;

      color:var(--muted);

      line-height:1.8;

      max-width:700px;

      font-size:0.82rem;

    }

    /* CARD */

    .glass-card{

      background:rgba(255,255,255,0.72);

      backdrop-filter:blur(16px);

      border:1px solid rgba(255,255,255,0.4);

      border-radius:25px;

      padding:2rem;

      box-shadow:0 12px 40px rgba(0,0,0,0.08);

      margin-bottom:2rem;

      animation:fadeUp 0.8s ease;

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

    /* SEARCH */

    .search-bar{

      display:flex;
      gap:1rem;

      flex-wrap:wrap;

    }

    .search-bar input{

      flex:1;

    }

    /* FORM */

    .form-section{

      margin-bottom:2rem;

    }

    .form-section-label{

      font-family:'DM Mono',monospace;

      font-size:0.68rem;

      letter-spacing:0.16em;

      text-transform:uppercase;

      color:var(--accent);

      margin-bottom:1.2rem;

      border-bottom:1px solid rgba(0,0,0,0.08);

      padding-bottom:0.7rem;

    }

    .form-row{

      display:grid;

      grid-template-columns:1fr 1fr;

      gap:1rem;

    }

    .form-group{

      margin-bottom:1rem;

    }

    label{

      display:block;

      margin-bottom:0.5rem;

      font-family:'DM Mono',monospace;

      font-size:0.75rem;

      color:var(--muted);

    }

    input,
    select,
    textarea{

      width:100%;

      padding:1rem;

      border-radius:14px;

      border:1px solid rgba(0,0,0,0.08);

      background:rgba(255,255,255,0.75);

      backdrop-filter:blur(8px);

      font-family:'DM Mono',monospace;

      font-size:0.85rem;

      outline:none;

      transition:0.25s ease;

      color:var(--text);

    }

    input:focus,
    select:focus,
    textarea:focus{

      border-color:var(--accent);

      box-shadow:
      0 0 0 4px rgba(36,105,168,0.12),
      0 8px 20px rgba(36,105,168,0.08);

      transform:translateY(-1px);

    }

    input::placeholder,
    textarea::placeholder{

      color:#94a3b8;

    }

    textarea{

      min-height:140px;

      resize:vertical;

      line-height:1.7;

    }

    /* BUTTONS */

    .button-row{

      display:flex;
      gap:1rem;
      flex-wrap:wrap;

      margin-top:1.2rem;

    }

    .button-primary{

      border:none;

      border-radius:16px;

      padding:1rem 1.5rem;

      font-size:0.95rem;

      font-weight:700;

      font-family:'Syne',sans-serif;

      cursor:pointer;

      color:white;

      background:linear-gradient(
      135deg,
      #2469a8,
      #0ea5e9
      );

      transition:0.25s ease;

      box-shadow:0 10px 25px rgba(36,105,168,0.25);

    }

    .button-primary:hover:not(:disabled){

      transform:translateY(-3px);

      box-shadow:0 16px 35px rgba(36,105,168,0.3);

    }

    .button-primary:disabled{

      opacity:0.5;
      cursor:not-allowed;

    }

    .button-secondary{

      text-decoration:none;

      display:flex;
      align-items:center;
      justify-content:center;

      border-radius:16px;

      padding:1rem 1.5rem;

      border:1px solid rgba(0,0,0,0.08);

      color:var(--text);

      background:white;

      font-weight:700;

      transition:0.25s ease;

    }

    .button-secondary:hover{

      transform:translateY(-2px);

    }

    /* STATUS */

    .status{

      margin-bottom:1.5rem;

      padding:1rem 1.2rem;

      border-radius:16px;

      font-family:'DM Mono',monospace;

      font-size:0.8rem;

    }

    .success{

      background:rgba(34,197,94,0.08);

      color:#166534;

      border:1px solid rgba(34,197,94,0.2);

    }

    .error{

      background:rgba(239,68,68,0.08);

      color:#991b1b;

      border:1px solid rgba(239,68,68,0.2);

    }

    /* MOBILE */

    @media(max-width:768px){

      .wrapper{
        padding:1.2rem;
      }

      .form-row{
        grid-template-columns:1fr;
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

      .search-bar input,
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

        <small>
          IT SUPPORT PORTAL
        </small>

      </div>

    </div>

    <div class="header-right">

      <div class="nav-glass-holder">

        <div class="nav-links">

          <a href="index.html" class="nav-link">
            Home
          </a>

          <a href="send_ticket.html" class="nav-link">
            Create
          </a>

          <a href="search.php" class="nav-link">
            Search
          </a>

          <a href="update.php"
          class="nav-link active">
            Update
          </a>

          <a href="delete.php" class="nav-link">
            Delete
          </a>

          <a href="viewguide.php" class="nav-link">
            Guides
          </a>

        </div>

      </div>

      <a href="index.html" class="back-btn">
        ← Back
      </a>

    </div>

  </header>

  <!-- TITLE -->

  <div class="page-title">

    <div class="page-tag">
      Modify Record
    </div>

    <h1>
      Update a <span>Support Ticket</span>
    </h1>

    <p>
      Load an existing ticket and edit the details
      without creating another support request.
    </p>

  </div>

  <!-- SEARCH CARD -->

  <div class="glass-card">

    <form method="GET"
    class="search-bar">

      <input type="number"
      name="id"
      placeholder="Enter Ticket ID"
      min="1"
      value="<?= htmlspecialchars($_GET['id'] ?? '') ?>"
      required>

      <button type="submit"
      class="button-primary">

        <i class="fa-solid fa-magnifying-glass"></i>
        Load Ticket

      </button>

    </form>

  </div>

  <?php if ($searched && !$ticket): ?>

    <div class="status error">

      Ticket not found.

    </div>

  <?php endif; ?>

  <?php if ($updated): ?>

    <div class="status success">

      <?= htmlspecialchars($message) ?>

    </div>

  <?php endif; ?>

  <?php if ($ticket): ?>

  <div class="glass-card">

    <form method="POST">

      <input type="hidden"
      name="id"
      value="<?= intval($ticket['id']) ?>">

      <!-- DETAILS -->

      <div class="form-section">

        <div class="form-section-label">
          Ticket Information
        </div>

        <div class="form-row">

          <div class="form-group">

            <label>
              Full Name
            </label>

            <input type="text"
            name="name"
            value="<?= htmlspecialchars($ticket['name']) ?>"
            required>

          </div>

          <div class="form-group">

            <label>
              Email Address
            </label>

            <input type="email"
            name="email"
            value="<?= htmlspecialchars($ticket['email']) ?>"
            required>

          </div>

        </div>

        <div class="form-group">

          <label>
            Issue
          </label>

          <input type="text"
          name="issue"
          value="<?= htmlspecialchars($ticket['issue']) ?>"
          required>

        </div>

        <div class="form-row">

          <div class="form-group">

            <label>
              Department
            </label>

            <select name="dept" required>

              <?php foreach ($dept_names as $key => $label): ?>

                <option value="<?= $key ?>"
                <?= $ticket['dept'] == $key ? 'selected' : '' ?>>

                  <?= htmlspecialchars($label) ?>

                </option>

              <?php endforeach; ?>

            </select>

          </div>

          <div class="form-group">

            <label>
              Contact Number
            </label>

            <input type="text"
            name="phone_no"
            value="<?= htmlspecialchars($ticket['phone_no']) ?>"
            required>

          </div>

        </div>

        <div class="form-group">

          <label>
            Priority Level
          </label>

          <select name="priority" required>

            <option value="Normal"
            <?= $ticket['priority'] === 'Normal' ? 'selected' : '' ?>>
              Normal
            </option>

            <option value="High"
            <?= $ticket['priority'] === 'High' ? 'selected' : '' ?>>
              High
            </option>

            <option value="Urgent"
            <?= $ticket['priority'] === 'Urgent' ? 'selected' : '' ?>>
              Urgent
            </option>

          </select>

        </div>

        <div class="form-group">

          <label>
            Description
          </label>

          <textarea name="description"
          required><?= htmlspecialchars($ticket['description']) ?></textarea>

        </div>

      </div>

      <div class="button-row">

        <button type="submit"
        id="saveBtn"
        class="button-primary"
        disabled>

          <i class="fa-solid fa-floppy-disk"></i>
          Save Changes

        </button>

        <a href="search.php"
        class="button-secondary">

          View Tickets

        </a>

      </div>

      <?php if ($error): ?>

        <div class="status error"
        style="margin-top:1rem;">

          <?= htmlspecialchars($error) ?>

        </div>

      <?php endif; ?>

    </form>

  </div>

  <?php endif; ?>

</div>

<script>

<?php if ($ticket): ?>

const form =
document.querySelector('form[method="POST"]');

const saveBtn =
document.getElementById('saveBtn');

const inputs =
form.querySelectorAll(
'input, select, textarea'
);

const initialValues = {};

inputs.forEach(input => {

  initialValues[input.name] =
  input.value;

  input.addEventListener(
  'input',
  checkChanges
  );

  input.addEventListener(
  'change',
  checkChanges
  );

});

function checkChanges(){

  let changed = false;

  inputs.forEach(input => {

    if(
      input.value !==
      initialValues[input.name]
    ){

      changed = true;

    }

  });

  saveBtn.disabled = !changed;

}

<?php endif; ?>

</script>

</body>
</html>