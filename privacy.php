<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy</title>
<link rel="icon" type="image/png" href="assets/images/logo.png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
      <link href="assets/css/footer.css" rel="stylesheet">
      <link href="assets/css/privacy.css" rel="stylesheet">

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
 <h2>Privacy Policy</h2>
  <p>Your data and privacy matter to us.
At Emirates Foods And Cash and Carry, we ensure your personal information is handled with complete confidentiality, care, and respect.</p>
  </header>

<!-- privacy -->
<section class="section-privacy my-5">
    <div class="container">
      <h1 class="text-center mb-5 fw-bold text-uppercase">Privacy Policy</h1>

      <div class="mb-5">
        <h4 class="section-title">Our Commitment to Your Privacy</h4>
        <p>At <strong>Emirates Foods And Cash and Carry</strong>, we are dedicated to protecting your personal information. We understand that privacy is essential to trust, and we handle your data with care, responsibility, and transparency.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title">Information We Collect</h4>
        <p>We collect limited information such as your name, email, and phone number when you contact us or apply for a career opportunity. Additionally, we may collect technical details like browser type or IP address to help improve website performance and user experience.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title">How We Use Your Information</h4>
        <p>The information we collect helps us respond to your inquiries, process job applications, improve our services, and share updates about our operations (only with your consent).</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-privacy">Safeguarding Your Data</h4>
        <p>Your privacy is our priority. We use secure systems and organizational controls to protect your personal information from unauthorized access, alteration, or misuse.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-privacy">Sharing Information Responsibly</h4>
        <p>We never sell or rent your data. In specific cases, we may share information with trusted partners or service providers under strict confidentiality agreements to ensure seamless project delivery.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-privacy">Cookies and Website Analytics</h4>
        <p>Our website may use cookies to personalize your experience and monitor traffic trends. You can choose to disable cookies anytime through your browser settings.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-privacy">Your Rights</h4>
        <p>You have the right to access, correct, or delete your personal information, as well as withdraw consent for future communications. We respect these rights and act promptly upon request.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-privacy">Policy Updates</h4>
        <p>We may update this Privacy Policy periodically to reflect new legal or operational changes. The latest version will always be available on our website with an updated date.</p>
      </div>

      <div>
        <h4 class="section-title-privacy">Contact Us</h4>
        <p><strong>Email:</strong> mail@emiratesfoodsuae.com<br>
        <strong>Phone:</strong> +92 323 5200000<br>
        <strong>Address:</strong> DHA Islamabad, Pakistan</p>
      </div>

    </div>
  </section>

<!-- ==footer=== -->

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