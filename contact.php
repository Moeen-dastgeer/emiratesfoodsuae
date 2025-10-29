<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "emirates"); // ✅ Update if needed

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch contact info (only 1st row)
$contactQuery = "SELECT * FROM contact_info LIMIT 1";
$result = $conn->query($contactQuery);
$contact = $result->fetch_assoc();

// Handle contact form submission
if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Basic validation
    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        
        // Use prepared statement for safety
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            echo "<script>alert('Your message has been sent successfully!');</script>";
        } else {
            echo "<script>alert('Error saving message. Please try again.');</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Please fill all fields with a valid email address.');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
<link rel="icon" type="image/png" href="assets/images/logo.png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/footer.css" rel="stylesheet">
    <link href="assets/css/contact.css" rel="stylesheet">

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
          <li><a href="portfolio.php">Portfolio</a></li>
          <li><a href="blog.php#photo-gallery">Gallery</a></li>
          <li><a href="blog.php">Blog</a></li>
          <li><a href="career.php">Careers</a></li>
        </ul>
        <a href="contact.php" class="cta button_effect ">Contact <i class="fas fa-arrow-right"></i></a>
        <button class="hamburger" id="hamburger"><span class="bar"></span></button>
      </nav>
    </div>
 <h2>Get In Touch With Us</h2>
  <p>We’d love to hear from you. Send us a message or visit our office for a friendly chat.</p>
  </header>

<!-- ===== Get in Touch Section ===== -->
<!-- Contact Section -->
<!-- Contact Section -->
<section class="contact-sec">
  <div class="contact-container">
    <!-- Left Side: Info -->
    <div class="contact-info">
      <h2>Contact Us</h2>
      <div class="heading-line"></div>
      <small>We’d love to hear from you</small>
      <p>Whether you have a question, need assistance, or want to collaborate — our team is always ready to help.</p>

      <div class="info-item">
        <strong>📍 Address:</strong>
        <a href="<?php echo $contact['map_link']; ?>" target="_blank">
          <?php echo $contact['address']; ?>
        </a>
      </div>
      <div class="info-item">
        <strong>📞 Phone:</strong>
        <a href="tel:<?php echo $contact['phone']; ?>">
          <?php echo $contact['phone']; ?>
        </a>
      </div>
      <div class="info-item">
        <strong>✉️ Email:</strong>
        <a href="mailto:<?php echo $contact['email']; ?>">
          <?php echo $contact['email']; ?>
        </a>
      </div>
    </div>

    <!-- Right Side: Form -->
    <form class="contact-form" method="POST" action="contact.php">
      <div class="form-group">
        <input type="text" name="name" placeholder="Your Name" required>
      </div>
      <div class="form-group">
        <input type="email" name="email" placeholder="Your Email" required>
      </div>
      <div class="form-group">
        <input type="text" name="subject" placeholder="Subject" required>
      </div>
      <div class="form-group">
        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
      </div>
      <button type="submit" name="submit" class="btn-submit button_effect">Send Message</button>
    </form>
  </div>
</section>






<section>
    
  <!-- Full Width Map -->
  <div class="map-container mt-5">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115917.57916792572!2d55.203828!3d25.075759!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f43f0ef8f5c3f%3A0x38e6a0f32148a761!2sDubai%2C%20UAE!5e0!3m2!1sen!2s!4v1696873845154!5m2!1sen!2s"
      width="100%"
      height="400"
      style="border:0;"
      allowfullscreen=""
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
</section>


<!-- ====== FOOTER SECTION ====== -->
 <!-- ====== FOOTER SECTION ====== -->
<?php
include 'config.php';

// Fetch footer content (only one record)
$footerQuery = "SELECT * FROM footer_content LIMIT 1";
$footerResult = mysqli_query($conn, $footerQuery);
$footer = mysqli_fetch_assoc($footerResult);

// Fetch latest 2 blogs from blogs table
$blogQuery = "SELECT id, title, image, created_at FROM blogs ORDER BY created_at DESC LIMIT 2";
$blogResult = mysqli_query($conn, $blogQuery);
?>

<footer class="footer">
  <!-- Top Newsletter Section -->
  <div class="footer-top">
    <div class="logo">
      <img src="assets/images/<?php echo htmlspecialchars($footer['logo']); ?>" alt="LOGO" width="100">
    </div>
     <div class="newsletter">
  <h3>Our Newsletter</h3>
  <p>Subscribe now, get the latest and updated news</p>
</div>

<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['footer_email'])) {
    $email = trim($_POST['footer_email']);

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Check if email already exists
        $check = $conn->prepare("SELECT * FROM newsletter WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo '<div class="alert alert-warning mt-2">You are already subscribed!</div>';
        } else {
            $stmt = $conn->prepare("INSERT INTO newsletter (email) VALUES (?)");
            $stmt->bind_param("s", $email);
            if ($stmt->execute()) {
                echo '<div class="alert alert-success mt-2">Thank you for subscribing!</div>';
            } else {
                echo '<div class="alert alert-danger mt-2">Something went wrong. Try again later.</div>';
            }
        }
    } else {
        echo '<div class="alert alert-danger mt-2">Please enter a valid email address.</div>';
    }
}
?>

