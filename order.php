<?php
$orderDone = false;
$customerName = "";
if(isset($_GET['success']) && $_GET['success'] == 1){
  $orderDone = true;
  $customerName = isset($_GET['name']) ? $_GET['name'] : "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Now | Zaika</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
  <a href="index.php" class="logo-box">
    <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=100" alt="Zaika Logo" class="logo-img">
    <span>Zaika <b>- Taste of Lahore</b></span>
  </a>
  <ul class="nav-links" id="navLinks">
    <li><a href="index.php">Home</a></li>
    <li><a href="menu.php">Menu</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="order.php" class="active">Order Now</a></li>
    <li><a href="booking.php">Booking</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="reviews.php">Reviews</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="login.php" class="login-btn">Login</a></li>
    <li><a href="register.php" class="login-btn">Register</a></li>
    <li><a href="admin.php" class="login-btn">Admin</a></li>
  </ul>
</nav>

<div class="order-header">
  <h1>🛵 Order Now</h1>
  <p>30 min me garam khana, tumhare darwaze pe</p>
</div>

<div class="order-wrap">

<?php if($orderDone){ ?>
  <div class="order-success">
    <h2>✅ Order Placed!</h2>
    <p>Shukriya <?php echo $customerName; ?>! Tumhara order mil gaya hai.</p>
    <p>Hum 30 min me deliver kar denge. 📞 0300-1234567</p>
    <a href="menu.php">← Menu pe wapis jao</a>
  </div>
<?php } else { ?>

  <div class="order-box">
    <h2>Your Details</h2>
    <form method="POST" action="php/save_order.php">
      <p>Full Name:</p>
      <input type="text" name="name" id="name" placeholder="Apna naam likho" required>

      <p>Phone Number:</p>
      <input type="text" name="phone" id="phone" placeholder="0300-1234567" required>

      <p>Address:</p>
      <input type="text" name="address" id="address" placeholder="Ghar ka address" required>

      <p>Select Dish:</p>
      <select name="dish">
        <option>Chicken Biryani - Rs 450</option>
        <option>Chicken Karahi - Rs 950</option>
        <option>Seekh Kebab - Rs 650</option>
        <option>Beef Nihari - Rs 650</option>
        <option>BBQ Platter - Rs 1850</option>
        <option>Zinger Burger - Rs 650</option>
        <option>Halwa Puri - Rs 350</option>
        <option>Anda Paratha - Rs 280</option>
        <option>Chana Chaat - Rs 300</option>
        <option>French Toast - Rs 400</option>
        <option>Omelette Platter - Rs 380</option>
        <option>Chicken Handi - Rs 850</option>
        <option>Chicken Tikka - Rs 550</option>
        <option>Daal Makhani - Rs 500</option>
        <option>Beef Biryani - Rs 550</option>
        <option>Chicken Shawarma - Rs 420</option>
        <option>Malai Boti - Rs 750</option>
        <option>Beef Steak - Rs 1250</option>
        <option>Mutton Karahi - Rs 1450</option>
        <option>Chicken Alfredo Pasta - Rs 850</option>
        <option>Gulab Jamun - Rs 250</option>
        <option>Kheer - Rs 300</option>
        <option>Ice Cream Sundae - Rs 450</option>
        <option>Chocolate Cake - Rs 550</option>
        <option>Mango Lassi - Rs 280</option>
        <option>Mint Margarita - Rs 320</option>
        <option>Cold Coffee - Rs 350</option>
        <option>Karak Chai - Rs 150</option>
        <option>Pancakes - Rs 450</option>
        <option>Vegetable Salad Bowl - Rs 350</option>
        <option>Aloo Paratha - Rs 300</option>
        <option>Paye - Rs 700</option>
        <option>Club Sandwich - Rs 420</option>
        <option>Dahi Bhallay - Rs 280</option>
        <option>Chicken Pizza - Rs 950</option>
        <option>Beef Burger - Rs 700</option>
        <option>Chicken Chowmein - Rs 600</option>
        <option>Fried Rice - Rs 550</option>
        <option>Chicken Pulao - Rs 480</option>
        <option>Qeema Naan - Rs 520</option>
        <option>Grilled Chicken - Rs 900</option>
        <option>Chicken Jalfrezi - Rs 880</option>
        <option>Beef Steak Platter - Rs 1550</option>
        <option>Chicken Sajji - Rs 1450</option>
        <option>Mutton Biryani - Rs 750</option>
        <option>Chicken Roast - Rs 1250</option>
        <option>Fish Karahi - Rs 1100</option>
        <option>Butter Chicken - Rs 950</option>
        <option>Ras Malai - Rs 350</option>
        <option>Brownie - Rs 400</option>
        <option>Strawberry Cake - Rs 550</option>
        <option>Jalebi - Rs 280</option>
        <option>Kulfi Falooda - Rs 380</option>
        <option>Custard - Rs 320</option>
        <option>Fresh Orange Juice - Rs 300</option>
        <option>Banana Shake - Rs 350</option>
        <option>Coca Cola - Can - Rs 180</option>
        <option>Strawberry Shake - Rs 380</option>
        <option>Oreo Shake - Rs 450</option>
        <option>Green Tea - Rs 200</option>
        <option>Suji Halwa - Rs 300</option>
        <option>Keema Paratha - Rs 420</option>
        <option>Chicken Paratha Roll - Rs 450</option>
        <option>Masala Chai + Rusk - Rs 200</option>
        <option>Fruit Chaat - Rs 320</option>
        <option>Cheese Paratha - Rs 380</option>
      </select>

      <p>Quantity:</p>
      <input type="number" name="qty" value="1" min="1" max="20">

      <p>Payment Method:</p>
      <select name="payment">
        <option>Cash on Delivery</option>
        <option>JazzCash</option>
        <option>Easypaisa</option>
        <option>Bank Transfer</option>
      </select>

      <p>Any Note:</p>
      <input type="text" name="note" placeholder="Mirch kam, extra chutney...">

      <br><br>
      <button type="submit" name="place_order" class="btn">Place Order →</button>
    </form>
  </div>

  <div class="order-box">
    <h2>Delivery Info</h2>
    <p>🚚 Free Delivery - Main Gulberg, Lahore</p>
    <p>⏱ Delivery Time: 25-30 min</p>
    <p>📞 Order ke liye call karo: 0300-1234567</p>
    <p>💳 Cash on Delivery available hai</p>
    <a href="menu.php">← Menu dekho</a>
    <br><br>
    <a href="cart.php">🛒 Cart dekho</a>
  </div>

<?php } ?>

</div>

<!-- ===== FOOTER - Same as index.php ===== -->
<footer class="footer">
  <div class="footer-grid">
    <div>
      <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=100" class="footer-logo" alt="Zaika Logo">
      <p>Zaika - Lahore ka sab se pasandeeda restaurant. Fresh, Halal aur mazedar khana - rozana.</p>
      <p>📍 Main Gulberg, Lahore<br>📞 0300-1234567<br>✉️ info@zaika.com</p>
    </div>
    <div>
      <h4>Quick Links</h4>
      <a href="menu.php">Menu</a><br>
      <a href="order.php">Order Now</a><br>
      <a href="booking.php">Table Booking</a><br>
      <a href="reviews.php">Reviews</a>
    </div>
    <div>
      <h4>Opening Hours</h4>
      <p>Breakfast: 7 AM - 11 AM<br>Lunch: 12 PM - 4 PM<br>Dinner: 6 PM - 11 PM<br>Open 7 Days</p>
    </div>
    <div>
      <h4>Follow Us</h4>
      <p>Instagram | Facebook | TikTok</p>
      <p>Subscribe for offers:</p>
      <input placeholder="Your Email"><button>Subscribe</button>
    </div>
  </div>
  <div class="footer-bottom">© 2026 Zaika - Taste of Lahore | Made by Laraib Fatima | All Rights Reserved</div>
</footer>

</body>
</html>