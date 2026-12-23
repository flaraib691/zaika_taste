<?php
$booked = false;
$customerName = "";
if(isset($_GET['success']) && $_GET['success'] == 1){
  $booked = true;
  $customerName = isset($_GET['name']) ? $_GET['name'] : "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Table Booking | Zaika</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ===== NAVBAR - Same as index.php ===== -->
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
    <li><a href="order.php">Order Now</a></li>
    <li><a href="booking.php" class="active">Booking</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="reviews.php">Reviews</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="login.php" class="login-btn">Login</a></li>
    <li><a href="register.php" class="login-btn">Register</a></li>
    <li><a href="admin.php" class="login-btn">Admin</a></li>
  </ul>
</nav>

<div class="booking-header">
  <h1>🍽️ Book a Table</h1>
  <p>Family ke sath aao, table pehle se book karo</p>
</div>

<div class="booking-wrap">

<?php if($booked){ ?>
  <div class="booking-success">
    <h2>✅ Table Booked!</h2>
    <p>Shukriya <?php echo $customerName; ?>! Tumhari table booking ho gayi hai.</p>
    <p>Hum tumhe call karke confirm kar denge. 📞 0300-1234567</p>
    <a href="menu.php">← Menu dekho</a>
  </div>
<?php } else { ?>

  <div class="booking-box">
    <h2>Book Your Table</h2>
    <form method="POST" action="php/save_booking.php">
      <p>Full Name:</p>
      <input type="text" name="name" placeholder="Apna naam likho" required>

      <p>Phone Number:</p>
      <input type="text" name="phone" placeholder="0300-1234567" required>

      <p>Date:</p>
      <input type="date" name="date" required>

      <p>Time:</p>
      <select name="time">
        <option>Breakfast - 8:00 AM</option>
        <option>Breakfast - 9:00 AM</option>
        <option>Breakfast - 10:00 AM</option>
        <option>Lunch - 12:00 PM</option>
        <option>Lunch - 1:00 PM</option>
        <option>Lunch - 2:00 PM</option>
        <option>Lunch - 3:00 PM</option>
        <option>Dinner - 6:00 PM</option>
        <option>Dinner - 7:00 PM</option>
        <option>Dinner - 8:00 PM</option>
        <option>Dinner - 9:00 PM</option>
        <option>Dinner - 10:00 PM</option>
      </select>

      <p>Kitne Log? (Guests):</p>
      <select name="guests">
        <option>2 People</option>
        <option>3 People</option>
        <option>4 People</option>
        <option>5 People</option>
        <option>6 People</option>
        <option>8 People</option>
        <option>10+ People - Family</option>
      </select>

      <p>Occasion:</p>
      <select name="occasion">
        <option>Normal Dinner</option>
        <option>Birthday</option>
        <option>Family Dinner</option>
        <option>Anniversary</option>
        <option>Friends Meetup</option>
        <option>Business Lunch</option>
      </select>

      <p>Seating:</p>
      <select name="seating">
        <option>Indoor - AC Hall</option>
        <option>Outdoor - Rooftop</option>
        <option>Private Family Room</option>
      </select>

      <p>Any Note:</p>
      <input type="text" name="note" placeholder="Window side, birthday cake...">

      <br><br>
      <button type="submit" name="book_table" class="btn">Book Table →</button>
    </form>
  </div>

  <div class="booking-box">
    <h2>Booking Info</h2>
    <p>📍 Main Gulberg, Lahore</p>
    <p>📞 Booking ke liye call: 0300-1234567</p>
    <p>🕐 Breakfast: 7 AM - 11 AM<br>Lunch: 12 PM - 4 PM<br>Dinner: 6 PM - 11 PM<br>Open 7 Days</p>
    <p>✅ Free Booking - Koi advance nahi</p>
    <p>👨‍👩‍👧‍👦 Family Hall aur Rooftop available hai</p>
    <a href="menu.php">← Menu dekho</a>
    <br><br>
    <a href="contact.php">Contact Us →</a>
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