<form method="POST" class="newsletter-form">
  <input type="email" name="footer_email" placeholder="Email Address" required>
  <button type="submit"><i class="fas fa-envelope"></i></button>
</form>
  </div>

  <hr>

  <!-- Footer Content -->
  <div class="footer-container">
    <!-- About -->
    <div class="footer-col about">
      <h3>About Company</h3>
      <p>
       Delivering quality products and efficient logistics with integrity and innovation — trusted by partners across the region.
      </p>
      <div class="hotline">
        <i class="fas fa-phone-alt"></i>
        <div>
          <small><?php echo htmlspecialchars($footer['hotline_text']); ?></small>
          <h4><a href="tel:<?php echo htmlspecialchars($footer['phone']); ?>"><?php echo htmlspecialchars($footer['phone']); ?></a></h4>
        </div>
      </div>

      <div class="social-icons">
        <?php if (!empty($footer['facebook'])) { ?><a href="<?php echo $footer['facebook']; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a><?php } ?>
        <?php if (!empty($footer['linkedin'])) { ?><a href="<?php echo $footer['linkedin']; ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a><?php } ?>
        <?php if (!empty($footer['instagram'])) { ?><a href="<?php echo $footer['instagram']; ?>" target="_blank"><i class="fab fa-instagram"></i></a><?php } ?>
        <?php if (!empty($footer['youtube'])) { ?><a href="<?php echo $footer['youtube']; ?>" target="_blank"><i class="fab fa-youtube"></i></a><?php } ?>
      </div>
    </div>

    <!-- Services -->
    <div class="footer-col f2">
      <h3>Services</h3>
      <ul>
        <li><a href="services.php">Food Export</a></li>
        <li><a href="services.php">Manufacturing</a></li>
        <li><a href="services.php">Dehyderated</a></li>
        <li><a href="services.php">Logistics</a></li>
        <li><a href="services.php">Water Purification</a></li>
        <li><a href="terms-condition.php">Terms & Condition</a></li>
        <li><a href="privacy.php">Privacy Policy</a></li>
      </ul>
    </div>

    <!-- Quick Links -->
    <div class="footer-col f3">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="portfolio.php">Portfolio</a></li>
        <li><a href="blog.php">Blog</a></li>
        <li><a href="career.php">Career</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>

    <!-- Recent Blog Posts -->
    <div class="footer-col recent-post">
      <h3>Recent Blog Posts</h3>

      <?php while ($blog = mysqli_fetch_assoc($blogResult)) { ?>
        <div class="post">
          <img src="<?php echo htmlspecialchars($blog['image']); ?>" alt="Blog Image" width="100" height="70">
          <div>
            <a href="blog-details.php?id=<?php echo $blog['id']; ?>">
              <?php echo htmlspecialchars($blog['title']); ?>
            </a>
            <p>
              <i class="far fa-calendar-alt"></i>
              <?php echo date('d M, Y', strtotime($blog['created_at'])); ?>
            </p>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>

  <hr>

  <div class="footer-bottom">
    <p>© <?php echo date('Y'); ?> Emirates Foods and Cash and Carry. All Rights Reserved.</p>
  </div>
</footer>
<!-- ====== FOOTER SECTION END ====== -->

    <!-- ====== FOOTER SECTION END ====== -->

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