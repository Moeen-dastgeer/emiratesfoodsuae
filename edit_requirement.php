<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM job_requirements WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $requirement_text = $_POST['requirement_text'];
    $conn->query("UPDATE job_requirements SET requirement_text='$requirement_text' WHERE id=$id");
    header("Location: job_requirements.php");
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Job Requirement</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Requirement Text</label>
            <textarea name="requirement_text" class="form-control" required><?= $row['requirement_text'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-custom">Update Requirement</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
