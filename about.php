<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
<link rel="icon" type="image/png" href="assets/images/logo.png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
      <link href="assets/css/footer.css" rel="stylesheet">
      <link href="assets/css/about.css" rel="stylesheet">
<style>
  /* ===== Header with Background Image ===== */
 header {
  position: relative;
  height: 500px;
  overflow: hidden;
  color: white;
  width: 100%;
  background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), 
              url('assets/images/about2.jpg') center/cover;
}
/* ===== Header Heading & Paragraph Styling ===== */
/* ===== Header Heading & Paragraph Styling ===== */
header h2 {
  position: relative;
  z-index: 2;
  text-align: center;
  font-size: 42px;
  font-weight: 700;
  letter-spacing: 1px;
  margin: 0;
  color: #f3e58d;
  text-shadow: 0 3px 6px rgba(0,0,0,0.6);
}

header p {
  position: relative;
  z-index: 2;
  text-align: center;
  max-width: 700px;
  margin: 20px auto 0;
  font-size: 18px;
  line-height: 1.6;
  color: #fff;
  text-shadow: 0 2px 4px rgba(0,0,0,0.5);
}



@media (max-width: 1440px) {
  header h2 {
    font-size: 30px;
  }
  header p {
    font-size: 16px;
    padding: 0 20px;
  }
  header {
    padding-top: 180px;
  }
}
header h2, header p {
  opacity: 0;
  transform: translateY(40px);
  animation: fadeUp 1s ease forwards;
}
header p {
  animation-delay: 0.4s;
}

@keyframes fadeUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
</head>
<body>
      <!-- first header start -->
 <?php
include 'config.php';

// Fetch header data
$sql = "SELECT * FROM site_header LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $email = $row['email'];
  $location_name = $row['location_name'];
  $location_link = $row['location_link'];
  $facebook = $row['facebook_link'];
  $youtube = $row['youtube_link'];
  $linkedin = $row['linkedin_link'];
  $instagram = $row['instagram_link'];
} else {
  // Default values if DB empty
  $email = "info@example.com";
  $location_name = "Unknown Location";
  $location_link = "#";
  $facebook = "#";
  $youtube = "#";
  $linkedin = "#";
  $instagram = "#";
}
?>

<!-- first header start -->
<div class="container-fluid top-header">
  <div class="row">

    <div class="col-lg-3 col-md-6 col-sm-12 top-text">
      <p class="mt-4 text-end">
        <i class="fa-solid fa-envelope"></i>
        <a href="mailto:<?php echo $email; ?>" class="text-white text-decoration-none">
          <?php echo $email; ?>
        </a>
      </p>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-12 top-text">
      <p class="border-start mt-4 ps-2">
        <i class="fa-solid fa-location-dot"></i>
        <a href="<?php echo $location_link; ?>" target="_blank" class="text-white text-decoration-none">
          <?php echo $location_name; ?>
        </a>
      </p>
    </div>

    <div class="header1 col-lg-6 col-md-6 col-sm-12 text-center">
      <div class="social-icons">
        <a href="<?php echo $facebook; ?>"><i class="fa-brands fa-facebook text-white"></i></a>
        <a href="<?php echo $youtube; ?>"><i class="fab fa-youtube text-white"></i></a>
        <a href="<?php echo $linkedin; ?>"><i class="fa-brands fa-linkedin text-white"></i></a>
        <a href="<?php echo $instagram; ?>"><i class="fa-brands fa-instagram text-white"></i></a>
      </div>
    </div>

  </div>
</div>
<!-- first header end -->
<!-- first header end -->

  <!-- Header with Video -->
  <header>

    <!-- Navbar -->
    <div class="navwrap">
      <nav class="site-nav">
        <div class="brand">
         <a href="index.php"> <img src="assets/images/logo.png" alt="logo"  width="70" ></a>
        </div>
        <ul class="navlinks">
          <li ><a href="index.php">Home</a></li>
          <li class="active"><a href="about.php">About</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="portfolio.php">Portfolio</a></li>
          <li><a href="blog.php#photo-gallery">Gallery</a></li>
          <li><a href="blog.php">Blog</a></li>
          <li><a href="career.php">Careers</a></li>
        </ul>
        <a href="contact.php" class="cta button_effect">Contact <i class="fas fa-arrow-right"></i></a>
        <button class="hamburger" id="hamburger"><span class="bar"></span></button>
      </nav>
    </div>
 <h2>We believe in quality, trust, and innovation.</h2>
  <p>We’re passionate about creating solutions that make life easier and better every day.</p>
  </header>



