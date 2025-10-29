<?php
$conn = new mysqli("localhost", "root", "", "emirates");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'];
    $short_desc = $_POST['short_description'];
    $full_content = $_POST['full_content'];
    $category = $_POST['category'];
    $author = $_POST['author'];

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

    $conn->query("INSERT INTO blogs (title, short_description, full_content, image, category, author, created_at) VALUES ('$title','$short_desc','$full_content','$imagePath','$category','$author', NOW())");
    header("Location: blogs_read.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Add New Blog</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label color">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Short Description</label>
            <textarea name="short_description" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label color">Full Content</label>
            <textarea name="full_content" class="form-control" rows="6" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label color">Category</label>
            <input type="text" name="category" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Author</label>
            <input type="text" name="author" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-custom">Add Blog</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
