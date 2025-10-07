<?php
session_start();

$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;

if ($is_logged_in) {
    $username = htmlspecialchars($_SESSION['username']);
    $is_admin = ($username === 'Vatsa');
?>
<!DOCTYPE html>
<head>
    <title>Dashboard | Gomukh Fab</title>
    <link rel="stylesheet" href="style1.css">
    <style>
        .dashboard-main {
            padding: 40px;
            min-height: 500px;
            color: var(--text-color);
            background-color: var(--bg-color);
        }
        .welcome-section {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 4px 8px var(--shadow);
        }
        .admin-tools {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .tool-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: transform 0.2s;
            box-shadow: 0 2px 4px var(--shadow);
        }
        .tool-card:hover {
            transform: translateY(-2px);
        }
        .tool-link {
            display: block;
            color: var(--text-color);
            text-decoration: none;
            font-weight: bold;
        }
        .btn {
            background-color: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }
        .btn:hover { opacity: 0.9; }
        .btn-primary { background-color: #007bff; }
        .btn-success { background-color: #28a745; }
        .btn-info { background-color: #17a2b8; }
    </style>
</head>
<body class="idx">
    <div id="header">
        <div id="header1">
            <div id="header11">Gomukh</div>
            <div id="header12"> Fab</div>
        </div>
        <div id="header2"></div>
        <div id="header3">
            <div class="headerc">
                <nav>
                    <a href="logout.php" class="headerc1"><label>Logout</label></a>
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
            <div class="navbar1"><a href="cart.html">Cart</a></div>
            <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
        </nav>
    </div>
    <main class="dashboard-main">
        <div class="welcome-section">
            <h2>Welcome Back, <?php echo $username; ?>!</h2>
            <p>You are successfully logged in to Gomukh Fab</p>
            <p><small>Login time: <?php echo date('Y-m-d H:i:s', $_SESSION['login_time']); ?></small></p>
        </div>

        <?php if ($is_admin): ?>
            <h3>Admin Management Tools (Practicals 7-15):</h3>
            <div class="admin-tools">
                <div class="tool-card">
                    <a href="admin_dashboard.php" class="tool-link">
                        <h4>User Management</h4>
                        <p>Practical 14: Manage system users</p>
                    </a>
                </div>
                <div class="tool-card">
                    <a href="event_manager.php" class="tool-link">
                        <h4>Event CRUD</h4>
                        <p>Practical 12: Manage events</p>
                    </a>
                </div>
                <div class="tool-card">
                    <a href="student_manager.php" class="tool-link">
                        <h4>Student Records</h4>
                        <p>Practical 11: Student management</p>
                    </a>
                </div>
                <div class="tool-card">
                    <a href="view_messages.php" class="tool-link">
                        <h4>Contact Messages</h4>
                        <p>Practical 9: Form submissions</p>
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <div style="text-align: center; margin: 30px 0;">
            <h3>Quick Navigation:</h3>
            <a href="product.php" class="btn btn-primary">Browse Products</a>
            <a href="contact.php" class="btn btn-info">Contact Us</a>
            <a href="blog.php" class="btn btn-success">Read Blog</a>
            <a href="logout.php" class="btn">Logout</a>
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
        });
    </script>
</body>
</html>

<?php
} else {
    // User is NOT logged in - show original homepage
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Gomukh Fab</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body class="idx">
    <div id="header">
        <div id="header1">
            <div id="header11">Gomukh</div>
            <div id="header12"> Fab</div>
        </div>
        <div id="header2"></div>
        <div id="header3">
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
            <div class="navbar1"><a href="cart.html">Cart</a></div>
            <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
        </nav>
    </div>
    <main>
        <div id="maindiv1">
            <div class="slider">
                <img src="saree1.jpg" width="350px" class="slide active">
                <img src="saree2.jpg" width="350px" height="247.13" class="slide">
            </div>
            <div id="maindiv12">
                <p>Elevate your Style with Our Fabrics</p>
            </div>
        </div>
        <div id="maindiv2">
            <div id="maindiv21">
                <p>Explore Our Categories</p>
            </div>
            <div id="maindiv22">
                <a href="fabric-type.php"><img src="saree2.jpg" width="350px"></a>
            </div>
        </div>
        <div id="maindiv3">
            <div id="maindiv31"><img src="saree7.jpg" width="419px" class="intro"></div>
            <div id="maindiv32">
                <p>
                    The rapier jacquard machine combines the jacquard mechanism for complex
                    patterned weaving with a rapier loom, which uses a carrier to insert weft yarn.
                    This technology allows for the production of intricate designs in a variety of fabrics.
                    The jacquard mechanism, originally invented in 1804 by Joseph Marie Jacquard,
                    revolutionized textile weaving by enabling the creation of complex patterns using punched cards.
                </p>
            </div>
        </div>
    </main>
    <footer>
        <div class="footer-container">
            <p>&copy; 2025 Gomukh Fab. All rights reserved.</p>
        </div>
    </footer>
    <script>
        let slideIndex = 0;
        const slides = document.querySelectorAll(".slide");

        function showSlides() {
            slides.forEach((slide, i) => {
                slide.style.display = "none";
            });
            slideIndex++;
            if (slideIndex > slides.length) {
                slideIndex = 1;
            }
            slides[slideIndex - 1].style.display = "block";
            setTimeout(showSlides, 2500);
        }

        showSlides();
        
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        });
    </script>
</body>
</html>

<?php
}
?>