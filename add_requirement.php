<?php
$conn = new mysqli("localhost", "root", "", "emirates");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $requirement_text = $_POST['requirement_text'];
    $conn->query("INSERT INTO job_requirements (requirement_text) VALUES ('$requirement_text')");
    header("Location: job_requirements.php");
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Add New Job Requirement</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Requirement Text</label>
            <textarea name="requirement_text" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-custom">Add Requirement</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
