<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Saplot de Manila</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;900&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <header class="navbar">
    <div class="logo">
      <img src="assets/Media (2) 1.png">
      <span class="brand-name">SAPLOT de MANILA</span>
    </div>
    <nav>
      <ul class="nav-links">
        <li><a href="#" class="active">HOME</a></li>
        <li><a href="product.php">SHOP</a></li>
        <li><a href="#about">ABOUT</a></li>
        <li><a href="customer service.html">CONTACT</a></li>
      </ul>
    </nav>
    <div class="nav-icons">
      <a href="#" class="icon-btn"><img src="assets/search (1) 1.png" alt="Search"></a>
      <a href="cart.php" class="icon-btn">
        <img src="assets/shopping-cart 1.png" alt="Cart" id="cartBtn">
      </a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php" class="login-btn">Log Out</a>
      <?php else: ?>
        <button id="loginModalBtn" class="login-btn">Log In / Sign Up</button>
      <?php endif; ?>
    </div>
  </header>

  <section class="hero">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
    
    <div class="hero-content">
      <h1 class="hero-heading">
        Saplot New<br>
        Collection!
      </h1>
      <p class="hero-subtext">
        Discover our latest arrivals. Fresh styles, premium quality, and the iconic comfort you love. Shop the new collection today and define your look.
      </p>
      <a href="product.php" class="buy-now-btn">
        BUY NOW
      </a>
    </div>
    
    <div class="hero-image-container">
        <img src="assets/logo.png" alt="New Shoe Collection" class="hero-product-img">
    </div>
  </section>

  <section class="features-section">
    <div class="features-container">
      <div class="feature-item">
        <i class="fa-solid fa-truck-fast"></i>
        <h4>Free Delivery</h4>
        <p>Free Shipping on all order</p>
      </div>
      <div class="feature-item">
        <i class="fa-solid fa-arrows-rotate"></i>
        <h4>Return Policy</h4>
        <p>Free Shipping on all order</p>
      </div>
      <div class="feature-item">
        <i class="fa-solid fa-headset"></i>
        <h4>24/7 Support</h4>
        <p>Free Shipping on all order</p>
      </div>
      <div class="feature-item">
        <i class="fa-solid fa-shield-halved"></i>
        <h4>Secure Payment</h4>
        <p>Free Shipping on all order</p>
      </div>
    </div>
  </section>


  <div class="new" id="arrivals">

    <section class="whats-new" >
        <a href="product.php?category=running" class="category-card">
            <img src="assets/running.png" />
            <span class="category-label">RUNNING</span>
        </a>
        <a href="product.php?category=basketball" class="category-card">
            <img src="assets/Basketball.png" />
            <span class="category-label">BASKETBALL</span>
        </a>
    </section>

    <section class="new-arrivals" >
      <h2>New Arrivals</h2>
      <div class="slider-wrapper">
          <button class="scroll-button" id="scroll-left">&lt;</button>
          <div class="products-container" id="products-slider">
            <div class="product-slide">
              <article class="product-card" onclick="goToproduct()">
                  <div class="product-image-container">
                      <img src="assets/Nike-removebg-preview-removebg-preview.png" loading="lazy"/>
                      <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                  </div>
                  <div class="product-info"><h4 class="product-name">Nike P6000</h4><p class="product-price">₱5,500</p></div>
              </article>
              <article class="product-card" onclick="goToproduct()">
                  <div class="product-image-container">
                      <img src="assets/new_balance_removebg-preview-removebg-preview.png" loading="lazy"/>
                      <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                  </div>
                  <div class="product-info"><h4 class="product-name">New Balance</h4><p class="product-price">₱4,800</p></div>
              </article>
              <article class="product-card" onclick="goToproduct()">
                  <div class="product-image-container">
                      <img src="assets/KD-removebg-preview.png" loading="lazy"/>
                      <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                  </div>
                  <div class="product-info"><h4 class="product-name">KD 17</h4><p class="product-price">₱7,200</p></div>
              </article>
              <article class="product-card" onclick="goToproduct()">
                  <div class="product-image-container">
                      <img src="assets/Immortality_4-removebg-preview.png" loading="lazy"/>
                      <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                  </div>
                  <div class="product-info"><h4 class="product-name">Immortality 4</h4><p class="product-price">₱4,500</p></div>
              </article>
              <article class="product-card" onclick="goToproduct()">
                  <div class="product-image-container">
                      <img src="assets/Kobe-removebg-preview.png" loading="lazy"/>
                      <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                  </div>
                  <div class="product-info"><h4 class="product-name">Kobe 6</h4><p class="product-price">₱8,000</p></div>
              </article>
              <article class="product-card" onclick="goToproduct()">
                  <div class="product-image-container">
                      <img src="assets/Nike_running-removebg-preview.png" loading="lazy"/>
                      <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                  </div>
                  <div class="product-info"><h4 class="product-name">Nikezoom X</h4><p class="product-price">₱6,300</p></div>
              </article>
            </div>
            <div class="product-slide">
                <article class="product-card" onclick="goToproduct()">
                    <div class="product-image-container">
                        <img src="assets/Nike-removebg-preview-removebg-preview.png" loading="lazy"/>
                        <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                    </div>
                    <div class="product-info"><h4 class="product-name">Nike P6000</h4><p class="product-price">₱5,500</p></div>
                </article>
                <article class="product-card" onclick="goToproduct()">
                    <div class="product-image-container">
                        <img src="assets/new_balance_removebg-preview-removebg-preview.png" loading="lazy"/>
                        <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                    </div>
                    <div class="product-info"><h4 class="product-name">New Balance</h4><p class="product-price">₱4,800</p></div>
                </article>
                <article class="product-card" onclick="goToproduct()">
                    <div class="product-image-container">
                        <img src="assets/KD-removebg-preview.png" loading="lazy"/>
                        <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                    </div>
                    <div class="product-info"><h4 class="product-name">KD 17</h4><p class="product-price">₱7,200</p></div>
                </article>
                <article class="product-card" onclick="goToproduct()">
                    <div class="product-image-container">
                        <img src="assets/Immortality_4-removebg-preview.png" loading="lazy"/>
                        <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                    </div>
                    <div class="product-info"><h4 class="product-name">Immortality 4</h4><p class="product-price">₱4,500</p></div>
                </article>
                <article class="product-card" onclick="goToproduct()">
                    <div class="product-image-container">
                        <img src="assets/Kobe-removebg-preview.png" loading="lazy"/>
                        <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                    </div>
                    <div class="product-info"><h4 class="product-name">Kobe 6</h4><p class="product-price">₱8,000</p></div>
                </article>
                <article class="product-card" onclick="goToproduct()">
                    <div class="product-image-container">
                        <img src="assets/Nike_running-removebg-preview.png" loading="lazy"/>
                        <div class="product-overlay"><button class="shop-button">Shop Now</button></div>
                    </div>
                    <div class="product-info"><h4 class="product-name">Nikezoom X</h4><p class="product-price">₱6,300</p></div>
                </article>
            </div>
          </div>
          <button class="scroll-button" id="scroll-right">&gt;</button>
      </div>
      <script>
        function goToproduct() {
          window.location.href = "product.php";
        }
      </script>
    </section>
  </div>


  <section class="about-section" id="about">
    <div class="about-container">
        <div class="about-image">
            <img src="assets/sapsap.jpg" alt="About Us Image">
        </div>
        <div class="about-content">
            <h2 class="section-title">About Saplot de Manila</h2>
            <p>Welcome to Saplot De Manila, your go-to destination for exquisite footwear. With a passion for quality craftsmanship and timeless style, we pride ourselves on curating a collection that blends modern trends with classic elegance.</p>
            <p>Our journey began with a simple idea: to provide shoe lovers with high-quality, comfortable, and stylish footwear that doesn't break the bank. Every pair in our collection is handpicked to ensure it meets our high standards of excellence. We believe that the right pair of shoes can transform your look and boost your confidence.</p>
            <a href="product.php" class="about-button">Discover Our Collection</a>
        </div>
    </div>
  </section>

