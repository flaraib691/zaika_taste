<?php
// php/db.php - Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "zaika_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if(!$conn){
  die("Database Connection Failed: " . mysqli_connect_error());
}
// echo "Database Connected Successfully! ✅"; // Testing ke baad comment kar diya
?>