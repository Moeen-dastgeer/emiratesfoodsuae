<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM service_categories WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $conn->query("UPDATE service_categories SET name='$name' WHERE id=$id");
    header("Location: service_categories.php");
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Service Category</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Category Name</label>
            <input type="text" name="name" class="form-control" value="<?= $row['name'] ?>" required>
        </div>
        <button type="submit" class="btn btn-warning">Update Category</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
