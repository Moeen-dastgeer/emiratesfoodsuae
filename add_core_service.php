

<?php
$conn = new mysqli("localhost", "root", "", "emirates");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $title = $_POST['service_title'];
  $icon = $_POST['service_icon'];
  $desc = $_POST['service_description'];
  $link = $_POST['service_link'];

  $conn->query("INSERT INTO core_services (service_title, service_icon, service_description, service_link)
                VALUES ('$title', '$icon', '$desc', '$link')");
  header("Location: manage_core_services.php");
}
?>
<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>
<div class="container mt-5">
  <div class="card p-5">
    <h4 class="fw-bold text-dark mb-3">Add New Core Service</h4>
    <form method="POST">
      <div class="mb-3">
        <label>Service Title</label>
        <input type="text" name="service_title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Service Icon (Font Awesome class)</label>
        <input type="text" name="service_icon" class="form-control" required placeholder="e.g. fas fa-water">
      </div>
      <div class="mb-3">
        <label>Description</label>
        <textarea name="service_description" class="form-control" rows="3" required></textarea>
      </div>
      <div class="mb-3">
        <label>Service Link</label>
        <input type="text" name="service_link" class="form-control" required placeholder="e.g. services.php#water">
      </div>
      <button type="submit" class="btn btn-custom">Add Service</button>
      <a href="manage_core_services.php" class="btn btn-danger">Cancel</a>
    </form>
  </div>
</div>

<?php include 'p_footer.php'; ?>
