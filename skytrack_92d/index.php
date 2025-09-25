<?php /* index.php */ ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>9.2D — Insert Customer (skytrack)</title>
  <style>
    body{font-family:system-ui,Arial;max-width:760px;margin:24px auto}
    form{padding:16px;border:1px solid #ddd;border-radius:8px}
    label{display:block;margin:10px 0 4px}
    input,button{padding:8px;width:100%;box-sizing:border-box}
    table{border-collapse:collapse;width:100%;margin-top:16px}
    th,td{border:1px solid #ddd;padding:8px;text-align:left}
    .note{font-size:14px;color:#444}
  </style>
</head>
<body>
  <h1>SIT103 — Task 9.2D (skytrack)</h1>
  <p class="note">Add a new customer. Fields with * are required.</p>

  <form action="insert_customer.php" method="post" novalidate>
    <label for="name">Full name *</label>
    <input id="name" name="name" type="text" maxlength="100" required />

    <label for="phone">Phone (unique) *</label>
    <input id="phone" name="phone" type="text" maxlength="20"
           pattern="^\+?[0-9\s\-()]{6,20}$" required />

    <button type="submit" name="submit">Insert</button>
  </form>

  <h2>Current Customers (latest 10)</h2>
  <?php
    require_once "db.php";
    $res = $conn->query(
      "SELECT Customer_ID, Customer_Name, Customer_Phone
       FROM Customer ORDER BY Customer_ID DESC LIMIT 10");
    if ($res->num_rows) {
      echo "<table><tr><th>ID</th><th>Name</th><th>Phone</th></tr>";
      while ($r = $res->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".htmlspecialchars($r['Customer_ID'])."</td>";
        echo "<td>".htmlspecialchars($r['Customer_Name'])."</td>";
        echo "<td>".htmlspecialchars($r['Customer_Phone'])."</td>";
        echo "</tr>";
      }
      echo "</table>";
    } else {
      echo "<p>No rows yet.</p>";
    }
  ?>
</body>
</html>
