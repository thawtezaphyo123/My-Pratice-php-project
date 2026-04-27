
<?php session_start(); ?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cars Website</title>
    <link rel="stylesheet" href="style.css?v=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <!-- link swipper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">
</head>
<body>
   
  <!--  Header/Navbar-->
<header>
    <nav class="navbar section-content">
        <a href="#" class="nav-logo">
            <h2 class="logo-text"><img src="logo/car2.png" alt="logo"> Cars Brand</h2>
 </a>
 <ul class="nav-menu">
    <button id="menu-close-button" class="fas fa-times"></button>
    <li class="nav-item">
        <a href="#" class="nav-link">Home</a>
    </li>

     <li class="nav-item">
        <a href="#about" class="nav-link">About</a>
    </li>

     <li class="nav-item">
        <a href="#testimonials" class="nav-link">Testimonials</a>
    </li>

     <li class="nav-item">
        <a href="#gallery" class="nav-link">Gallary</a>
    </li>

     <li class="nav-item">
        <a href="#contact" class="nav-link">Contact</a>
    </li>

    <?php if(isset($_SESSION['username'])): ?>
                <li class="nav-item" style="display: flex; align-items: center; gap: 10px; margin-left: 20px;">
                    <span style="color: #00d2ff; font-weight: bold;">
                        <i class="fas fa-user-circle"></i> <?php echo $_SESSION['username']; ?>
                    </span>
                    <a href="logout.php" style="color: #ff4d4d; font-size: 0.8rem; text-decoration: none; border: 1px solid #ff4d4d; padding: 2px 8px; border-radius: 5px;">Logout</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a href="#" id="signupBtn" class="nav-link">Sign Up</a>
                </li>
            <?php endif; ?>
            </ul>



 </ul>

 <button id="menu-open-button" class="fas fa-bars"></button>


</nav>
</header>
 <!-- login popup -->
<div id="authModal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        
        <div class="auth-header">
            <h3>Welcome to Cars Brand</h3>
            <p>ဆက်လက်လုပ်ဆောင်ရန် ရွေးချယ်ပေးပါ</p>
        </div>

        <div class="auth-options">
            <button class="auth-btn signup-main-btn" onclick="handleSignup()">
                <i class="fas fa-user-plus"></i> Sign Up (အကောင့်သစ်ဖွင့်ရန်)
            </button>

            <div class="divider"><span>OR</span></div>

            <button class="auth-btn login-secondary-btn" onclick="handleLogin()">
                <i class="fas fa-sign-in-alt"></i> Login (အကောင့်ဝင်ရန်)
            </button>
        </div>
    </div>
</div>



<main>
    <!-- Hero section -->
   <section class="hero-section" >
    <div class="section-content">
        <div class="hero-details">
            <h2 class="title">Premium Cars</h2>
            <h3 class="subtitle">Make Your day with our premium car!</h3>
            <p class="description">
                Welcome to our premium car world. What brands do you want? 
                Choose your favorite from our premium collection.
            </p>

            <div class="buttons">
                <a href="#" class="button order-now">Order Now</a>
                <a href="#" class="button contact-us">Contact Us</a>
            </div>
        </div>

        <div class="hero-image-wrapper">
            <img src="image/car223.png" alt="hero" class="hero-image">
        </div>
    </div>
</section>

<!-- About section -->
 <section class="about-section" id="about">
    <div class="section-content">
        <div class="about-image-wrapper">
            <img src="image/about1.avif" alt="About" class="about-image">
  </div>

  <div class="about-details">
    <h2 class="section-title">About Us</h2>
    <p class="text"> Welcome to My Brand Name, your premier destination for high-performance luxury vehicles. We believe that buying a car isn’t just a transaction; it’s an experience. With over a decade of expertise, we curate only the finest premium cars to ensure every journey you take is defined by comfort, safety, and style.</p>

    <div class="social-link-list">
        <a href="#" class="social-link">
  <i class="fa-brands fa-square-facebook"></i></a>

       <a href="#" class="social-link">
  <i class="fa-brands fa-square-instagram"></i></a>

       <a href="#" class="social-link">
        <i class="fa-brands fa-square-twitter"></i>
  </a>

    </div>
  </div>

    </div>

 </section>

 <!-- Menu section -->

 <section class="menu-section" id="menu">
    <h2 class="section-title">Our Menu</h2>
    <div class="section-content">
        <ul class="menu-list">
            <li class="menu-item">
                <img src="image/toyota1.png" alt="toyota" class="menu-image">
                <h3 class="name">Toyota</h3>
                <p class="text"> wide range premium cars to choise for you.</p>
            </li>

              <li class="menu-item">
                <img src="image/bmw-removebg-preview.png" alt="bmw" class="menu-image">
                <h3 class="name">BMW</h3>
                <p class="text"> wide range premium cars to choise for you.</p>
            </li>

              <li class="menu-item">
                <img src="image/marcede1.png" alt="marcede" class="menu-image">
                <h3 class="name">Marcede</h3>
                <p class="text"> wide range premium cars to choise for you.</p>
            </li>

              <li class="menu-item">
                <img src="image/gtr1.png" alt="nissangtr" class="menu-image">
                <h3 class="name">NissanGtr</h3>
                <p class="text"> wide range premium cars to choise for you.</p>
            </li>

              <li class="menu-item">
                <img src="image/audi1.png" alt="audi" class="menu-image">
                <h3 class="name">Audi</h3>
                <p class="text"> wide range premium cars to choise for you.</p>
            </li>

              <li class="menu-item">
                <img src="image/jetour.png" alt="jetour" class="menu-image">
                <h3 class="name">Jetour</h3>
                <p class="text"> wide range premium cars to choise for you.</p>
            </li>
        </ul>

    </div>
 </section>
