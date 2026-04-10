<?php
$host = "127.0.0.1:3307"; // Защото port 3306 е зает
$user = "root";
$pass = "";
$dbname = "job_portal";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Грешка при връзка с БД: " . mysqli_connect_error());
}
// Кирилица
mysqli_set_charset($conn, "utf8mb4");
?>