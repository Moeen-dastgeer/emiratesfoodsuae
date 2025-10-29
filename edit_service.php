<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Get service
$result = $conn->query("SELECT * FROM services WHERE id=$id");
$service = $result->fetch_assoc();

// Get categories
$categories = $conn->query("SELECT * FROM service_categories");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = $_POST['category_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    // $targetDir = "assets/images/";
    // Handle image upload
    if (isset($_FILES['image'])) 
    {
        // $targetDir = "assets/images/"; // upload directly here
        // if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'],"assets/images/".$targetFile)) {
                    unlink($service['image']); // delete old image
                    $imagePath = $targetFile; 
                }
    } else {
        $imagePath = $service['image'];
    }

    $conn->query("UPDATE services SET category_id='$category_id', title='$title', description='$description', image='$imagePath' WHERE id=$id");
    header("Location: s_services.php");
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Service</h3>
    <form action="edit_service.php?id=<?php echo $service['id']; ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label color">Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Select Category --</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id']==$service['category_id']?'selected':'' ?>>
                        <?= $cat['name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label color">Title</label>
            <input type="text" name="title" class="form-control" value="<?= $service['title'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Description</label>
            <textarea name="description" class="form-control" required><?= $service['description'] ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label color">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <br>
            <img src="<?= $service['image'] ?>" width="100" style="object-fit:cover;">
        </div>
        <button type="submit" class="btn btn-warning">Update Service</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
