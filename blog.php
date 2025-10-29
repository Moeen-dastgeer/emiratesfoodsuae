<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
<link rel="icon" type="image/png" href="assets/images/logo.png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
      <link href="assets/css/footer.css" rel="stylesheet">
      <link href="assets/css/blog.css" rel="stylesheet">
<style>
   .read-btn {
      display: inline-block;
      background: transparent
      padding: 8px 20px;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s;
      margin-top: 10px;
      color: #9c5c1c;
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
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="portfolio.php">Portfolio</a></li>
          <li><a href="blog.php#photo-gallery">Gallery</a></li>
          <li  class="active"><a href="blog.php">Blog</a></li>
          <li><a href="career.php">Careers</a></li>
        </ul>
        <a href="contact.php" class="cta button_effect">Contact <i class="fas fa-arrow-right"></i></a>
        <button class="hamburger" id="hamburger"><span class="bar"></span></button>
      </nav>
    </div>
 <h2>Our Blog & Updates</h2>
  <p>Stay informed with industry news, helpful guides, and expert opinions from our team.</p>
  </header>




 <?php
$conn = new mysqli("localhost", "root", "", "emirates");

// Pagination setup
$limit = 6; // 6 blogs per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$result = $conn->query("SELECT * FROM blogs ORDER BY created_at DESC LIMIT $start, $limit");
$blogs = $result->fetch_all(MYSQLI_ASSOC);

$totalResult = $conn->query("SELECT COUNT(id) AS total FROM blogs")->fetch_assoc();
$totalPages = ceil($totalResult['total'] / $limit);
?>

<section id="blog" class="section-blog">
  <h2 class="blog-heading">Latest From Our Blog</h2>
  <div class="heading-line"></div>
  <div class="container">
    <div class="row g-4">

      <?php foreach ($blogs as $blog): ?>
        <div class="col-md-6 col-sm-12 col-lg-4">
          <div class="blog-card">
            <img src="<?= $blog['image'] ?>" alt="<?= $blog['title'] ?>">
            <div class="date-badge">
              <?= date('d', strtotime($blog['created_at'])) ?><br>
              <?= date('M/y', strtotime($blog['created_at'])) ?>
            </div>
            <div class="blog-content">
              <div class="meta">By <span><?= $blog['author'] ?></span> | 0 Comments</div>
              <h4 class="blog-small-heading"><?= $blog['title'] ?></h4>
              <div class="divider"></div>
              <p class="blog-txt"><?= $blog['short_description'] ?></p>
              <a href="blog-detail.php?id=<?= $blog['id'] ?>" class="read-btn button_effect">Read More +</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

    </div>

    <!-- Pagination -->
    <nav aria-label="Blog Pagination">
      <ul class="pagination justify-content-center mt-4">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  </div>
</section>
<!-- gallery section -->
<section id="photo-gallery" class="photo-gallery py-5">
  <div class="container text-center">
    <h2 class="gallery-heading">Our Gallery</h2>
    <div class="heading-line"></div>
    <p class="text-muted mb-5">
      A glimpse of our operations, innovations, and sustainability in action.
    </p>

    <div class="row g-3">
      <?php
      include 'config.php';
      $gallery_query = "SELECT * FROM gallery ORDER BY id DESC";
      $gallery_result = mysqli_query($conn, $gallery_query);

      while ($row = mysqli_fetch_assoc($gallery_result)) {
      ?>
        <div class="col-lg-4 col-md-6 col-sm-12">
          <a href="<?php echo $row['link']; ?>" target="_blank" class="gallery-link">
            <div class="gallery-item position-relative">
              <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['caption']; ?>" class="img-fluid rounded-3">
              <div class="overlay"><i class="bi bi-instagram"></i></div>
            </div>
          </a>
        </div>
      <?php } ?>
    </div>

    <a href="https://www.instagram.com/ranatahawar/" class="btn gallery-button mt-5 px-4 py-3 button_effect">
      <i class="bi bi-instagram"></i> Follow Us on Instagram
    </a>
  </div>
</section>



<!-- 🌟 Newsletter Signup Section -->
<section class="newsletter-section1 text-center py-5">
  <div class="container">
    <h2 class="mb-3 fw-bold news-heading1">Stay Updated With Us</h2>
    <div class="heading-line"></div>
    <p class="text-muted mb-4">
      Join our newsletter and never miss our latest blog updates, tips, and industry insights.
    </p>

    <?php
    include 'config.php'; // Database connection

    if (isset($_POST['subscribe'])) {
        $email = trim($_POST['email']);

        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Check if email already exists
            $check = $conn->prepare("SELECT * FROM newsletter WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows > 0) {
                echo '<div class="alert alert-warning mt-3 w-50 mx-auto">You are already subscribed!</div>';
            } else {
                $stmt = $conn->prepare("INSERT INTO newsletter (email) VALUES (?)");
                $stmt->bind_param("s", $email);
                if ($stmt->execute()) {
                    echo '<div class="alert alert-success mt-3 w-50 mx-auto">Thank you for subscribing!</div>';
                } else {
                    echo '<div class="alert alert-danger mt-3 w-50 mx-auto">Something went wrong. Please try again.</div>';
                }
                $stmt->close();
            }
            $check->close();
        } else {
            echo '<div class="alert alert-danger mt-3 w-50 mx-auto">Please enter a valid email address.</div>';
        }
    }
    ?>

    <form class="row justify-content-center g-2" method="POST">
      <div class="col-md-6 col-sm-12 col-lg-6">
        <input
          type="email"
          name="email"
          class="form-control form-control-lg shadow-sm"
          placeholder="Enter your email address"
          required
        />
      </div>
      <div class="col-md-3 col-sm-12 col-lg-3">
        <button
          type="submit"
          name="subscribe"
          class="btn button_effect btn-lg w-100 subscribe-btn"
        >
          Subscribe
        </button>
      </div>
    </form>

    <small class="text-muted d-block mt-3">
      We respect your privacy. Unsubscribe anytime.
    </small>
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