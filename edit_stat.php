<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Get stat
$result = $conn->query("SELECT * FROM stats WHERE id=$id");
$stat = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'];
    $count_value = $_POST['count_value'];

    $conn->query("UPDATE stats SET title='$title', count_value='$count_value' WHERE id=$id");
    header("Location: stats.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Stat</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Title</label>
            <input type="text" name="title" class="form-control" value="<?= $stat['title'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Count Value</label>
            <input type="number" name="count_value" class="form-control" value="<?= $stat['count_value'] ?>" required>
        </div>

        <button type="submit" class="btn btn-warning">Update Stat</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
