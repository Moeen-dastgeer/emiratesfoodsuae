<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Index</title>
<link rel="icon" type="image/png" href="assets/images/logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="assets/css/footer.css" />
  <link rel="stylesheet" href="assets/css/index.css" />
  
</head>
<body>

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


  <!-- Header with Video -->
  <header>
    <video autoplay muted loop>
      <source src="assets/images/HEADER (3).mp4" type="video/mp4">
    </video>

    <!-- Navbar -->
    <div class="navwrap">
      <nav class="site-nav">
        <div class="brand">
         <a href="index.php"> <img src="assets/images/logo.png" alt="logo"  width="70" ></a>
        </div>
        <ul class="navlinks">
          <li class="active"><a href="#">Home</a></li>
          <li><a href="about.php">About</a></li>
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

    <!-- Slider -->
    <div class="slider">
      <div class="slide active">
        <h1>Powering Progress with Heavy Machinery Excellence</h1>
        <p>From excavators to bulldozers, we deliver reliable industrial solutions to drive your projects forward.</p>
        <button class="button_effect" onclick="window.location.href='services.php'">Machinery Solutions</button>
      </div>
      <div class="slide">
        <h1>Feeding Nations Through Quality Food Trade Worldwide</h1>
        <p>Supplying fresh produce and dehydrated foods to global markets with trust and efficiency.</p>
        <button class="button_effect" onclick="window.location.href='services.php'">Food Services</button>
      </div>
      <div class="slide">
        <h1>Growing a Sustainable Future</h1>
        <p>Providing advanced agricultural solutions, plants, and food manufacturing units worldwide.</p>
        <button class="button_effect" onclick="window.location.href='services.php'">Agriculture Solutions</button>
      </div>
       <div class="slide">
        <h1>Delivering Purity and Performance</h1>
        <p>Empowering communities through water purification systems and global logistics networks.</p>
        <button class="button_effect" onclick="window.location.href='services.php'">Learn More</button>
      </div>

      <!-- Arrows -->
      <div class="slider-arrows">
        <i class="fas fa-chevron-left" id="prev"></i>
        <i class="fas fa-chevron-right" id="next"></i>
      </div>

      <!-- Dots -->
      <div class="slider-buttons">
        <span class="active"></span><span></span><span></span><span></span>
      </div>
    </div>
  </header>
   <section class="intro-section">
    <div class="intro-text">
      <h2>Welcome to Emirates Foods & Cash & Carry</h2>
      <p>
        Emirates Foods & Cash & Carry is a multi-dimensional company based in Pakistan, 
        serving global markets with excellence in heavy machinery, food import/export, 
        agriculture, water purification, and logistics. With a strong commitment to 
        innovation, reliability, and quality, we deliver complete industrial and agricultural 
        solutions that empower communities and industries worldwide. Our goal is to build 
        trust, deliver value, and shape a sustainable future through technology and teamwork.
      </p>
      <button class="button_effect" onclick="window.location.href='contact.php'">Contact Us</button>
    </div>

    <div class="intro-image">
      <img src="assets/images/welcome.jpg" alt="Emirates Foods Image" width="400" height="400">
    </div>
  </section>

 <!-- global section -->
<?php
include 'config.php';

// Fetch locations
$sql = "SELECT * FROM global_locations";
$result = $conn->query($sql);
?>

<section class="global-section">
  <h2 class="heading-color">Our Global Presence</h2>
  <p class="intro">
    With operations expanding across continents, Emirates Foods & Cash & Carry serves clients
    from Pakistan to the Middle East, Africa, and Europe. Our strong logistics network and
    international partnerships make us a trusted name in multiple industries worldwide.
  </p>

  <div class="locations">
    <?php
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo '
        <div class="location-card">
          <div class="location-icon"><i class="' . $row['icon_class'] . '"></i></div>
          <h3>' . $row['country_name'] . '</h3>
          <p>' . $row['description'] . '</p>
        </div>';
      }
    } else {
      echo '<p>No locations found.</p>';
    }
    ?>
  </div>
</section>


  <!-- services section -->

<?php
include 'config.php';

