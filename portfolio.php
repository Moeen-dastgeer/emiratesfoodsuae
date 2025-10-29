<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
      <link rel="icon" type="image/png" href="assets/images/logo.png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/footer.css" rel="stylesheet">
    <link href="assets/css/portfolio.css" rel="stylesheet">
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
         <a href="home.php"> <img src="assets/images/logo.png" alt="logo"  width="70" ></a>
        </div>
        <ul class="navlinks">
          <li ><a href="index.php">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="services.php">Services</a></li>
          <li class="active"><a href="portfolio.php">Portfolio</a></li>
          <li><a href="blog.php#photo-gallery">Gallery</a></li>
          <li><a href="blog.php">Blog</a></li>
          <li><a href="career.php">Careers</a></li>
        </ul>
        <a href="contact.php" class="cta button_effect">Contact <i class="fas fa-arrow-right"></i></a>
        <button class="hamburger" id="hamburger"><span class="bar"></span></button>
      </nav>
    </div>
 <h2>Our Portfolio</h2>
  <p>Explore our latest projects that highlight our commitment to innovation, precision, and impactful design across industries.</p>
  </header>

<!-- next sction starts from here -->
  <!-- Project Intro -->
  <section class="project-intro py-5">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <img src="assets/images/menufacturing2.jpg" alt="Our Projects" class="img-fluid rounded-4 shadow">
        </div>
        <div class="col-lg-6">
          <h2 class="section-heading">Our Global Projects</h2>
          <p>
            We have successfully deployed heavy machinery, installed food processing plants,
            and implemented water purification systems across multiple countries.
            Our projects reflect innovation, efficiency, and sustainability.
            Each initiative showcases our dedication to quality, safety, and progress.
          </p>
          <a href="#" class="btn  mt-3 px-4 py-2 button_effect portfolio-button">Explore Projects</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Our Projects Section ===== -->
   <?php
$conn = new mysqli("localhost", "root", "", "emirates");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT * FROM projects";
$result = $conn->query($query);
?>
 <section class="projects-section container py-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold text-accent">Our Global Projects</h2>
    <div class="heading-line"></div>
    <p class="text-muted">
      Discover how our innovative approach, operational efficiency, and steadfast dedication have shaped 
      impactful solutions across industries and communities worldwide.
    </p>
  </div>

  <?php
  $count = 0;
  while ($row = $result->fetch_assoc()):
    $count++;
    $reverse = ($count % 2 == 0) ? "flex-row-reverse" : "";
    $marginClass = ($count % 2 == 0) ? "margin-top-80" : "";
  ?>
    <div class="project-row d-flex flex-wrap align-items-center justify-content-between mb-5 <?= $reverse ?>">
      <div class="project-image <?= $marginClass ?>">
        <img src="<?= $row['image'] ?>" alt="<?= $row['title'] ?>" class="img-fluid rounded-4 shadow-lg">
      </div>
      <div class="project-content">
        <h3 class="text-accent fw-bold"><?= $row['title'] ?></h3>
        <p><?= $row['description'] ?></p>
        <a href="project_detail.php?id=<?= $row['id'] ?>" class="arrow-btn"><i class="fas fa-arrow-right"></i></a>
      </div>
    </div>
  <?php endwhile; ?>
</section>
  <!-- Global Title -->
  <h2 class="global-title ">Global Impact in Numbers</h2>
  <div class="heading-line"></div>

  <!-- Stats Section -->
  <?php
$conn = new mysqli("localhost", "root", "", "emirates");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM stats";
$result = $conn->query($sql);
?>

<section class="stats-section  py-5 " >
  <div class="overlay" ></div>
  <div class="container text-center position-relative">
    <div class="row justify-content-center g-4">
      <?php while($row = $result->fetch_assoc()) { ?>
        <div class="col-md-3 col-sm-6">
          <div class="stat-box">
            <h3 class="count" data-target="<?php echo $row['count_value']; ?>">0</h3>
            <p><?php echo $row['title']; ?></p>
          </div>
        </div>
      <?php } ?>
    </div>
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
  <script>
    // ===== Counter Animation =====
    const counters = document.querySelectorAll('.count');
    const speed = 150;

    const animateCounters = () => {
      counters.forEach(counter => {
        const target = +counter.getAttribute('data-target');
        const updateCount = () => {
          const current = +counter.innerText;
          const increment = Math.ceil(target / speed);
          if (current < target) {
            counter.innerText = current + increment;
            setTimeout(updateCount, 30);
          } else {
            counter.innerText = target + '+';
          }
        };
        updateCount();
      });
    };

    const statsSection = document.querySelector('.stats-section');
    let hasRun = false;

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !hasRun) {
          hasRun = true;
          animateCounters();
        }
      });
    }, { threshold: 0.4 });

    observer.observe(statsSection);
  </script>
</body>
</html>