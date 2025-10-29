<?php
$conn = new mysqli("localhost", "root", "", "emirates");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_name = $_POST['client_name'];
    $location = $_POST['location'];
    $message = $_POST['message'];

    $conn->query("INSERT INTO testimonials (client_name, location, message, created_at) VALUES ('$client_name','$location','$message', NOW())");
    header("Location: about_testimonials.php");
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Add New Testimonial</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Client Name</label>
            <input type="text" name="client_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Location</label>
            <input type="text" name="location" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Message</label>
            <textarea name="message" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-custom">Add Testimonial</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
