<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$result = $conn->query("SELECT s.*, c.name as category_name 
                        FROM services s 
                        LEFT JOIN service_categories c 
                        ON s.category_id = c.id 
                        ORDER BY s.id ASC");
?>
<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<style>
:root {
  --accent: #9c5c1c;
  --accent-light: #f3e58d;
  --white: #ffffff;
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

<div class="container-fluid mt-4">
    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold color">Manage Services</h4>
            <a href="add_service.php" class="btn btn-custom">Add New Service</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['category_name'] ?></td>
                            <td><?= $row['title'] ?></td>
                            <td><?= $row['description'] ?></td>
                            <td>
                                <img src="assets/images/<?= $row['image'] ?>" width="80" height="50" style="object-fit:cover;">
                            </td>
                            <td>
                                <a href="edit_service.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <br><br>
                                <a href="delete_service.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this service?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'p_footer.php'; ?>
