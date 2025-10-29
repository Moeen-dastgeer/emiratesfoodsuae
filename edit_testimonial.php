<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM client_testimonials WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['client_name'];
    $designation = $_POST['client_designation'];
    $image = $_POST['client_image'];
    $message = $_POST['client_message'];

    $conn->query("UPDATE client_testimonials SET client_name='$name', client_designation='$designation', client_image='$image', client_message='$message' WHERE id=$id");
    header("Location: testimonials.php");
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Testimonial</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Client Name</label>
            <input type="text" name="client_name" class="form-control" value="<?= $row['client_name'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Designation</label>
            <input type="text" name="client_designation" class="form-control" value="<?= $row['client_designation'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Client Image URL</label>
            <input type="text" name="client_image" class="form-control" value="<?= $row['client_image'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Message</label>
            <textarea name="client_message" class="form-control" required><?= $row['client_message'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning">Update Testimonial</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
