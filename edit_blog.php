<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

$result = $conn->query("SELECT * FROM blogs WHERE id=$id");
$blog = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'];
    $short_desc = $_POST['short_description'];
    $full_content = $_POST['full_content'];
    $category = $_POST['category'];
    $author = $_POST['author'];

    // Handle image update
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "assets/images/";
        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
        $imagePath = $targetFile;
    } else {
        $imagePath = $blog['image'];
    }

    $conn->query("UPDATE blogs SET title='$title', short_description='$short_desc', full_content='$full_content', image='$imagePath', category='$category', author='$author' WHERE id=$id");
    header("Location: blogs_read.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Blog</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label color">Title</label>
            <input type="text" name="title" class="form-control" value="<?= $blog['title'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Short Description</label>
            <textarea name="short_description" class="form-control" required><?= $blog['short_description'] ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label color">Full Content</label>
            <textarea name="full_content" class="form-control" rows="6" required><?= $blog['full_content'] ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label color">Category</label>
            <input type="text" name="category" class="form-control" value="<?= $blog['category'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Author</label>
            <input type="text" name="author" class="form-control" value="<?= $blog['author'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <br>
            <img src="<?= $blog['image'] ?>" width="120" style="object-fit:cover; border-radius:5px;">
        </div>

        <button type="submit" class="btn btn-warning">Update Blog</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
