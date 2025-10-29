<?php
$conn = new mysqli("localhost", "root", "", "emirates");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM projects WHERE id = $id";
$result = $conn->query($sql);
$project = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?php echo $project['title']; ?></title>
<link rel="icon" type="image/png" href="assets/images/logo.png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
      <link href="assets/css/footer.css" rel="stylesheet">
      <link href="assets/css/project_detail.css" rel="stylesheet">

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
          <li  ><a href="index.php">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="portfolio.php">Portfolio</a></li>
          <li><a href="blog.php">Blog</a></li>
          <li ><a href="career.php">Careers</a></li>
        </ul>
        <a href="contact.php" class="cta button_effect">Contact <i class="fas fa-arrow-right"></i></a>
        <button class="hamburger" id="hamburger"><span class="bar"></span></button>
      </nav>
    </div>
 <h2>How Water Purification is Transforming Communities</h2>
  <p>Published on October 10, 2025 · By Emirates Foods Team</p>
  </header>

<!-- project details -->
 <div class="container py-5">

  <div class="card  p-4">
    <img src="<?php echo $project['image']; ?>" class="img-fluid rounded mb-4" alt="<?php echo $project['title']; ?>">
    <h2 class="fw-bold color"><?php echo $project['title']; ?></h2>
    <p class="text-muted"><?php echo $project['description']; ?></p>
    <hr>
    <h4 class="color">Project Details</h4>
    <p><?php echo nl2br($project['details']); ?></p>
  </div>
  
</div>
<div class="container">
      <a href="portfolio.php" class="btn button_effect color mb-4">&larr; Back to Portfolio</a>

</div>
<!-- ===footer start=== -->
 <?php include 'footer.php'; ?>
<!-- ===footer end=== -->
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