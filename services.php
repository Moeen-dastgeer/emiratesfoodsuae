<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services</title>
<link rel="icon" type="image/png" href="assets/images/logo.png">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
       <link href="assets/css/footer.css" rel="stylesheet">
       <link href="assets/css/services.css" rel="stylesheet">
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
          <li><a href="about.php">About</a></li>
          <li class="active"><a href="services.php">Services</a></li>
          <li><a href="portfolio.php">Portfolio</a></li>
          <li><a href="blog.php#photo-gallery">Gallery</a></li>
          <li><a href="blog.php">Blog</a></li>
          <li><a href="career.php">Careers</a></li>
        </ul>
        <a href="contact.php" class="cta button_effect">Contact <i class="fas fa-arrow-right"></i></a>
        <button class="hamburger" id="hamburger"><span class="bar"></span></button>
      </nav>
    </div>
 <h2>Our Premium Services</h2>
  <p>Delivering quality, trust, and excellence — from sourcing to global distribution with reliability you can count on.</p>
  </header>

  
<?php
include 'config.php'; // database connection

// Fetch all categories
$categories_query = $conn->query("SELECT * FROM service_categories");
?>

<section class="services">
  <h3>What We Offer</h3>
  <div class="heading-line"></div>

  <!-- Nav Pills -->
  <div class="nav-pills">
    <?php 
    $isActive = true;
    while($cat = $categories_query->fetch_assoc()) { ?>
      <button 
        class="<?= $isActive ? 'active' : '' ?>" 
        onclick="showTab(event, 'tab<?= $cat['id'] ?>', 'right')">
        <?= htmlspecialchars($cat['name']) ?>
      </button>
    <?php 
    $isActive = false;
    } ?>
  </div>

  <!-- Tab Contents -->
  <?php
  // Fetch again because first loop consumed the result
  $categories_query = $conn->query("SELECT * FROM service_categories");
  $isActive = true;
  while($cat = $categories_query->fetch_assoc()) {
    $cat_id = $cat['id'];
    $services_query = $conn->query("SELECT * FROM services WHERE category_id = $cat_id");
  ?>
    <div id="tab<?= $cat['id'] ?>" class="tab-content <?= $isActive ? 'active from-right' : '' ?>">
      <div class="service-grid">
        <?php while($srv = $services_query->fetch_assoc()) { ?>
          <a href="#" class="service-card text-decoration-none">
            <img src="assets/images/<?= htmlspecialchars($srv['image']) ?>" alt="<?= htmlspecialchars($srv['title']) ?>">
            <h4><?= htmlspecialchars($srv['title']) ?></h4>
            <p><?= htmlspecialchars($srv['description']) ?></p>
          </a>
        <?php } ?>
      </div>
    </div>
  <?php
  $isActive = false;
  } 
  ?>
</section>


<!-- Core Values Section -->
<section class="core-values-section py-5" >
  <div class="container text-center">
    <h2 class="section-title mb-4">■ Core Values Driving Exceptional Service</h2>
      <div class="heading-line"></div>

    <p class=" mb-5">Our commitment to excellence is built on strong values that define our approach and service.</p>

    <div class="row g-4">
      <!-- Value 1 -->
      <div class="col-md-6 col-lg-3">
        <div class="core-value-card h-100" data-aos="zoom-in">
          <i class="bi bi-check2-circle core-value-icon"></i>
          <h5 class="core-value-title">Quality Assurance</h5>
          <p class="core-value-text">Delivering top-tier products with rigorous quality control.</p>
        </div>
      </div>

      <!-- Value 2 -->
      <div class="col-md-6 col-lg-3">
        <div class="core-value-card h-100" data-aos="zoom-in" data-aos-delay="100">
          <i class="bi bi-people-fill core-value-icon"></i>
          <h5 class="core-value-title">Customer-Centric Approach</h5>
          <p class="core-value-text">Focusing on customer needs with tailored solutions.</p>
        </div>
      </div>

      <!-- Value 3 -->
      <div class="col-md-6 col-lg-3">
        <div class="core-value-card h-100" data-aos="zoom-in" data-aos-delay="200">
          <i class="bi bi-shield-check core-value-icon"></i>
          <h5 class="core-value-title">Reliability</h5>
          <p class="core-value-text">Consistently delivering dependable and trusted services.</p>
        </div>
      </div>

      <!-- Value 4 -->
      <div class="col-md-6 col-lg-3">
        <div class="core-value-card h-100" data-aos="zoom-in" data-aos-delay="300">
          <i class="bi bi-lightbulb core-value-icon"></i>
          <h5 class="core-value-title">Innovation</h5>
          <p class="core-value-text">Adopting new technologies to improve efficiency.</p>
        </div>
      </div>
    </div>
  </div>
</section>



<section id="watch-services">
    <div class="container">
      <h2 class="video-heading"> Watch Our Services</h2>

      <div class="row g-4 justify-content-center">
        <!-- Video 1 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="video-box">
            <iframe class="iframe-video" src="https://www.youtube.com/embed/x45JEfOSRD0" allowfullscreen></iframe>
          </div>
        </div>

        <!-- Video 2 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="video-box">
            <iframe class="iframe-video" src="https://www.youtube.com/embed/rN2v7rCwlAc" allowfullscreen></iframe>
          </div>
        </div>

        <!-- Video 3 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="video-box">
            <iframe class="iframe-video" src="https://www.youtube.com/embed/Z0caIQLMZ6M" allowfullscreen></iframe>
          </div>
        </div>
      </div>

      <button class="more-btn mt-5 button_effect"  onclick="window.open('https://www.youtube.com/@emiratesfoods', '_blank')">More →</button>
    </div>
  </section>
<?php include 'footer.php';?>

<script>
function showTab(event, tabId, direction) {
  document.querySelectorAll(".tab-content").forEach(tab => {
    tab.classList.remove("active", "from-right", "from-left", "from-bottom");
  });
  document.querySelectorAll(".nav-pills button").forEach(btn => {
    btn.classList.remove("active");
  });
  const target = document.getElementById(tabId);
  target.classList.add("active", `from-${direction}`);
  event.currentTarget.classList.add("active");
}
</script>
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