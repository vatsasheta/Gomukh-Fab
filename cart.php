<!DOCTYPE html>
<head>
  <title>Cart | Gomukh Fab</title>
  <link rel="stylesheet" href="style1.css">
  <style>
    .cart-container {
      max-width: 800px;
      margin: 50px auto;
      padding: 30px;
      background: var(--card-bg);
      border-radius: 12px;
      box-shadow: 0 4px 12px var(--shadow);
    }
    .cart-empty {
      text-align: center;
      padding: 50px;
      color: var(--text-color);
    }
    .continue-shopping {
      background: #007bff;
      color: white;
      padding: 12px 24px;
      text-decoration: none;
      border-radius: 6px;
      display: inline-block;
      margin-top: 20px;
    }
    .continue-shopping:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div id="header">
    <div id="header1">
      <div id="header11">Gomukh</div>
      <div id="header12"> Fab</div>
    </div>
    <div id="header2"></div>
    <div id="header3">
      <div class="headerc" id="auth-section">
        <nav>
          <a href="login.php" class="headerc1"><label>Login</label></a>
        </nav>
      </div>
      <div class="headerc" id="register-section">
        <nav>
          <a href="Register.html" class="headerc1"><label>Register</label></a>
        </nav>
      </div>
    </div>
  </div>
  <div id="navbar">
    <nav>
      <div class="navbar1"><a href="index.php">Home</a></div>
      <div class="navbar1"><a href="About.php">About Us</a></div>
      <div class="navbar1"><a href="fabric-type.php">Fabric Type</a></div>
      <div class="navbar1"><a href="product.php">Products</a></div>
      <div class="navbar1"><a href="coustom-orders.php">Custom Orders</a></div>
      <div class="navbar1"><a href="blog.php">Blog</a></div>
      <div class="navbar1"><a href="faq.php">FAQ</a></div>
      <div class="navbar1"><a href="contact.php">Contact Us</a></div>
      <div class="navbar1"><a href="cart.php">Cart</a></div>
      <div class="navbar1" id="admin-link" style="display:none;"><a href="admin_dashboard.php">Admin</a></div>
      <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
    </nav>
  </div>
  <main>
    <div class="cart-container">
      <h2>Shopping Cart</h2>
      <div class="cart-empty">
        <h3>Your cart is currently empty</h3>
        <p>Browse our premium fabric collection and add items to your cart.</p>
        <a href="product.html" class="continue-shopping">Continue Shopping</a>
      </div>
      
      <!-- Cart items would be dynamically populated here -->
      <div id="cart-items" style="display: none;">
        <!-- Future cart functionality -->
      </div>
    </div>
  </main>
  <footer>
    <div class="footer-container">
      <p>&copy; 2025 Gomukh Fab. All rights reserved.</p>
    </div>
  </footer>
  
  <script>
    function checkSessionStatus() {
      fetch('check_session.php')
        .then(response => response.json())
        .then(data => {
          if (data.loggedin) {
            document.getElementById('auth-section').innerHTML = '<nav><a href="logout.php" class="headerc1"><label>Logout</label></a></nav>';
            document.getElementById('register-section').style.display = 'none';
            
            if (data.is_admin) {
              document.getElementById('admin-link').style.display = 'block';
            }
          }
        })
        .catch(() => {
          // Default state
        });
    }

    function toggleTheme() {
      const currentTheme = document.documentElement.getAttribute('data-theme');
      const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
      
      document.documentElement.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme', newTheme);
    }

    document.addEventListener('DOMContentLoaded', function() {
      const savedTheme = localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-theme', savedTheme);
      
      checkSessionStatus();
    });
  </script>
</body>
</html>