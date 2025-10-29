<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $country = $_POST['country_name'];
  $icon = $_POST['icon_class'];
  $desc = $_POST['description'];

  $sql = "INSERT INTO global_locations (country_name, icon_class, description)
          VALUES ('$country', '$icon', '$desc')";
  if ($conn->query($sql)) {
    $message = "<div class='alert alert-success'>New location added successfully!</div>";
  } else {
    $message = "<div class='alert alert-danger'>Error adding location.</div>";
  }
}
?>

<style>
:root {
  --accent: #9c5c1c;
  --dark: #0d1b25;
  --white: #ffffff;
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
.color{
    color:#9c5c1c !important;
}
</style>

<div class="">
  <div class="container-fluid">
    <div class="card col-md-6 mx-auto">
      <h4 class="mb-3 text-center fw-bold color">Add New Global Location</h4>
      <?= $message ?>
      <form method="POST">
        <div class="mb-3">
          <label class="color">Country Name</label>
          <input type="text" name="country_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="color">Icon Class</label>
          <input type="text" name="icon_class" class="form-control" required>
          <small>Example: <code>fas fa-flag</code></small>
        </div>
        <div class="mb-3">
          <label class="color">Description</label>
          <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>
        <button class="btn btn-custom w-100">Add Location</button>
        <a href="manage_global_locations.php" class="btn btn-secondary w-100 mt-2">Back</a>
      </form>
    </div>
  </div>
</div>

<?php include 'p_footer.php'; ?>