<!-- ===== ABOUT US SECTION ===== -->
<section class="about-section py-5">
  <div class="container">
    <div class="row align-items-center">
      <!-- LEFT SIDE: TEXT -->
      <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
        <h2 class="about-heading">Who We Are</h2>
        <p class="about-subtext">
         At <strong>Emirates Foods And Cash and Carry</strong>, we take pride in being a multi-dimensional company driven by quality, trust, and innovation. Operating from Pakistan with a global network, we specialize in providing world-class solutions across multiple sectors — from heavy machinery and agriculture to food manufacturing and global logistics.
        </p>
        <p class="about-subtext">
         Our company’s foundation is built on integrity, expertise, and customer satisfaction. Over the years, we’ve partnered with clients across continents to deliver industrial, agricultural, and food solutions that meet international standards and create long-term impact.
        </p>
        <a href="contact.php" class="btn about-btn button_effect">Contact Us</a>
      </div>

      <!-- RIGHT SIDE: IMAGE -->
      <div class="col-lg-6 col-md-12 text-center">
        <div class="about-image-wrapper">
          <img 
            src="assets/images/about-heading.jpg" 
            alt="About Us" 
            class="img-fluid about-image"
          >
        </div>
      </div>
    </div>
  </div>
</section>


<section class="story-section">
  <h2>Our Story</h2>
  <div class="heading-line"></div>
  <div class="timeline">

    <div class="timeline-container left">
      <div class="content">
        <h3>Our Beginning</h3>
        <p>Emirates Foods And Cash and Carry was founded with a bold vision — to connect industries, empower communities, and deliver excellence in food, machinery, and logistics.</p>
      </div>
    </div>

    <div class="timeline-container right">
      <div class="content">
        <h3>Expanding Horizons</h3>
        <p>With a strong foundation in Pakistan, we began expanding globally — building partnerships across the Middle East, Africa, and Europe to serve diverse industries.</p>
      </div>
    </div>

    <div class="timeline-container left">
      <div class="content">
        <h3>Innovation & Growth</h3>
        <p>We introduced advanced agricultural units, modern water purification systems, and food processing plants — strengthening our reputation as a trusted name worldwide.</p>
      </div>
    </div>

    <div class="timeline-container right">
      <div class="content">
        <h3>Today & Beyond</h3>
        <p>Under the leadership of CEO Rana Tahawar Ali Khan, we continue to grow with integrity, quality, and innovation — shaping a sustainable future for industries and nations.</p>
      </div>
    </div>

  </div>
</section>




<!-- mission and vision  -->
 
<section id="mission-vision" class="mission-vision">
  <h2>Our Mission & Vision</h2>
  <div class="heading1-line mb-5"></div>
  <div class="mission-vision-container mt-5">
    
    <div class="card card1">
      <div class="icon-box"><i class="fas fa-bullseye"></i></div>
      <h3>Our Mission</h3>
      <div class="heading1-line"></div>
      <p>
        At Emirates Foods And Cash and Carry, our mission is to deliver <strong>high-quality, reliable, and innovative</strong> solutions 
        in <strong>machinery, food, agriculture, and water systems</strong>.  
        We aim to empower communities and industries globally, ensuring sustainable progress through trust, technology, and excellence.
      </p>
    </div>

    <div class="card card2">
      <div class="icon-box"><i class="fas fa-eye"></i></div>
      <h3>Our Vision</h3>
      <div class="heading1-line"></div>
      <p>
        To be a <strong>global leader</strong> in industrial and agricultural services — recognized for our <strong>commitment to quality, 
        ethics, and customer satisfaction</strong>.  
        Our vision is to shape a future where innovation and sustainability go hand in hand, 
        building stronger industries and nourishing nations worldwide.
      </p>
    </div>

  </div>
</section>


<!-- Our Specializations -->
<section class="container text-center py-5">
  <h2 class="section-title mb-2 aboout-heading mt-5">Our Specializations</h2>
  <div class="heading-line"></div>
  <p class=" mb-5">Each initiative reflects our passion to heal, feed, and uplift communities.</p>

  <div class="row g-4">
    <div class="col-sm-6 col-md-3">
      <div class="card-custom text-center p-4 h-100">
        <div class="icon-circle mx-auto mb-3"><i class="bi bi-heart-pulse fs-2"></i></div>
        <h5 class="fw-bold">Healthcare</h5>
        <p class=" small">Providing accessible medical care and health awareness for all.</p>
      </div>
    </div>
    <div class="col-sm-6 col-md-3">
      <div class="card-custom text-center p-4 h-100">
        <div class="icon-circle mx-auto mb-3"><i class="bi bi-bag-heart fs-2"></i></div>
        <h5 class="fw-bold">Food Assistance</h5>
        <p class=" small">Ensuring nourishment reaches families in need with dignity.</p>
      </div>
    </div>
    <div class="col-sm-6 col-md-3">
      <div class="card-custom text-center p-4 h-100">
        <div class="icon-circle mx-auto mb-3"><i class="bi bi-people fs-2"></i></div>
        <h5 class="fw-bold">Community Support</h5>
        <p class=" small">Empowering individuals through education, skills, and care.</p>
      </div>
    </div>
    <div class="col-sm-6 col-md-3">
      <div class="card-custom text-center p-4 h-100">
        <div class="icon-circle mx-auto mb-3"><i class="bi bi-house-heart fs-2"></i></div>
        <h5 class="fw-bold">Welfare Housing</h5>
        <p class="small">Providing safe shelters and housing for vulnerable families.</p>
      </div>
    </div>
  </div>

  <div class="mt-5">
    <a href="contact.html" class="join-btn button_effect">Join Us / Get Involved</a>
  </div>
