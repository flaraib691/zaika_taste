<?php
// php/db.php - Database Connection
$host = "sql302.byetcluster.com";
$user = "if0_43765979";
$pass = "o7DDOmRFiwl8Jzr";
$dbname = "if0_43765979_zaika_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if(!$conn){
  die("Database Connection Failed: " . mysqli_connect_error());
}
// echo "Database Connected Successfully! ✅"; // Testing ke baad comment kar diya
?>