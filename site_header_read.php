<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>
<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$result = $conn->query("SELECT * FROM site_header");
?>

<style>
:root {
  --accent: #9c5c1c;
  --accent-light: #f3e58d;
  --dark: #0d1b25;
  --white: #ffffff;
}
*{
    margin: 0;
    padding: 0;
}
.table thead {
  background-color: var(--accent);
  color: var(--white);
}
.btn-custom {
  background-color: var(--accent);
  color: #fff;
  border: none;
}
.btn-custom:hover {
  background-color: #b37429;
}
a {
  text-decoration: none;
}
.card {
  border-radius: 14px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.08);
}
.color-head{

  /* background: linear-gradient(to bottom right, #0d1b25, #9c5c1c); */
  min-height: 100vh;
  padding: 40px;
  color:black !important;
}

</style>

<div class="">
  <div class="container-fluid px-4 py-4">
    <div class="card p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 text-dark fw-bold">Manage Site Header</h4>
        <a href="admin_panel.php" class="btn btn-custom">Back to Dashboard</a>
      </div>

      <table class="table table-bordered table-hover align-middle">
        <thead>
          <tr class="text-center">
            <th class="color-head">ID</th>
            <th class="color-head">Email</th>
            <th class="color-head">Location Name</th>
            <th class="color-head">Location Link</th>
            <th class="color-head">Facebook</th>
            <th class="color-head">YouTube</th>
            <th class="color-head">LinkedIn</th>
            <th class="color-head">Instagram</th>
            <th class="color-head">Edit</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= $row['email'] ?></td>
              <td><?= $row['location_name'] ?></td>
              <td><a href="<?= $row['location_link'] ?>" target="_blank">View</a></td>
              <td><a href="<?= $row['facebook_link'] ?>" target="_blank">FB</a></td>
              <td><a href="<?= $row['youtube_link'] ?>" target="_blank">YT</a></td>
              <td><a href="<?= $row['linkedin_link'] ?>" target="_blank">IN</a></td>
              <td><a href="<?= $row['instagram_link'] ?>" target="_blank">IG</a></td>
              <td class="text-center">
                <a href="site_header_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'p_footer.php'; ?>
