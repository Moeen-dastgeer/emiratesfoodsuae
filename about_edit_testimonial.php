<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM testimonials WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_name = $_POST['client_name'];
    $location = $_POST['location'];
    $message = $_POST['message'];

    $conn->query("UPDATE testimonials SET client_name='$client_name', location='$location', message='$message' WHERE id=$id");
    header("Location: about_testimonials.php");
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
            <label class="form-label color">Location</label>
            <input type="text" name="location" class="form-control" value="<?= $row['location'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Message</label>
            <textarea name="message" class="form-control" required><?= $row['message'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning">Update Testimonial</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
