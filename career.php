<?php
// Load PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$conn = new mysqli("localhost", "root", "", "emirates");
$admin_email = "careers@emiratesfoodsuae.com";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['cv'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $cv = $_FILES['cv']['name'];
    $cv_tmp = $_FILES['cv']['tmp_name'];

    // Save CV file to uploads folder
    $cv_folder = "uploads/";
    if (!is_dir($cv_folder)) {
        mkdir($cv_folder, 0777, true);
    }

    $cv_path = $cv_folder . basename($cv);
    move_uploaded_file($cv_tmp, $cv_path);

    // Insert data into database
    $sql = "INSERT INTO career_applications (name, email, cv_file) VALUES ('$name', '$email', '$cv_path')";
    $conn->query($sql);

    // Send email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'careers@emiratesfoodsuae.com';
        $mail->Password   = 'tnbpsvbpzoonfoge'; // App password (no spaces)
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('careers@emiratesfoodsuae.com', 'Career Portal');
        $mail->addAddress('careers@emiratesfoodsuae.com');
        $mail->addAttachment($cv_path);

        $mail->isHTML(true);
        $mail->Subject = 'New CV Submission';
        $mail->Body    = "
            <b>New CV Submission</b><br>
            Name: $name<br>
            Email: $email<br>
            CV File: " . basename($cv_path) . "
        ";

        $mail->send();
        echo "<script>alert('CV submitted successfully!');</script>";
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career</title>
<link rel="icon" type="image/png" href="assets/images/logo.png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
      <link href="assets/css/footer.css" rel="stylesheet">
      <link href="assets/css/career.css" rel="stylesheet">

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
          <li><a href="blog.php#photo-gallery">Gallery</a></li>
          <li><a href="blog.php">Blog</a></li>
          <li class="active"><a href="career.php">Careers</a></li>
        </ul>
        <a href="contact.php" class="cta button_effect">Contact <i class="fas fa-arrow-right"></i></a>
        <button class="hamburger" id="hamburger"><span class="bar"></span></button>
      </nav>
    </div>
 <h2>Grow With Us, Succeed With Us</h2>
  <p>Be part of a dynamic company that empowers you to reach your full potential.</p>
  </header>


<!-- WHY WORK WITH US -->
<section class="section why-us">
  <h2 class="section-hiring ">Why Work With Emirates Foods?</h2>
  <div class="features">
    <div class="feature-box">
      <i class="fa-solid fa-earth-asia feature-icon"></i>
      <h3 class="feature-title">Global Opportunities</h3>
      <p class="feature-text">Work on international projects and gain exposure to global markets and cultures.</p>
    </div>
    <div class="feature-box">
      <i class="fa-solid fa-lightbulb feature-icon"></i>
      <h3 class="feature-title">Innovation & Growth</h3>
      <p class="feature-text">We encourage creative ideas and offer platforms to grow your skills and career.</p>
    </div>
    <div class="feature-box">
      <i class="fa-solid fa-users feature-icon"></i>
      <h3 class="feature-title">Collaborative Culture</h3>
      <p class="feature-text">Be part of a team where cooperation, respect, and integrity drive success.</p>
    </div>
    <div class="feature-box">
      <i class="fa-solid fa-hand-holding-heart feature-icon"></i>
      <h3 class="feature-title">Employee Wellbeing</h3>
      <p class="feature-text">We care for our people — from personal growth to work-life balance and benefits.</p>
    </div>
    <!-- 5 card -->
      <div class="feature-box">
      <i class="fa-solid fa-graduation-cap feature-icon"></i>
      <h3 class="feature-title">Learning & Development</h3>
      <p class="feature-text">We provide continuous training programs to enhance your knowledge and leadership skills.</p>
    </div>
    <!-- 6 card -->
      <div class="feature-box">
       <i class="fa-solid fa-trophy feature-icon"></i>
      <h3 class="feature-title">Recognition & Rewards</h3>
      <p class="feature-text">Your efforts are valued — we reward achievements and celebrate excellence together.</p>
    </div>
  </div>
</section>

<!-- JOB OPENINGS -->
<!-- JOB OPENINGS -->
<section class="section jobs">
  <h2 class="section-hiring">Current Openings</h2>
  <p>Find your place in our diverse and growing organization.</p>

  <div class="job-grid">
    <?php
      include 'config.php'; // connection file
      $query = "SELECT * FROM job_openings ORDER BY id ASC";
      $result = mysqli_query($conn, $query);

      while($row = mysqli_fetch_assoc($result)) {
    ?>
      <div class="job-card">
        <i class="<?php echo htmlspecialchars($row['icon']); ?> job-icon"></i>
        <h3 class="job-title"><?php echo htmlspecialchars($row['title']); ?></h3>
        <p class="job-text"><?php echo htmlspecialchars($row['description']); ?></p>
        <a href="#send-CV" class="apply-btn button_effect">Apply Now</a>
      </div>
    <?php } ?>
  </div>
</section>


<!-- JOB REQUIREMENTS -->
<section class="section">
  <h2 class="section-hiring">Job Requirements</h2>
  <div class="requirements">
    <ul class="requirements-list">
      <?php
        include 'config.php'; // database connection
        $query = "SELECT * FROM job_requirements ORDER BY id ASC";
        $result = mysqli_query($conn, $query);

        while($row = mysqli_fetch_assoc($result)) {
      ?>
        <li class="requirements-item">
          <i class="fa-solid fa-check-circle"></i>
          <?php echo htmlspecialchars($row['requirement_text']); ?>
        </li>
      <?php } ?>
    </ul>
  </div>
</section>


<!-- BENEFITS -->
<section class="section benefit-main">
  <h2 class="section-hiring">Employee Benefits</h2>
  <div class="benefits">
    <div class="benefit-card">
      <i class="fa-solid fa-heart-pulse benefit-icon"></i>
      <h4 class="benefit-title">Health Insurance</h4>
      <p class="benefit-text">Comprehensive wellness coverage for employees and families.</p>
    </div>
    <div class="benefit-card">
      <i class="fa-solid fa-plane-departure benefit-icon"></i>
      <h4 class="benefit-title">Travel Opportunities</h4>
      <p class="benefit-text">International exposure with cross-border projects.</p>
    </div>
    <div class="benefit-card">
      <i class="fa-solid fa-laptop-code benefit-icon"></i>
      <h4 class="benefit-title">Skill Development</h4>
      <p class="benefit-text">Training and certification programs for career growth.</p>
    </div>
    <div class="benefit-card">
      <i class="fa-solid fa-users benefit-icon"></i>
      <h4 class="benefit-title">Diverse Culture</h4>
      <p class="benefit-text">Inclusive, respectful, and collaborative work environment.</p>
    </div>
  </div>
</section>

<!-- CV section -->
<section class="section cta-career" id="send-CV">
  <h2 class="section-title">Take the Next Step in Your Career</h2>
<p>Send your updated CV to <strong><?php echo $admin_email; ?></strong> and be part of our success story.</p>

  <!-- CV Upload Form -->
  <form method="POST" enctype="multipart/form-data" class="cv-form" action="career.php">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <input type="file" name="cv" accept=".pdf,.doc,.docx" required>
    <button type="submit" name="send_cv" class="cta-btn-career button_effect">Send Your CV</button>
  </form>
</section>


<!-- HIRING PROCESS -->
<section class="section">
  <h2 class="section-hiring">Hiring Process</h2>
  <div class="steps">
    <div class="step"><i class="fa-solid fa-file step-icon"></i><strong>Step 1:</strong> Submit your CV at <a href="mailto:careers@emiratesfoodsuae.com">careers@emiratesfoodsuae.com</a></div>
    <div class="step"><i class="fa-solid fa-phone step-icon"></i><strong>Step 2:</strong> Screening and initial interview by HR.</div>
    <div class="step"><i class="fa-solid fa-comments step-icon"></i><strong>Step 3:</strong> Technical and departmental evaluation.</div>
    <div class="step"><i class="fa-solid fa-handshake step-icon"></i><strong>Step 4:</strong> Final selection and onboarding.</div>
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