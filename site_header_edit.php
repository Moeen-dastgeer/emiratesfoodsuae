<?php
include 'p_header.php';
include 'p_sidebar.php';
$conn = new mysqli("localhost", "root", "", "emirates");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM site_header WHERE id=$id");
$data = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = $_POST['email'];
  $location_name = $_POST['location_name'];
  $location_link = $_POST['location_link'];
  $facebook = $_POST['facebook_link'];
  $youtube = $_POST['youtube_link'];
  $linkedin = $_POST['linkedin_link'];
  $instagram = $_POST['instagram_link'];

  $update = "UPDATE site_header SET 
    email='$email',
    location_name='$location_name',
    location_link='$location_link',
    facebook_link='$facebook',
    youtube_link='$youtube',
    linkedin_link='$linkedin',
    instagram_link='$instagram'
    WHERE id=$id";

  if ($conn->query($update)) {
    echo "<script>alert('Record updated successfully!'); window.location='site_header_read.php';</script>";
  } else {
    echo "<script>alert('Error updating record.');</script>";
  }
}
?>

<style>
:root {
  --accent: #9c5c1c;
  --accent-light: #f3e58d;
}
.btn-custom {
  background-color: var(--accent);
  color: #fff;
  border: none;
}
.btn-custom:hover {
  background-color: #b37429;
}
.card {
  border-radius: 16px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.08);
}
.color{
  color:#9c5c1c !important;
}
</style>

<div class="">
  <div class="container py-5">
    <div class="col-md-8 mx-auto">
      <div class="card p-4">
        <h4 class="mb-4 text-center fw-bold text-dark color">Edit Site Header</h4>

        <form method="POST">
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="color">Email</label>
              <input type="email" name="email" value="<?= $data['email'] ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="color">Location Name</label>
              <input type="text" name="location_name" value="<?= $data['location_name'] ?>" class="form-control" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="color">Location Link</label>
            <input type="text" name="location_link" value="<?= $data['location_link'] ?>" class="form-control">
          </div>

          <div class="mb-3">
            <label class="color">Facebook Link</label>
            <input type="text" name="facebook_link" value="<?= $data['facebook_link'] ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="color">YouTube Link</label>
            <input type="text" name="youtube_link" value="<?= $data['youtube_link'] ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="color">LinkedIn Link</label>
            <input type="text" name="linkedin_link" value="<?= $data['linkedin_link'] ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="color">Instagram Link</label>
            <input type="text" name="instagram_link" value="<?= $data['instagram_link'] ?>" class="form-control">
          </div>

          <button type="submit" class="btn btn-custom w-100">Update Record</button>
          <a href="site_header_read.php" class="btn btn-secondary w-100 mt-2">Back</a>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'p_footer.php'; ?>
