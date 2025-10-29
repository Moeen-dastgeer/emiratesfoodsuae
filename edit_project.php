<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Get project
$result = $conn->query("SELECT * FROM projects WHERE id=$id");
$project = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $details = $_POST['details'];

    $imagePath = $project['image'];

    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $targetDir = "assets/images/";
        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
            if(file_exists($project['image'])) unlink($project['image']); // delete old image
            $imagePath = $targetFile;
        }
    }

    $conn->query("UPDATE projects SET title='$title', description='$description', details='$details', image='$imagePath' WHERE id=$id");
    header("Location: projects.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Project</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label color">Title</label>
            <input type="text" name="title" class="form-control" value="<?= $project['title'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Description</label>
            <textarea name="description" class="form-control" required><?= $project['description'] ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label color">Details</label>
            <textarea name="details" class="form-control" required><?= $project['details'] ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label color">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <br>
            <?php if(!empty($project['image']) && file_exists($project['image'])): ?>
                <img src="<?= $project['image'] ?>" width="100" style="object-fit:cover;">
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-warning">Update Project</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
