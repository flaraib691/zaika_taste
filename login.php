<?php
session_start();
include "php/db.php";
$loginError = "";
$loginDone = false;
$userName = "";

if(isset($_POST['login_btn'])){
  $email = $_POST['email'];
  $password = $_POST['password'];
  $role = $_POST['role'];

  $sql = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='$role'";
  $result = mysqli_query($conn, $sql);

  if(mysqli_num_rows($result) == 1){
    $row = mysqli_fetch_assoc($result);
    $_SESSION['user'] = $row['name'];
    $_SESSION['role'] = $row['role'];
    $userName = $row['name'];

    if($row['role'] == 'admin'){
      header("Location: admin.php");
      exit();
    } else {
      $loginDone = true;
    }
  } else {
    $loginError = "Email ya Password ghalat hai!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Zaika</title>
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
    <li><a href="booking.php">Booking</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="reviews.php">Reviews</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="login.php" class="login-btn active">Login</a></li>
    <li><a href="register.php" class="login-btn">Register</a></li>
    <li><a href="admin.php" class="login-btn">Admin</a></li>
  </ul>
</nav>

<div class="login-header">
  <h1>🔐 Login</h1>
  <p>Zaika account me login karo</p>
</div>

<div class="login-wrap">

<?php if($loginDone){ ?>
  <div class="login-success">
    <h2>✅ Welcome <?php echo $userName; ?>!</h2>
    <p>Tum login ho gayi ho.</p>
    <a href="menu.php">Menu dekho →</a>
    <br><br>
    <a href="order.php">Order karo →</a>
  </div>
<?php } else { ?>

  <div class="login-box">
    <h2>Login to Zaika</h2>

    <?php if($loginError != ""){ ?>
      <p class="login-error"><?php echo $loginError; ?></p>
    <?php } ?>

    <form method="POST" action="login.php">
      <p>Email:</p>
      <input type="email" name="email" placeholder="apna@email.com" required>

      <p>Password:</p>
      <input type="password" name="password" placeholder="Password likho" required>

      <p>Login As:</p>
      <select name="role">
        <option value="customer">Customer</option>
        <option value="admin">Admin</option>
      </select>

      <br><br>
      <button type="submit" name="login_btn" class="btn">Login →</button>
    </form>

    <p>Account nahi hai? <a href="contact.php">Contact karo</a></p>
    <p>Password bhool gayi? <a href="contact.php">Reset ke liye contact karo</a></p>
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