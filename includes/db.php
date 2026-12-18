<?php
// ------------------------------------------------------------
// Database connection (object-oriented mysqli, as in Experiment 8)
// ------------------------------------------------------------
// Default values work with XAMPP on your own laptop.
// On the hosting site, copy config.sample.php to config.php
// and put the host's database details there.
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "proposaldb";

if (file_exists(__DIR__ . "/../config.php")) {
    include __DIR__ . "/../config.php";   // overrides the four values above
}

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_errno) {
    die("<div style='padding:20px;font-family:sans-serif;color:#b00020'>
         <b>Database connection failed:</b> " . $conn->connect_error . "</div>");
}

$conn->set_charset("utf8mb4");
