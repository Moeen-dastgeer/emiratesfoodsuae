<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM job_openings WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $icon = $_POST['icon'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $conn->query("UPDATE job_openings SET icon='$icon', title='$title', description='$description' WHERE id=$id");
    header("Location: job_openings.php");
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Job Opening</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Font Awesome Icon Class</label>
            <input type="text" name="icon" class="form-control" value="<?= $row['icon'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Title</label>
            <input type="text" name="title" class="form-control" value="<?= $row['title'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Description</label>
            <textarea name="description" class="form-control" required><?= $row['description'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-custom">Update Job</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
