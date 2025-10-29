<?php
$conn = new mysqli("localhost", "root", "", "emirates");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'];
    $count_value = $_POST['count_value'];

    $conn->query("INSERT INTO stats (title, count_value) VALUES ('$title','$count_value')");
    header("Location: stats.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Add New Stat</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Count Value</label>
            <input type="number" name="count_value" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-custom">Add Stat</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
