<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms&Conditions</title>
<link rel="icon" type="image/png" href="assets/images/logo.png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
      <link href="assets/css/footer.css" rel="stylesheet">
      <link href="assets/css/terms-condition.css" rel="stylesheet">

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
 <h2>Our Terms & Conditions</h2>
  <p>At Emirates Foods And Cash and Carry, integrity is the foundation of every partnership.
Our Terms & Conditions outline the values, responsibilities, and trust that guide every step of our business.</p>
  </header>

<section class="conditions my-5">
    <div class="container">
      <h1 class="text-center mb-5 fw-bold text-uppercase">Terms & Conditions</h1>

      <div class="mb-5">
        <h4 class="section-title-conditions">Commitment to Trust and Transparency</h4>
        <p>At <strong>Emirates Foods And Cash and Carry</strong>, we value the trust our clients place in us. Our foremost commitment is to deliver reliable services with honesty, transparency, and integrity. Every agreement, transaction, and interaction is guided by our promise of fairness and professionalism.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-conditions">Scope of Our Services</h4>
        <p>We operate across multiple industries, offering complete solutions in heavy machinery, food import/export, agriculture, water purification, and global logistics. These services are provided under clearly defined contracts, ensuring mutual understanding and satisfaction between the company and our clients.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-conditions">Responsible Use of Our Website</h4>
        <p>Visitors are encouraged to use our website responsibly. Any misuse, unauthorized access, or attempt to disrupt its functionality is strictly prohibited. We reserve the right to restrict or suspend access to protect our systems and users.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-conditions">Intellectual Property Protection</h4>
        <p>All written content, visuals, graphics, and trademarks featured on our website belong exclusively to <strong>Emirates Foods And Cash and Carry</strong>. No material may be copied, modified, or distributed without prior written consent from the company.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-conditions">Accuracy and Limitation of Liability</h4>
        <p>While we strive to maintain accuracy in all published information, we do not guarantee that all content is error-free or always up to date. Emirates Foods shall not be held responsible for any losses or damages resulting from the use or inability to use our website or services.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-conditions">Partnerships and Third-Party Links</h4>
        <p>Our website may include links to external resources for your convenience. These links do not imply endorsement, and Emirates Foods holds no responsibility for the content or privacy practices of third-party sites.</p>
      </div>

      <div class="mb-5">
        <h4 class="section-title-conditions">Governing Law and Jurisdiction</h4>
        <p>These Terms & Conditions are governed by the laws of <strong>Pakistan</strong>, with any disputes subject to the exclusive jurisdiction of the courts in <strong>Islamabad</strong>.</p>
      </div>

      <div>
        <h4 class="section-title-conditions">Contact Us</h4>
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