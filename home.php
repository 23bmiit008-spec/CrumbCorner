<?php include 'auth_check.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style1.css">
  <script src="https://kit.fontawesome.com/2ee44ef1de.js" crossorigin="anonymous"></script>

  <title>Crumb corner</title>

</head>

<body>

  <header class="header">
    <a href="home.php" class="logo">
      <img src="images/logo2.png" />
    </a>

    <nav class="navbar">
      <a href="#home">Home</a>
      <a href="#categories">Categories</a>
      <a href="#new-arrivals">New Arrivals</a>
      <a href="#review">Review</a>
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
    </nav>

    <div class="user-icon">
      <i class="fa-solid fa-user"></i>
      <div class="user-dropdown">
        <!-- <a href="register.php"><i class="fa-solid fa-user"></i> User register</a> -->
       <a href="update.php"><i class="fa-solid fa-pen-to-square"></i> Update Profile</a>
        <a href="resetpass.php"><i class="fa-solid fa-key"></i> Reset Password</a>
        <a href="forget.php"><i class="fa-solid fa-question-circle"></i> Forgot Password</a>
        <a href="delete.php"><i class="fa-solid fa-user-slash"></i> Delete Profile</a> <!-- ✅ Added -->
      </div>
    </div>

    <div class="logout-icon">
      <a href="logout.php" style="
          background-color: white;
          color: var(--main-color);
          padding: 8px 15px;
          border-radius: 20px;
          font-size: 1rem;
          margin-left: 1rem;
          text-decoration: none;
          display: inline-flex;
          align-items: center;
          gap: 8px;">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>
    </div>
    </div>


    <div class="cart-items-container">
      <div class="cart-item">
        <span class="fas fa-times"></span>
        <img src="images\cart-1.jpg" alt="" />
        <div class="content">
          <h3>Chocolate Cake</h3>
          <div class="price"> ₹500.00/- </div>
        </div>
      </div>

      <div class="cart-item">
        <span class="fas fa-times"></span>
        <img src="images\cart-2.jpg" alt="" />
        <div class="content">
          <h3>Chocolate chip coockies</h3>
          <div class="price"> ₹200.00/- </div>
        </div>
      </div>

      <div class="cart-item">
        <span class="fas fa-times"></span>
        <img src="images\cart-3.webp" alt="" />
        <div class="content">
          <h3>walnut brownie</h3>
          <div class="price"> ₹120.00/- </div>
        </div>
      </div>

      <div class="cart-item">
        <span class="fas fa-times"></span>
        <img src="images\cart-4.jpg" alt="" />
        <div class="content">
          <h3>hot coffee</h3>
          <div class="price"> ₹80.00/- </div>
        </div>
      </div>

      <a href="" class="btn">order now</a>

    </div>

  </header>

  <section class="home" id="home" style="padding-top: 80px; margin-top: -80px;">
    <div class="slider">
      <div class="slide-track">

        <div class="slide">
          <img src="images/cake1.jpg">
        </div>

        <div class="slide">
          <img src="images\cake2.jpg">
        </div>

        <div class="slide">
          <img src="images\cake3.jpg">
        </div>

        <div class="slide">
          <img src="images\cake4.jpg">
        </div>

        <div class="slide">
          <img src="images\cake5.jpg">
        </div>
      </div>

  </section>

  <!-- Categories section -->
  <section class="categories" id="categories" style="padding-top: 120px; margin-top: -120px;">
    <h2 class="title"><span>Categories</span></h2>
    <div class="category-container">

      <div class="category">
        <a href="cake.php"><img src="images/cat1.jpg" alt="Cakes"></a>
        <a href="cake.php">
          <h3>CAKES</h3>
        </a>
      </div>

      <div class="category">
        <a href="brownie.php"> <img src="images/cat2.jpg" alt="Brownies"></a>
        <a href="brownie.php">
          <h3>BROWNIES</h3>
        </a>
      </div>

      <div class="category">
        <a href="cookies.php"><img src="images/cat3.jpg" alt="Cookies"></a>
        <a href="cookies.php">
          <h3>COOKIES</h3>
        </a>
      </div>

      <div class="category">
        <a href="hot-beverages.php"><img src="images/cat4.jpg" alt="Hot Beverages"></a>
        <a href="hot-beverages.php">
          <h3>HOT BEVERAGES</h3>
        </a>
      </div>

    </div>
  </section>


  <!-- New Arrivals Section -->
  <section class="categories" id="new-arrivals" style="padding-top: 120px; margin-top: -120px;">
    <h2 class="title"><span>New Arrivals</span></h2>
    <div class="category-container">

      <div class="category">
        <img src="images/newA1.jpg" alt="Red Velvet Cupcakes">
        <h3>Red Velvet Cupcakes</h3>
      </div>

      <div class="category">
        <img src="images/newA2.jpg" alt="Strawberry Cheesecake">
        <h3>Strawberry Cheesecake</h3>
      </div>

      <div class="category">
        <img src="images/newA3.jpg" alt="Tiramisu">
        <h3>Tiramisu</h3>
      </div>

    </div>
  </section>

  <!-- Feedback Section -->
  <section class="feedback" id="review" style="padding-top: 120px; margin-top: -120px;">
    <h2 class="title"><span>Customer Feedback</span></h2>
    <div class="feedback-container">

      <!-- Review 1 -->
      <div class="feedback-box">
        <h3>Rohit Patel</h3>
        <p class="address">Bardoli</p>
        <div class="stars">
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-regular fa-star"></i> <!-- 4/5 -->
        </div>
        <p class="review">The cakes here are always fresh and moist. The flavors are rich and delightful, making every
          celebration extra special.</p>
      </div>

      <!-- Review 2 -->
      <div class="feedback-box">
        <h3>Neha Shah</h3>
        <p class="address">Surat</p>
        <div class="stars">
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i> <!-- 5/5 -->
        </div>
        <p class="review">The brownies literally melt in the mouth! I love the texture and the chocolatey taste,
          definitely the best in town.</p>
      </div>

      <!-- Review 3 -->
      <div class="feedback-box">
        <h3>Dhruv Mehta</h3>
        <p class="address">Navsari</p>
        <div class="stars">
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-regular fa-star"></i>
          <i class="fa-regular fa-star"></i> <!-- 3/5 -->
        </div>
        <p class="review">Cookies are crunchy yet soft inside. Perfectly baked and balanced sweetness. Great packaging
          and quick service too.</p>
      </div>

      <!-- Review 4 -->
      <div class="feedback-box">
        <h3>Priya Desai</h3>
        <p class="address">Surat</p>
        <div class="stars">
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-regular fa-star"></i> <!-- 4/5 -->
        </div>
        <p class="review">The cupcakes are soft, spongy, and full of flavor. My kids absolutely love them! The variety
          is amazing and creative.</p>
      </div>

      <!-- Review 5 -->
      <div class="feedback-box">
        <h3>Amit Joshi</h3>
        <p class="address">Bardoli</p>
        <div class="stars">
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i> <!-- 5/5 -->
        </div>
        <p class="review">Hot beverages are a must-try! The coffee has a rich aroma and smooth taste. Perfect to pair
          with their brownies.</p>
      </div>

      <!-- Review 6 -->
      <div class="feedback-box">
        <h3>Komal Rana</h3>
        <p class="address">Navsari</p>
        <div class="stars">
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-regular fa-star"></i>
          <i class="fa-regular fa-star"></i> <!-- 3/5 -->
        </div>
        <p class="review">This bakery never disappoints. Every item I’ve ordered has been delicious, hygienic, and
          served with love.</p>
      </div>

      <!-- Review 7 -->
      <div class="feedback-box">
        <h3>Karan Thakkar</h3>
        <p class="address">Surat</p>
        <div class="stars">
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-regular fa-star"></i> <!-- 4/5 -->
        </div>
        <p class="review">Love their cheesecakes! The texture is creamy and light, just melts in the mouth. My family
          always orders from here.</p>
      </div>

      <!-- Review 8 -->
      <div class="feedback-box">
        <h3>Sneha Patel</h3>
        <p class="address">Bardoli</p>
        <div class="stars">
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i> <!-- 5/5 -->
        </div>
        <p class="review">Excellent service and even better taste! Every product looks beautiful and tastes heavenly.
          Highly recommended.</p>
      </div>

    </div>
  </section>

  <!-- ABOUT US Section -->
  <section class="aboutus" id="about" style="padding-top: 120px; margin-top: -120px;">
    <h2 class="title"><span>About Us</span></h2>

    <!-- Journey (centered white container) -->
    <div class="journey-wrapper">
      <div class="journey-box about-box">
        <!-- <h3>OUR JOURNEY</h3> -->
        <p><b>
            Crumb Corner means more than just a bakery — it represents comfort, celebration, and the joy of sharing.
            Our exclusive and indulgent offerings include brownies, cakes, desserts, breads, chocolates, and savouries —
            all baked fresh with love and authenticity.
            <br><br>
            From our humble beginnings in Bardoli, Gujarat, we started with a small oven and a big dream.
            What began as a single family-run bakery quickly grew into a much-loved corner for sweet indulgence in Surat
            and neighbouring cities.
            <br><br>
            Today, Crumb Corner is on a mission to spread happiness by serving smiles on a plate,
            bringing the warmth of freshly baked goodness across Gujarat and beyond.
            Our journey continues as we expand, one bakery at a time, while holding on to the
            same promise of quality, love, and tradition that started it all.
          </b></p>
      </div>
    </div>

    <!-- Our Promise -->
    <h2 class="title" style="margin-top:2.5rem;"><span>Our Promise</span></h2>
    <div class="promise-grid">

      <div class="promise-box about-box">
        <div class="promise-icon"><i class="fa-solid fa-bread-slice"></i></div>
        <h3>AUTHENTIC RECIPES</h3>
        <p>Our products are based on traditional home-style recipes, using fresh ingredients.</p>
      </div>

      <div class="promise-box about-box">
        <div class="promise-icon"><i class="fa-solid fa-heart"></i></div>
        <h3>BAKED WITH LOVE</h3>
        <p>Our passion for baking is poured into every recipe, serving smiles on a plate everyday.</p>
      </div>

      <div class="promise-box about-box">
        <div class="promise-icon"><i class="fa-solid fa-tag"></i></div>
        <h3>HONESTLY PRICED</h3>
        <p>We constantly strive to offer the best products at the right prices.</p>
      </div>

      <div class="promise-box about-box">
        <div class="promise-icon"><i class="fa-solid fa-award"></i></div>
        <h3>COMMITTED TO QUALITY</h3>
        <p>From our ingredients to our kitchen operations & guest services, we always prioritize quality.</p>
      </div>

    </div>

    <!-- Our Bakers -->
    <h2 class="title" style="margin-top:2.5rem;"><span>Our Bakers</span></h2>
    <div class="bakers-grid">

      <div class="team-box about-box">
        <img src="images/bak1.jpg" alt="Baker 1">
        <h3>Kunal Kumar</h3>
        <p>With over 5 years of culinary and F&B experience, Kunal heads Production and New Product Development at Crumb
          Corner.</p>
      </div>

      <div class="team-box about-box">
        <img src="images/bak2.jpg" alt="Baker 2">
        <h3>Riya Sharma</h3>
        <p>Riya specializes in creative cake designs and ensures every dessert not only tastes heavenly but looks like a
          piece of art.</p>
      </div>

    </div>
  </section>

  <!-- Contact Section Start -->
  <section class="contact-section" id="contact">
    <div class="contact-container">
      <!-- Left: Map -->
      <div class="contact-map">
        <iframe
          src="https://www.google.com/maps?q=Mehta+Market,+Mehta+Market,+A-1+%26+2,+52,+Patidar+Jin+Complex,+Sardar+Baug,+Station+Rd,+Shantisadan,+Sarvoday+Sagar+Society,+Bardoli,+Gujarat+394601&output=embed"
          width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      </div>
      <!-- Right: Details & Socials -->
      <div class="contact-details">
        <div class="contact-logo">
          <img src="images/logo2.png" alt="Crumb Corner logo" />
        </div>
        <div class="contact-info">
          <p>
            <i class="fa-solid fa-phone" style="color: var(--main-color);"></i>
            <span>+91 7778868510</span>
          </p>
          <p>
            <i class="fa-solid fa-envelope" style="color: var(--main-color);"></i>
            <a href="mailto:contact@crumbcorner.in">contact@crumbcorner.in</a>
          </p>
        </div>
        <div class="contact-socials">
          <a href="#" class="yt-icon" title="YouTube">
            <i class="fa-brands fa-youtube"></i>
          </a>
          <a href="#" class="ig-icon" title="Instagram">
            <i class="fa-brands fa-instagram"></i>
          </a>
          <a href="#" class="fb-icon" title="Facebook">
            <i class="fa-brands fa-facebook"></i>
          </a>
        </div>
      </div>
    </div>
  </section>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const userIcon = document.querySelector('.user-icon');

      userIcon.addEventListener('click', function (e) {
        e.stopPropagation();
        this.classList.toggle('active');
      });

      // Close dropdown if clicked outside
      window.addEventListener('click', function (e) {
        if (!userIcon.contains(e.target)) {
          userIcon.classList.remove('active');
        }
      });
    });
  </script>
  <script src="script.js"> </script>
</body>

</html>