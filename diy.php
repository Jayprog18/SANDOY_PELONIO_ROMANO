<?php
$connection = new mysqli("localhost", "root", "", "finalproject");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: diy_corner.html");
    exit();
}

$problem = trim($_POST['a']);
$troubleshooting = trim($_POST['b']);

$stmt = $connection->prepare("INSERT INTO diy (problem, troubleshooting) VALUES (?, ?)");
$stmt->bind_param("ss", $problem, $troubleshooting);

if ($stmt->execute()) {
    $guide_id = $connection->insert_id;
    $stmt->close();
    $connection->close();
    header("Location: guide_success.php?success=1&id=$guide_id");
    exit();
} else {
    $error = urlencode($stmt->error);
    $stmt->close();
    $connection->close();
    header("Location: guide_success.php?error=$error");
    exit();
}
?>