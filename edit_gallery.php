<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

$result = $conn->query("SELECT * FROM gallery WHERE id=$id");
$gallery = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $link = $_POST['link'];
    $caption = $_POST['caption'];

    // Handle image update
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "assets/images/";
        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
        $imagePath = $targetFile;
    } else {
        $imagePath = $gallery['image'];
    }

    $conn->query("UPDATE gallery SET image='$imagePath', link='$link', caption='$caption' WHERE id=$id");
    header("Location: gallery.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Gallery Image</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label color">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <br>
            <img src="<?= $gallery['image'] ?>" width="120" style="object-fit:cover; border-radius:5px;">
        </div>

        <div class="mb-3">
            <label class="form-label color">Link</label>
            <input type="url" name="link" class="form-control" value="<?= $gallery['link'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Caption</label>
            <input type="text" name="caption" class="form-control" value="<?= $gallery['caption'] ?>" required>
        </div>

        <button type="submit" class="btn btn-warning">Update Image</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
