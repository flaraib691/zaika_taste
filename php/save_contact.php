<?php
include "db.php";
if(isset($_POST['send_msg'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $subject = $_POST['subject'];
  $message = $_POST['message'];

  $sql = "INSERT INTO contacts (name, email, phone, subject, message) 
          VALUES ('$name', '$email', '$phone', '$subject', '$message')";

  if(mysqli_query($conn, $sql)){
    header("Location: ../contact.php?success=1&name=" . urlencode($name));
    exit();
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>