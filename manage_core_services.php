

<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$result = $conn->query("SELECT * FROM core_services");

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
  color:black !important;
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
        <h4 class="fw-bold color">Manage Core Services</h4>
        <a href="add_core_service.php" class="btn btn-custom">Add New Service</a>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead>
            <tr>
              <th class="back">ID</th>
              <th class="back">Service Title</th>
              <th class="back">Service Icon</th>
              <th class="back">Description</th>
              <th class="back">Service Link</th>
              <th class="back">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['service_title'] ?></td>
                <td><i class="<?= $row['service_icon'] ?>"></i> <?= $row['service_icon'] ?></td>
                <td><?= $row['service_description'] ?></td>
                <td><?= $row['service_link'] ?></td>
                <td>
                  <a href="edit_core_service.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><br><br>
                  <a href="delete_core_service.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this record?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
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
