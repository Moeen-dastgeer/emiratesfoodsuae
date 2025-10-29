
<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

$result = $conn->query("SELECT * FROM core_services WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $title = $_POST['service_title'];
  $icon = $_POST['service_icon'];
  $desc = $_POST['service_description'];
  $link = $_POST['service_link'];

  $conn->query("UPDATE core_services 
                SET service_title='$title', service_icon='$icon', service_description='$desc', service_link='$link'
                WHERE id=$id");
  header("Location: manage_core_services.php");
}
?>
<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
  <div class="card p-5">
    <h4 class="fw-bold text-dark mb-3">Edit Core Service</h4>
    <form method="POST">
      <div class="mb-3">
        <label>Service Title</label>
        <input type="text" name="service_title" value="<?= $row['service_title'] ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Service Icon</label>
        <input type="text" name="service_icon" value="<?= $row['service_icon'] ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Description</label>
        <textarea name="service_description" class="form-control" rows="3" required><?= $row['service_description'] ?></textarea>
      </div>
      <div class="mb-3">
        <label>Service Link</label>
        <input type="text" name="service_link" value="<?= $row['service_link'] ?>" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-custom">Update</button>
      <a href="manage_core_services.php" class="btn btn-danger">Cancel</a>
    </form>
  </div>
</div>

<?php include 'p_footer.php'; ?>
