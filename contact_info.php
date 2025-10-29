<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$result = $conn->query("SELECT * FROM contact_info ORDER BY id ASC");
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<style>
:root { --accent: #9c5c1c; --white: #ffffff; }
.card { background: #fff; border-radius: 14px; box-shadow: 0 3px 10px rgba(0,0,0,0.2); padding: 25px; }
.table thead { background-color: var(--accent); color: var(--white); }
.btn-custom { background-color: var(--accent); color: #fff; border: none; transition: 0.3s; }
.btn-custom:hover { background-color: #b37429; }
.btn-warning { background-color: #f3e58d !important; color: #000 !important; border: none; }
.btn-warning:hover { background-color: #e0cf73 !important; }
.color { color:#9c5c1c; }
</style>

<div class="container-fluid mt-4">
    <div class="card">
        <h4 class="fw-bold color mb-3">Contact Info</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Address</th>
                        <th>Map Link</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['address'] ?></td>
                            <td><a href="<?= $row['map_link'] ?>" target="_blank">View Map</a></td>
                            <td><?= $row['phone'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td>
                                <a href="edit_contact.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'p_footer.php'; ?>
