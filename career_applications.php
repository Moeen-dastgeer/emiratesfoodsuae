<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$result = $conn->query("SELECT * FROM career_applications ORDER BY id DESC");
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<style>
:root { --accent: #9c5c1c; --white: #ffffff; }
.card { background: #fff; border-radius: 14px; box-shadow: 0 3px 10px rgba(0,0,0,0.2); padding: 25px; }
.table thead { background-color: var(--accent); color: var(--white); }
.btn-custom { background-color: var(--accent); color: #fff; border: none; transition: 0.3s; }
.btn-custom:hover { background-color: #b37429; }
.btn-danger { background-color: #b93232 !important; border: none; }
.btn-danger:hover { background-color: #992929 !important; }
.color { color:#9c5c1c; }
</style>

<div class="container-fluid mt-4">
    <div class="card">
        <h4 class="fw-bold color mb-3">Career Applications</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>CV File</th>
                        <th>Applied At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td>
                                <?php if($row['cv_file'] != ''): ?>
                                    <a href="<?= $row['cv_file'] ?>" target="_blank"><?= basename($row['cv_file']) ?></a>
                                <?php else: ?>
                                    No File
                                <?php endif; ?>
                            </td>
                            <td><?= $row['created_at'] ?></td>
                            <td>
                                <a href="delete_application.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this application?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'p_footer.php'; ?>
