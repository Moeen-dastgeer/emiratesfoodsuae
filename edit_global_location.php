<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM global_locations WHERE id='$id'");
$row = $result->fetch_assoc();
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $country = $_POST['country_name'];
  $icon = $_POST['icon_class'];
  $desc = $_POST['description'];

  $sql = "UPDATE global_locations SET 
          country_name='$country', 
          icon_class='$icon', 
          description='$desc' 
          WHERE id='$id'";
  if ($conn->query($sql)) {
    $message = "<div class='alert alert-success'>Location updated successfully!</div>";
  } else {
    $message = "<div class='alert alert-danger'>Error updating location.</div>";
  }
}
?>

<style>
:root {
  --accent: #9c5c1c;
  --dark: #0d1b25;
}

.card {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.2);
  padding: 25px;
}
.btn-custom {
  background-color: var(--accent);
  color: #fff;
  border: none;
}
.btn-custom:hover {
  background-color: #b37429;
}
</style>

<div class="">
  <div class="container-fluid">
    <div class="card col-md-6 mx-auto">
      <h4 class="mb-3 text-center fw-bold">Edit Global Location</h4>
      <?= $message ?>
      <form method="POST">
        <div class="mb-3">
          <label>Country Name</label>
          <input type="text" name="country_name" value="<?= $row['country_name'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Icon Class</label>
          <input type="text" name="icon_class" value="<?= $row['icon_class'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Description</label>
          <textarea name="description" class="form-control" rows="3" required><?= $row['description'] ?></textarea>
        </div>
        <button class="btn btn-custom w-100">Update Location</button>
        <a href="manage_global_locations.php" class="btn btn-secondary w-100 mt-2">Back</a>
      </form>
    </div>
  </div>
</div>

<?php include 'p_footer.php'; ?>
