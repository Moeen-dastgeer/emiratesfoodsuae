<?php
$conn = new mysqli("localhost", "root", "", "emirates");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $details = $_POST['details'];

    // Handle image upload
    $imagePath = '';
    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $targetDir = "assets/images/";
        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
            $imagePath = $targetFile;
        }
    }

    $conn->query("INSERT INTO projects (title, description, image, details) VALUES ('$title','$description','$imagePath','$details')");
    header("Location: projects.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Add New Project</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label color">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label color">Details</label>
            <textarea name="details" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label color">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-custom">Add Project</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
