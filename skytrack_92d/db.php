<?php
// db.php — point this at the SAME server you use in Workbench
// If your Workbench connection uses a password, put it in $DB_PASS.
// If your Workbench MySQL runs on 3306, set $DB_PORT = 3306.
// If you switched XAMPP MySQL to 3307 and skytrack lives there, set $DB_PORT = 3307.

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$DB_HOST = "127.0.0.1";
$DB_USER = "root";        // use the SAME user as Workbench
$DB_PASS = "qermx1234";
$DB_NAME = "skytrack";    // the one inside bruv
$DB_PORT = 3306;          // Workbench bruv shows 3306



$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
$conn->set_charset("utf8mb4");
?>
