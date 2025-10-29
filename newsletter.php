<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$result = $conn->query("SELECT * FROM newsletter ORDER BY id DESC");
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<style>
:root { --accent: #9c5c1c; --white: #ffffff; }

.card { background: #fff; border-radius: 14px; box-shadow: 0 3px 10px rgba(0,0,0,0.2); padding: 25px; }
.table thead { background-color: var(--accent); color: var(--white); }
.btn-danger { background-color: #b93232 !important; border: none; transition: 0.3s; }
.btn-danger:hover { background-color: #992929 !important; }
.color{ color:#9c5c1c; }
</style>

<div class="container-fluid mt-4">
    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold color">Newsletter Subscribers</h4>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Subscribed At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['subscribed_at'] ?></td>
                            <td>
                                <a href="delete_newsletter.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this subscriber?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'p_footer.php'; ?>
