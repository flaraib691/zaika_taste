// =========================================
// Zaika - Taste of Lahore
// =========================================

// 1. HAMBURGER MENU - Mobile ke liye
function toggleMenu() {
  var nav = document.getElementById("navLinks");
  nav.classList.toggle("show");
}

// 2. MENU FILTER - Breakfast / Lunch / Dinner / All
// menu.php me buttons pe onclick="filterMenu('breakfast')" lagega
function filterMenu(category) {
  var items = document.querySelectorAll(".menu-item");
  var buttons = document.querySelectorAll(".filter-btn");

  // Sab buttons se active hatao, jis pe click hua usko active karo
  buttons.forEach(function(btn) {
    btn.classList.remove("active");
  });
  event.target.classList.add("active");

  items.forEach(function(item) {
    if (category === "all" || item.getAttribute("data-category") === category) {
      item.style.display = "block";
    } else {
      item.style.display = "none";
    }
  });
}

// 3. MENU SEARCH - Naam se dish dhoondna
function searchMenu() {
  var input = document.getElementById("searchInput").value.toLowerCase();
  var items = document.querySelectorAll(".menu-item");

  items.forEach(function(item) {
    var name = item.querySelector("h3").innerText.toLowerCase();
    if (name.includes(input)) {
      item.style.display = "block";
    } else {
      item.style.display = "none";
    }
  });
}

// 4. CART SYSTEM - localStorage wala, sab pages pe chalega
let cart = JSON.parse(localStorage.getItem('zaika_cart') || '[]');
let total = 0;

function getQty(){
  let q = document.getElementById('qtyNum');
  return q ? parseInt(q.innerText) : 1;
}

function addToCart(id, name, price, img){
  let qty = getQty();
  cart.push({ id: id, name: name, price: price, img: img, qty: qty });
  localStorage.setItem('zaika_cart', JSON.stringify(cart));
  window.location.href = 'cart.php';
}

function updateCart(){
  // cart.php pe list dikhane ke liye
  let list = document.getElementById('cartList');
  let totalDiv = document.getElementById('cartTotal');
  if(!list) return;
  if(cart.length === 0){
    list.innerHTML = '<div class="empty">Cart khali hai 😔<br><br><a href="menu.php">← Menu pe jao</a></div>';
    return;
  }
  let totalPrice = 0;
  list.innerHTML = "";
  cart.forEach(function(item, index){
    let itemTotal = item.price * item.qty;
    totalPrice += itemTotal;
    list.innerHTML += `
      <div class="cart-item">
        <img src="${item.img}">
        <div class="cart-info">
          <h3>${item.name}</h3>
          <p>Rs ${item.price} x ${item.qty} = Rs ${itemTotal}</p>
          <button onclick="changeCartQty(${index}, -1)">-</button>
          <span> ${item.qty} </span>
          <button onclick="changeCartQty(${index}, 1)">+</button>
        </div>
        <button class="remove-btn" onclick="removeItem(${index})">Remove</button>
      </div>
    `;
  });
  if(totalDiv){
    totalDiv.innerHTML = `
      <div class="total-box">Total: Rs ${totalPrice}</div>
      <button class="order-btn" onclick="goToOrder()">Proceed to Order →</button>
      <br><a href="menu.php" class="continue-link">← Continue Shopping</a>
    `;
  }
  let hiddenInput = document.getElementById("cartItemsInput");
  if(hiddenInput){
    hiddenInput.value = cart.map(function(i){ return i.name; }).join(", ");
  }
  let totalInput = document.getElementById("cartTotalInput");
  if(totalInput){
    totalInput.value = totalPrice;
  }
}

function changeCartQty(index, n){
  cart[index].qty += n;
  if(cart[index].qty < 1) cart[index].qty = 1;
  localStorage.setItem('zaika_cart', JSON.stringify(cart));
  location.reload();
}
function removeItem(index){
  cart.splice(index, 1);
  localStorage.setItem('zaika_cart', JSON.stringify(cart));
  location.reload();
}
function goToOrder(){
  window.location.href = 'order.php';
}

// Cart page khulte hi list dikhao
document.addEventListener("DOMContentLoaded", function(){
  updateCart();
});

// 5. FORM VALIDATION - Order / Booking / Contact
function validateOrderForm() {
  var name = document.getElementById("name").value.trim();
  var phone = document.getElementById("phone").value.trim();
  var address = document.getElementById("address").value.trim();

  if (name === "" || phone === "" || address === "") {
    alert("Please fill all fields!");
    return false;
  }
  if (phone.length < 10 || phone.length > 11) {
    alert("Please enter correct phone number! Example: 03001234567");
    return false;
  }
  if (cart.length === 0) {
    alert("Please add at least 1 dish to cart!");
    return false;
  }
  return true;
}

function validateBookingForm() {
  var name = document.getElementById("bName").value.trim();
  var phone = document.getElementById("bPhone").value.trim();
  var date = document.getElementById("bDate").value;
  var guests = document.getElementById("bGuests").value;

  if (name === "" || phone === "" || date === "" || guests === "") {
    alert("Please fill all booking fields!");
    return false;
  }
  return true;
}

function validateContactForm() {
  var name = document.getElementById("cName").value.trim();
  var email = document.getElementById("cEmail").value.trim();
  var msg = document.getElementById("cMsg").value.trim();

  if (name === "" || email === "" || msg === "") {
    alert("Please fill all fields!");
    return false;
  }
  if (!email.includes("@") || !email.includes(".")) {
    alert("Please enter correct email!");
    return false;
  }
  return true;
}

// 6. SCROLL ANIMATION - Cards upar se aayen
document.addEventListener("DOMContentLoaded", function() {
  var cards = document.querySelectorAll(".card, .testi");
  cards.forEach(function(card, index) {
    card.style.opacity = "0";
    card.style.transform = "translateY(20px)";
    card.style.transition = "0.5s";
    setTimeout(function() {
      card.style.opacity = "1";
      card.style.transform = "translateY(0)";
    }, index * 100);
  });
});

// 7. NEWSLETTER SUBSCRIBE - Footer wala
function subscribeNewsletter() {
  var email = document.getElementById("newsEmail");
  if (email && email.value.includes("@")) {
    alert("Thank you for subscribing to Zaika offers!");
    email.value = "";
  } else {
    alert("Please enter correct email!");
  }
}