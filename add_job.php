<?php
$conn = new mysqli("localhost", "root", "", "emirates");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $icon = $_POST['icon'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $conn->query("INSERT INTO job_openings (icon, title, description) VALUES ('$icon','$title','$description')");
    header("Location: job_openings.php");
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Add New Job Opening</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Font Awesome Icon Class</label>
            <input type="text" name="icon" class="form-control" placeholder="fa-solid fa-gears" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-custom">Add Job</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