</section>


<!-- WHY CHOOSE US -->
<section class="why-choose">
  <div class="circle-bg one"></div>
  <div class="circle-bg two"></div>
  
  <div class="text-box">
    <h2>Why Choose Us</h2>
    <div class="heading1-line"></div>
    <p class="text-align">Because at Emirates Foods and Cash & Carry, we redefine excellence through trust, innovation, and global expertise. We don’t just serve industries — we empower them with lasting solutions.</p>
    <p class="text-align">At Emirates Foods and Cash & Carry, our purpose extends far beyond delivering products — we deliver reliability, innovation, and progress. With every partnership we form, we bring together a legacy of experience and a vision for a better tomorrow. From sourcing premium goods to streamlining supply chains and ensuring world-class service, we operate with a deep sense of responsibility and excellence. Our mission is to empower businesses, uplift communities, and set new benchmarks for quality and trust across every market we serve.</p>
  </div>

  <div class="features">
    <div class="feature">
      <i class="fas fa-crown"></i>
      <h3>Trusted Excellence</h3>
      <p>Recognized for reliability and integrity across global markets.</p>
    </div>
    <div class="feature">
      <i class="fas fa-seedling"></i>
      <h3>Innovation Growth</h3>
      <p>We embrace modern solutions to transform industries sustainably.</p>
    </div>
    <div class="feature">
      <i class="fas fa-handshake"></i>
      <h3>Strong Partnerships</h3>
      <p>Building meaningful global connections based on trust and results.</p>
    </div>
    <div class="feature">
      <i class="fas fa-truck-fast"></i>
      <h3>Global Reach</h3>
      <p>Delivering excellence across continents with efficiency and care.</p>
    </div>
  </div>
</section>

<!-- LEADERSHIP MESSAGE -->
<section class="leadership">
  <div class="photo">
    <img src="assets/images/CEO.jpg" alt="CEO">
  </div>
  <div class="message">
    <h2>Leadership Message</h2>
    <p>“Every great vision begins with a purpose — ours is to uplift industries, empower people, and build sustainable futures. Through innovation, honesty, and teamwork, we’re creating a legacy that goes beyond business.”</p>
    <div class="signature">Rana Tahawar Ali Khan, CEO</div>
  </div>
</section>

<!-- testimonial -->
<!-- ===== TESTIMONIAL SECTION ===== -->
<!-- ===== TESTIMONIAL SECTION ===== -->
<section class="clients-section">
  <h2>Happy Clients</h2>
  <div class="heading1-line mb-5"></div>

  <div class="slider mt-5">
    <?php
    include 'config.php';

    $testimonialQuery = "SELECT * FROM testimonials ORDER BY id DESC";
    $testimonialResult = mysqli_query($conn, $testimonialQuery);

    if (mysqli_num_rows($testimonialResult) > 0) {
      // Repeat slides twice for infinite loop effect (like your static version)
      for ($i = 0; $i < 2; $i++) {
        mysqli_data_seek($testimonialResult, 0); // Reset pointer for duplicate loop
        while ($testimonial = mysqli_fetch_assoc($testimonialResult)) {
    ?>
          <div class="slide">
            <i class="fas fa-quote-left"></i>
            <p><?php echo htmlspecialchars($testimonial['message']); ?></p>
            <div class="client-name"><?php echo htmlspecialchars($testimonial['client_name']); ?></div>
            <div class="client-loc"><?php echo htmlspecialchars($testimonial['location']); ?></div>
          </div>
    <?php
        }
      }
    } else {
      echo "<p class='text-center'>No testimonials available yet.</p>";
    }
    ?>
  </div>
</section>






<?php include 'footer.php';?>

  <script>
    // Hamburger toggle
    const hamburger = document.getElementById("hamburger");
    const menu = document.querySelector(".navlinks");
    hamburger.addEventListener("click", () => {
      hamburger.classList.toggle("active");
      menu.classList.toggle("active");
    });


    // Sticky Navbar
    const navbar = document.querySelector(".site-nav");
    const navwrap = document.querySelector(".navwrap");
    const stickyOffset = navwrap.offsetTop;

    window.addEventListener("scroll", () => {
      if (window.scrollY > stickyOffset) {
        navbar.classList.add("sticky");
        navbar.style.position = "fixed";
        navbar.style.top = "0";
        navbar.style.left = "20";
        navbar.style.right = "20";
        navbar.style.zIndex = "999";
        navbar.style.boxShadow = "0 4px 12px rgba(0,0,0,0.2)";
        navbar.style.background = "rgba(0,0,0,0.9)";
      } else {
        navbar.classList.remove("sticky");
        navbar.style.position = "";
        navbar.style.top = "";
        navbar.style.left = "";
        navbar.style.right = "";
        navbar.style.zIndex = "";
        navbar.style.boxShadow = "";
        navbar.style.background = "linear-gradient(180deg, rgba(0,0,0,.15), rgba(0,0,0,.06))";
      }
    });
  </script>
</body>
</html>