// Fetch services from DB
$sql = "SELECT * FROM core_services";
$result = $conn->query($sql);
?>

<section class="services-section">
  <h2>Our Core Services</h2>
  <p class="intro">
    Emirates Foods & Cash & Carry provides a wide range of integrated services that cover
    heavy machinery, agriculture, food processing, and global logistics — all designed to meet
    international standards of quality and performance.
  </p>

  <div class="services-grid">
    <?php
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo '
        <a href="' . $row['service_link'] . '" class="service-card">
          <div class="service-content">
            <div class="service-icon"><i class="' . $row['service_icon'] . '"></i></div>
            <h3>' . $row['service_title'] . '</h3>
            <p>' . $row['service_description'] . '</p>
          </div>
        </a>';
      }
    } else {
      echo '<p>No services found.</p>';
    }
    ?>
  </div>

  <a href="services.php" class="explore-btn button_effect">Explore More</a>
</section>


<!-- client section -->

<?php
include 'config.php';

// Fetch testimonials from DB
$sql = "SELECT * FROM client_testimonials";
$result = $conn->query($sql);
?>

<!-- client section -->
<section class="testi-sec" id="testimonials">
  <h2>What Our Clients Say</h2>

  <div class="scene">
    <div class="cube" id="cube">
      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo '
          <div class="face">
            <img src="' . $row['client_image'] . '" alt="">
            <h3>' . $row['client_name'] . '</h3>
            <span>' . $row['client_designation'] . '</span>
            <p>“' . $row['client_message'] . '”</p>
          </div>';
        }
      } else {
        echo '<p>No testimonials found.</p>';
      }
      ?>
    </div>

    <div class="controls">
      <button class="button-testimonial" onclick="rotateCube(-90)">❮</button>
      <button class="button-testimonial" onclick="rotateCube(90)">❯</button>
    </div>
  </div>
</section>


<!-- our partner section -->
<?php
include 'config.php'; // your DB connection file

$query = "SELECT * FROM partners";
$result = mysqli_query($conn, $query);
?>

<section class="partners-section">
  <h2>Our Valued Partners</h2>

  <div class="partners-wrapper">
    <div class="partners-slider">

      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="partner-card">
          <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
          <span class="partner-name"><?php echo htmlspecialchars($row['name']); ?></span>
        </div>
      <?php } ?>

      <!-- Optional: duplicate for seamless scrolling -->
      <?php
      mysqli_data_seek($result, 0); // reset pointer
      while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="partner-card">
          <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
          <span class="partner-name"><?php echo htmlspecialchars($row['name']); ?></span>
        </div>
      <?php } ?>

    </div>
  </div>
</section>


<?php include 'footer.php'; ?>


























<script>
let currentRotation = 0;
const cube = document.getElementById("cube");

function rotateCube(deg) {
  currentRotation += deg;
  cube.style.transform = `rotateY(${currentRotation}deg)`;
}

setInterval(() => rotateCube(90), 6000);
</script>








  <script>
    // Hamburger toggle
    const hamburger = document.getElementById("hamburger");
    const menu = document.querySelector(".navlinks");
    hamburger.addEventListener("click", () => {
      hamburger.classList.toggle("active");
      menu.classList.toggle("active");
    });

    // Slider functionality
    const slides = document.querySelectorAll(".slide");
    const dots = document.querySelectorAll(".slider-buttons span");
    const next = document.getElementById("next");
    const prev = document.getElementById("prev");
    let current = 0;

    function showSlide(index) {
      slides.forEach((s,i) => {
        s.classList.remove("active");
        dots[i].classList.remove("active");
      });
      slides[index].classList.add("active");
      dots[index].classList.add("active");
    }

    next.addEventListener("click", () => {
      current = (current + 1) % slides.length;
      showSlide(current);
    });

    prev.addEventListener("click", () => {
      current = (current - 1 + slides.length) % slides.length;
      showSlide(current);
    });

    dots.forEach((dot, i) => {
      dot.addEventListener("click", () => {
        current = i;
        showSlide(current);
      });
    });

    setInterval(() => {
      current = (current + 1) % slides.length;
      showSlide(current);
    }, 5000);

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
