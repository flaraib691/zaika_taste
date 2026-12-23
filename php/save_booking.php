<?php
include "db.php";
if(isset($_POST['book_table'])){
  $name = $_POST['name'];
  $phone = $_POST['phone'];
  $date = $_POST['date'];
  $time = $_POST['time'];
  $guests = $_POST['guests'];
  $occasion = $_POST['occasion'];
  $seating = $_POST['seating'];

  $sql = "INSERT INTO bookings (customer_name, phone, persons, booking_date, booking_time, seating, occasion) 
          VALUES ('$name', '$phone', '$guests', '$date', '$time', '$seating', '$occasion')";

  if(mysqli_query($conn, $sql)){
    header("Location: ../booking.php?success=1&name=" . urlencode($name));
    exit();
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>