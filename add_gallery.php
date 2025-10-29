<?php
$conn = new mysqli("localhost", "root", "", "emirates");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $link = $_POST['link'];
    $caption = $_POST['caption'];

    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "assets/images/";
        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;

        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
        $imagePath = $targetFile;
    } else {
        $imagePath = "";
    }

    $conn->query("INSERT INTO gallery (image, link, caption) VALUES ('$imagePath', '$link', '$caption')");
    header("Location: gallery.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Add New Gallery Image</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label color">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Link</label>
            <input type="url" name="link" class="form-control" placeholder="https://..." required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Caption</label>
            <input type="text" name="caption" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-custom">Add Image</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
