<?php
$conn = new mysqli("localhost", "root", "", "emirates");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $conn->query("INSERT INTO service_categories (name) VALUES ('$name')");
    header("Location: service_categories.php");
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Add New Service Category</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Category Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-custom">Add Category</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