<!-- testimonials -->
<section class="testimonials-section" id="testimonials">
    <h2 class="section-title">Testimonials</h2>
    <div class=" section-content">
        <div class="slider-container swiper">
            <div class="slider-wrapper">

                <ul class="testimonials-list swiper-wrapper">
                    
                    <li class="testimonial swiper-slide">
                        <img src="image/kaicenat.jpg" alt="User" class="user-image">
                        <h3 class="name">Kaicenat</h3>
                        <i class="feedback">"love the this Brands.
                            Perfectly balanced and rich. I will back again"</i>
                    </li>

                    <li class="testimonial swiper-slide">
                        <img src="image/agent.jpg" alt="User" class="user-image">
                        <h3 class="name">Agent</h3>
                        <i class="feedback">"love the this Brands.
                            Perfectly balanced and rich. I will back again"</i>
                    </li>

                    <li class="testimonial swiper-slide">
                        <img src="image/fanum.jpg" alt="User" class="user-image">
                        <h3 class="name">Fanum</h3>
                        <i class="feedback">"love the this Brands.
                            Perfectly balanced and rich. I will back again"</i>
                    </li>

                    <li class="testimonial swiper-slide">
                        <img src="image/images.jfif" alt="User" class="user-image">
                        <h3 class="name"> Duke Dennis</h3>
                        <i class="feedback">"love the this Brands.
                            Perfectly balanced and rich. I will back again"</i>
                    </li>

                    <li class="testimonial swiper-slide">
                        <img src="image/davis.jpg" alt="User" class="user-image">
                        <h3 class="name">Davisss</h3>
                        <i class="feedback">"love the this Brands.
                            Perfectly balanced and rich. I will back again"</i>
                    </li>
                </ul>
                <div class=" swiper-slide-button 
                 swiper-pagination"></div>
                 <div class="swiper-slide-button 
                 swiper-button-prev"></div>
                 <div class=" swiper-slide-button 
                 swiper-button-next"></div>
            </div>
        </div>
    </div>
</section>

<!-- Galley section -->
<section class="gallery-section" id="gallery">
    <h2 class="section-title">Gallery</h2>
    <div class="section-content">
        <ul class="gallery-list">
            <li class="gallery-item">
                <img src="image/chev.jpg" alt="Gallery"
                class="gallery-image">
            </li>

              <li class="gallery-item">
                <img src="image/bmw2.jpg" alt="Gallery"
                class="gallery-image">
            </li>

              <li class="gallery-item">
                <img src="image/honda2.jpg" alt="Gallery"
                class="gallery-image">
            </li>

              <li class="gallery-item">
                <img src="image/marce2.jpg" alt="Gallery"
                class="gallery-image">
            </li>

              <li class="gallery-item">
                <img src="image/lambo.jpg" alt="Gallery"
                class="gallery-image">
            </li>

              <li class="gallery-item">
                <img src="image/bentelay.jpg" alt="Gallery"
                class="gallery-image">
            </li>
        </ul>
    </div>
</section>

<!-- contact section -->

<section class="contact-section" id="contact">
    <h2 class="section-title">Contact Us</h2>
    <div class="section-content">
        <ul class="contact-info-list">
         <li class="contact-info">
            <i class="fa-solid fa-location-crosshairs"></i>
            <p>123 Camsite Avenue, Wilderness, CA 98765</p>
         </li>

          <li class="contact-info">
            <i class="fa-solid fa-envelope"></i>
            <p>info@premiumcarswebsite.com</p>
         </li>

          <li class="contact-info">
            <i class="fa-solid fa-phone"></i>
            <p>(123) 456-78960 </p>
         </li>

          <li class="contact-info">
            <i class="fa-regular fa-clock"></i>
            <p>Monday - Friday: 9:00 AM - 5:00 PM</p>
         </li>

          <li class="contact-info">
            <i class="fa-regular fa-clock"></i>
            <p>Sunday: Closed</p>
         </li>
          <li class="contact-info">
            <i class="fa-solid fa-globe"></i>
            <p>www.codingthawteza.com</p>
         </li>
        </ul>

        <form action="#" class="contact-form">
            <input type="text" placeholder="Bogyee" class="form-input" required>
            <input type="email" placeholder="Bogyee@gmail.com" class="form-input" required>
            <textarea placeholder="Your Message" class="form-input" required></textarea>

            <button class="submit-button">Submit</button>
        </form>
    </div>
</section>

<!-- footer section -->
 <footer class="footer-section">
    <div class="section-content">
        <p class="copyright-text">@ 2026 Cars ShowRoom</p>

   <div class="social-link-list">
        <a href="#" class="social-link">
   <i class="fa-brands fa-square-facebook"></i></a>

       <a href="#" class="social-link">
    <i class="fa-brands fa-square-instagram"></i></a>

        <a href="#" class="social-link">
        <i class="fa-brands fa-square-twitter"></i>
  </a>
  </div>

  <p class="policy-text">
    <a href="#" class="policy-link">Privacy policy</a>
    <span class="separator">.</span>
    <a href="#" class="policy-link">Refund policy</a>

  </p>
    
 </footer>



</main>



<!-- linking swipper script -->

<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
<!-- linking custom script -->
<script src="script.js?v=2"></script>



    
</body>
</html>