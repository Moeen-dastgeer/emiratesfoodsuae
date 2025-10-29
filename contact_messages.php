<?php
$conn = new mysqli("localhost", "root", "", "emirates");

// Fetch all messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC");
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
        <h4 class="fw-bold color mb-3">Contact Messages</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Received At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['subject'] ?></td>
                            <td><?= $row['message'] ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td>
                                <a href="delete_contact_message.php?id=<?= $row['id'] ?>" 
                                   onclick="return confirm('Are you sure you want to delete this message?')" 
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
