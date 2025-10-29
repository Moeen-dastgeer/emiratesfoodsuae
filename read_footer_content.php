<?php
$conn = new mysqli("localhost", "root", "", "emirates");

// Fetch the footer content (assuming only one row)
$result = $conn->query("SELECT * FROM footer_content LIMIT 1");
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Footer Content</h3>

    <div class="card p-4">
        <?php if($row = $result->fetch_assoc()): ?>
            <table class="table table-bordered text-center">
                <tr>
                    <th>Hotline Text</th>
                    <td><?= $row['hotline_text'] ?></td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td><?= $row['phone'] ?></td>
                </tr>
                <tr>
                    <th>Logo</th>
                    <td>
                        <img src="assets/images/<?= $row['logo'] ?>" width="120" height="80" style="object-fit:cover;">
                    </td>
                </tr>
                <tr>
                    <th>Facebook</th>
                    <td><?= $row['facebook'] ?></td>
                </tr>
                <tr>
                    <th>LinkedIn</th>
                    <td><?= $row['linkedin'] ?></td>
                </tr>
                <tr>
                    <th>Instagram</th>
                    <td><?= $row['instagram'] ?></td>
                </tr>
                <tr>
                    <th>YouTube</th>
                    <td><?= $row['youtube'] ?></td>
                </tr>
            </table>
            <a href="footer_content.php" class="btn btn-custom mt-3">Edit Footer Content</a>
        <?php else: ?>
            <p>No footer content found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'p_footer.php'; ?>
