<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM partners WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];

    // Handle new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "assets/images/partners/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // Delete old image
            if (file_exists($row['image'])) unlink($row['image']);
            $imagePath = $targetFile;
        } else {
            $imagePath = $row['image'];
        }
    } else {
        $imagePath = $row['image'];
    }

    $conn->query("UPDATE partners SET name='$name', image='$imagePath' WHERE id=$id");
    header("Location: partners.php");
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Partner</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label color">Partner Name</label>
            <input type="text" name="name" class="form-control" value="<?= $row['name'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Partner Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <br>
            <img src="<?= $row['image'] ?>" width="100" style="object-fit:cover;">
        </div>
        <button type="submit" class="btn btn-warning">Update Partner</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
