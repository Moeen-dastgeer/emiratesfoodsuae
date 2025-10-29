<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog Detail</title>
<link rel="icon" type="image/png" href="assets/images/logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/footer.css" rel="stylesheet">
  <link href="assets/css/blog-detail.css" rel="stylesheet">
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
  $email = "info@example.com";
  $location_name = "Unknown Location";
  $location_link = "#";
  $facebook = "#";
  $youtube = "#";
  $linkedin = "#";
  $instagram = "#";
}
?>

<!-- Top Header -->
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

<!-- Navbar -->
<header>
  <div class="navwrap">
    <nav class="site-nav">
      <div class="brand">
        <a href="home.php"><img src="assets/images/logo.png" alt="logo" width="70"></a>
      </div>
      <ul class="navlinks">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="portfolio.php">Portfolio</a></li>
        <li><a href="blog.php">Blog</a></li>
        <li><a href="career.php">Careers</a></li>
      </ul>
      <a href="contact.php" class="cta button_effect">Contact <i class="fas fa-arrow-right"></i></a>
      <button class="hamburger" id="hamburger"><span class="bar"></span></button>
    </nav>
  </div>
<h2>Our Blog  Detail</h2>
</header>

<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Fetch blog details
$result = $conn->query("SELECT * FROM blogs WHERE id = $id");
$blog = $result->fetch_assoc();

// Handle comment submission
if (isset($_POST['submit_comment'])) {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $comment = $conn->real_escape_string($_POST['comment']);
  $blog_id = $id;

  if (!empty($name) && !empty($email) && !empty($comment)) {
    $insert = "INSERT INTO comments (blog_id, name, email, comment) 
               VALUES ('$blog_id', '$name', '$email', '$comment')";
    if ($conn->query($insert)) {
      echo "<script>alert('Comment posted successfully!');</script>";
    } else {
      echo "<script>alert('Failed to post comment. Try again.');</script>";
    }
  }
}
?>

<section class="py-5">
  <div class="container">
    <div class="row">

      <!-- Blog Content -->
      <div class="col-lg-8 col-md-12">
        <div class="blog-content">
          <img src="<?= $blog['image'] ?>" alt="<?= $blog['title'] ?>" class="img-fluid mb-3">

          <div class="blog-meta mb-2">
            <span><strong>Category:</strong> <?= $blog['category'] ?></span> ·
            <span><strong>Author:</strong> <?= $blog['author'] ?></span> ·
            <span><strong>Date:</strong> <?= date('d M Y', strtotime($blog['created_at'])) ?></span>
          </div>

          <h2 class="mt-3"><?= $blog['title'] ?></h2>
          <p><?= nl2br($blog['full_content']) ?></p>
        </div>

        <!-- Comment Form -->
        <div class="comment-box mt-5">
          <h5 class="mb-3">Leave a Comment</h5>
          <form method="POST" action="">
            <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Your Name" required></div>
            <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Your Email" required></div>
            <div class="mb-3"><textarea name="comment" class="form-control" rows="4" placeholder="Your Comment..." required></textarea></div>
            <button type="submit" name="submit_comment" class="btn color button_effect px-4">Post Comment</button>
          </form>
        </div>

        <!-- Display Comments -->
        <div class="mt-5">
          <h5 class="mb-3">Comments</h5>
          <?php
          $comments = $conn->query("SELECT * FROM comments WHERE blog_id = $id ORDER BY created_at DESC");
          if ($comments->num_rows > 0) {
            while ($c = $comments->fetch_assoc()) {
              echo "
              <div class='border p-3 mb-3 rounded'>
                <strong>{$c['name']}</strong> <small class='text-muted'>({$c['email']})</small><br>
                <p class='mb-1'>{$c['comment']}</p>
                <small class='text-muted'>Posted on ".date('d M Y h:i A', strtotime($c['created_at']))."</small>
              </div>";
            }
          } else {
            echo "<p>No comments yet. Be the first to comment!</p>";
          }
          ?>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4 col-md-12 mt-5 mt-lg-0">
        <div class="sidebar">
          <h5>Recent Posts</h5>
          <ul>
            <?php
            $recent = $conn->query("SELECT id, title FROM blogs ORDER BY created_at DESC LIMIT 5");
            while ($r = $recent->fetch_assoc()):
            ?>
              <li><a href="blog-detail.php?id=<?= $r['id'] ?>"><?= $r['title'] ?></a></li>
            <?php endwhile; ?>
          </ul>

          <h5 class="mt-5">Categories</h5>
          <ul>
            <?php
            $cats = $conn->query("SELECT DISTINCT category FROM blogs");
            while ($c = $cats->fetch_assoc()):
            ?>
              <li><a href="#"><?= $c['category'] ?></a></li>
            <?php endwhile; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<?php include 'footer.php'; ?>

<script>
  // Hamburger menu toggle
  const hamburger = document.getElementById("hamburger");
  const menu = document.querySelector(".navlinks");
  hamburger.addEventListener("click", () => {
    hamburger.classList.toggle("active");
    menu.classList.toggle("active");
  });
</script>

</body>
</html>
