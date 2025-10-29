<!-- ===== CTA SECTION ===== -->
<section class="Get-in-touch">
  <h2>Ready to Work With Us?</h2>
  <p>Partner with Emirates Foods for premium quality and global trust.</p>
  <a class="button_effect" href="contact.php">Get in Touch</a>
</section>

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
