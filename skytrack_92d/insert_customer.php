<?php
require_once "db.php";
function clean($s){ return trim($s ?? ""); }
$errors = []; $ok = false;

if (isset($_POST['submit'])) {
  $name  = clean($_POST['name']);
  $phone = clean($_POST['phone']);

  // Required
  if ($name === "")  $errors[] = "Name is required.";
  if ($phone === "") $errors[] = "Phone is required.";

  // Length + format
  if (mb_strlen($name)  > 100) $errors[] = "Name too long.";
  if (mb_strlen($phone) > 20)  $errors[] = "Phone too long.";
  if ($phone !== "" && !preg_match('/^\+?[0-9\s\-()]{6,20}$/', $phone))
    $errors[] = "Phone format invalid.";

  if (!$errors) {
    try {
      $stmt = $conn->prepare(
        "INSERT INTO Customer (Customer_Name, Customer_Phone) VALUES (?, ?)"
      );
      $stmt->bind_param("ss", $name, $phone);
      $stmt->execute();
      $ok = true;
    } catch (mysqli_sql_exception $e) {
      if ($e->getCode() === 1062) {
        $errors[] = "That phone already exists (must be unique).";
      } else {
        $errors[] = "Database error: " . $e->getMessage();
      }
    }
  }
} else {
  $errors[] = "Invalid form submission.";
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Insert result</title>
  <style>
    body{font-family:system-ui,Arial;max-width:760px;margin:24px auto}
    .msg{margin:12px 0;padding:10px;border-radius:6px}
    .ok{background:#e8fff0;border:1px solid #9be2b0}
    .err{background:#ffe8e8;border:1px solid #ffb3b3}
    a.btn{display:inline-block;margin-top:8px;padding:8px 12px;border:1px solid #333;border-radius:6px;text-decoration:none}
  </style>
</head>
<body>
  <h1>Insert result</h1>

  <?php if ($ok): ?>
    <div class="msg ok"><strong>Success:</strong> 1 customer added.</div>
  <?php else: ?>
    <div class="msg err">
      <strong>Failed — nothing was inserted.</strong>
      <ul>
      <?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?>
      </ul>
    </div>
  <?php endif; ?>

  <a class="btn" href="index.php">Back to form</a>
</body>
</html>