<footer>
    <div class="footer-main">
        <div class="footer-left">
            <h3>Saplot<span>De Manila</span></h3>
            <p class="footer-links">
                <a href="#" class="link-1">Home</a>
                <a href="#">Blog</a>
                <a href="#">Pricing</a>
                <a href="#">About</a>
                <a href="#">Contact</a>
            </p>
        </div>
        <div class="footer-center">
            <div>
                <i class="fa fa-map-marker"></i>
                <p><span>Fortuna, Floridablanca</span> Pampanga</p>
            </div>
            <div>
                <i class="fa fa-phone"></i>
                <p>+639 131 019 6878</p>
            </div>
            <div>
                <i class="fa fa-envelope"></i>
                <p><a href="mailto:support@company.com">Saplot09209@gmail.com</a></p>
            </div>
        </div>
        <div class="footer-right">
            <p class="footer-company-about">
                <span>About the company</span>
                Welcome to Saplot De Manila, your go to destination for exquisite footwear. With a passion for quality and timeless style, we pride ourselves with this.
            </p>
            <div class="footer-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-github"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-copyright">
        <p>Copyright ©2025 All rights reserved</p>
    </div>
</footer>

  <div id="loginModal" class="modal">
    <div class="modal-content">
      <span class="close-btn">&times;</span>
      <h2>Login to Saplot</h2>
      <form id="loginFormModal" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <div class="options">
          <label><input type="checkbox" name="remember"> Remember me</label>
          <a href="#">Forgot Password?</a>
        </div>
        <button type="submit" name="login">Login</button>
        <p class="register">Don't you have an account? <a href="register.php">Register</a></p>
      </form>
      <div id="modal-error" style="display:none; color:red; margin-top:10px;"></div>
    </div>
  </div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // New Arrivals Slider
        const sliderWrapper = document.querySelector('.slider-wrapper');
        const scrollLeftBtn = document.getElementById('scroll-left');
        const scrollRightBtn = document.getElementById('scroll-right');
        const productsContainer = document.getElementById('products-slider');
        const firstSlide = productsContainer.querySelector('.product-slide');
        
        const slideWidth = firstSlide.offsetWidth;
        let autoScrollInterval;

        const startAutoScroll = () => {
            clearInterval(autoScrollInterval); // Clear existing interval
            autoScrollInterval = setInterval(() => {
                if (productsContainer.scrollLeft >= slideWidth) {
                    productsContainer.scrollLeft = 0;
                } else {
                    productsContainer.scrollBy({ left: 1, behavior: 'auto' });
                }
            }, 25);
        };

        const stopAutoScroll = () => {
            clearInterval(autoScrollInterval);
        };

        scrollLeftBtn.addEventListener('click', () => {
            productsContainer.scrollBy({ left: -275, behavior: 'smooth' });
        });

        scrollRightBtn.addEventListener('click', () => {
            productsContainer.scrollBy({ left: 275, behavior: 'smooth' });
        });

        sliderWrapper.addEventListener('mouseenter', stopAutoScroll);
        sliderWrapper.addEventListener('mouseleave', startAutoScroll);

        startAutoScroll();

        // Modal functionality
        const modal = document.getElementById("loginModal");
        const btn = document.getElementById("loginModalBtn");
        const span = document.getElementsByClassName("close-btn")[0];

        if (btn) {
            btn.onclick = function() {
                modal.style.display = "block";
            }
        }

        span.onclick = function() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
        
        // Handle Login Form Submission
        document.getElementById('loginFormModal').addEventListener('submit', function(event) {
            event.preventDefault(); 
            const formData = new FormData(this);
            const errorDiv = document.getElementById('modal-error');
            
            fetch('login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    errorDiv.textContent = data.message;
                    errorDiv.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                errorDiv.textContent = 'An unexpected error occurred. Please try again.';
                errorDiv.style.display = 'block';
            });
        });
    });
</script>

</body>
</html>
