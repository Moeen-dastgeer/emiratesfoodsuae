<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$result = $conn->query("SELECT * FROM client_testimonials");
?>
<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<style>
:root {
  --accent: #9c5c1c;
  --accent-light: #f3e58d;
  --dark: #0d1b25;
  --white: #ffffff;
}

.back {
  /* background: linear-gradient(to bottom right, #0d1b25, #9c5c1c); */
  min-height: 100vh;
  padding: 40px;
  color: black !important;
}

.card {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.2);
  padding: 25px;
}

.table thead {
  background-color: var(--accent);
  color: var(--white);
}

.btn-custom {
  background-color: var(--accent);
  color: #fff;
  border: none;
  transition: 0.3s;
}
.btn-custom:hover {
  background-color: #b37429;
}

.btn-warning {
  background-color: #f3e58d !important;
  color: #000 !important;
  border: none;
}
.btn-warning:hover {
  background-color: #e0cf73 !important;
}

.btn-danger {
  background-color: #b93232 !important;
  border: none;
}
.btn-danger:hover {
  background-color: #992929 !important;
}

.color{
    color:#9c5c1c;
}
</style>

<div class="">
  <div class="container-fluid">
    <div class="card">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold color">Manage Client Testimonials</h4>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead>
            <tr>
              <th class="back">ID</th>
              <th class="back">Client Name</th>
              <th class="back">Designation</th>
              <th class="back">Image</th>
              <th class="back">Message</th>
              <th class="back">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['client_name'] ?></td>
                <td><?= $row['client_designation'] ?></td>
                <td><img src="<?= $row['client_image'] ?>" width="50" height="50" style="border-radius:50%;"></td>
                <td><?= $row['client_message'] ?></td>
                <td>
                  <a href="edit_testimonial.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><br><br>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'p_footer.php'; ?>
