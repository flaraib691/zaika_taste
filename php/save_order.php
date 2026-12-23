<?php
include "db.php";

if(isset($_POST['place_order'])){
  $name = $_POST['name'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];
  $dish_full = $_POST['dish']; // Example: Chicken Biryani - Rs 450
  $qty = $_POST['qty'];
  $payment = $_POST['payment'];
  $note = $_POST['note'];

  // Split Dish and Price - "Chicken Biryani - Rs 450"
  $parts = explode(" - Rs ", $dish_full);
  $food = $parts[0];
  $price = isset($parts[1]) ? (int)$parts[1] : 500;
  $total = $price * $qty;

  $sql = "INSERT INTO orders (customer_name, phone, address, food_item, quantity, payment_method, total_price, note) 
          VALUES ('$name', '$phone', '$address', '$food', '$qty', '$payment', '$total', '$note')";

  if(mysqli_query($conn, $sql)){
    header("Location: ../order.php?success=1&name=" . urlencode($name));
    exit();
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>