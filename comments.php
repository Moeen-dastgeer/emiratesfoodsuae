<?php
$conn = new mysqli("localhost", "root", "", "emirates");

// Fetch all comments
$result = $conn->query("
    SELECT c.*, b.title as blog_title 
    FROM comments c
    LEFT JOIN blogs b ON c.blog_id = b.id
    ORDER BY c.id DESC
");
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<style>
:root { --accent: #9c5c1c; --white: #ffffff; }
.card { background: #fff; border-radius: 14px; box-shadow: 0 3px 10px rgba(0,0,0,0.2); padding: 25px; }
.table thead { background-color: var(--accent); color: var(--white); }
.btn-danger { background-color: #b93232 !important; border: none; }
.btn-danger:hover { background-color: #992929 !important; }
.color { color:#9c5c1c; }
</style>

<div class="container-fluid mt-4">
    <div class="card">
        <h4 class="fw-bold color mb-3">Blog Comments</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Blog Title</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Comment</th>
                        <th>Posted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['blog_title'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['comment'] ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td>
                                <a href="delete_comment.php?id=<?= $row['id'] ?>" 
                                   onclick="return confirm('Are you sure you want to delete this comment?')" 
                                   class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'p_footer.php'; ?>
