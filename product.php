<?php
session_start();
$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Product | Gomukh Fab</title>
  <link rel="stylesheet" href="style1.css">
  <link rel="stylesheet" href="product.css">
  <style>
    .products-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      padding: 20px;
      margin: 0 auto;
      max-width: 1200px;
    }
    .product-card {
      width: 300px;
      padding: 15px;
      background-color: white;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      text-align: center;
    }
    .product-card img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 4px;
      margin-bottom: 10px;
    }
    .product-card b {
      display: block;
      margin: 5px 0;
    }
    .product-card button {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 10px 20px;
      margin-top: 10px;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    .product-card button:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body class="items">
  <div id="header">
    <div id="header1">
      <div id="header11">Gomukh</div>
      <div id="header12"> Fab</div>
    </div>
    <div id="header2"></div>
    <div id="header3">
      <?php if ($is_logged_in): ?>
        <div class="headerc">
          <nav>
            <a href="logout.php" class="headerc1"><label>Logout</label></a>
          </nav>
        </div>
      <?php else: ?>
        <div class="headerc">
          <nav>
            <a href="login.php" class="headerc1"><label>Login</label></a>
          </nav>
        </div>
        <div class="headerc">
          <nav>
            <a href="Register.php" class="headerc1"><label>Register</label></a>
          </nav>
        </div>
      <?php endif; ?>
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
      <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
    </nav>
  </div>
  <main>
    <h1>All Products</h1>
    
    <div id="products-grid" class="products-grid">
      </div>
    
  </main>
  <footer>
    <div class="footer-container">
      <p>&copy; 2025 Gomukh Fab. All rights reserved.</p>
    </div>
  </footer>
  <script>
    function toggleTheme() {
      const currentTheme = document.documentElement.getAttribute('data-theme');
      const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme', newTheme);
    }
    document.addEventListener('DOMContentLoaded', function() {
      const savedTheme = localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-theme', savedTheme);
      
      loadProductsFromJson();
    });

    function loadProductsFromJson() {
      const productsGrid = document.getElementById('products-grid');

      fetch('product_data.json')
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json(); 
        })
        .then(products => {
          if (!products || products.length === 0) {
            productsGrid.innerHTML = '<p>No products available at this time.</p>';
            return;
          }

          products.forEach(product => {
            const card = document.createElement('div');
            card.className = 'product-card';

            const shopLink = `shop${product.id}.php`;

            card.innerHTML = `
              <div class="products11">
                <img src="${product.image}" alt="${product.name}" height="300">
              </div>
              <div class="products12"> 
                <p><b>${product.name} | ${product.code}</b></p>
                <p><b>Price: ₹${product.price}</b></p>
              </div>
              <div class="products13">
                <a href="${shopLink}"><button>Shop Now</button></a>
              </div>
            `;
            
            productsGrid.appendChild(card);
          });
        })
        .catch(error => {
          console.error('Error loading product data:', error);
          productsGrid.innerHTML = '<p style="color: red;">Error: Could not load dynamic product data.</p>';
        });
    }
  </script>
</body>
</html>