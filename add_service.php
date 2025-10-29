<?php
$conn = new mysqli("localhost", "root", "", "emirates");

// Get all categories
$categories = $conn->query("SELECT * FROM service_categories");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = $_POST['category_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "assets/images/"; // upload directly here
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;

        // Move uploaded file to assets/images/
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = $targetFile;
        } else {
            $imagePath = "";
        }
    } else {
        $imagePath = "";
    }

    // Insert into DB
    $conn->query("INSERT INTO services (category_id, title, description, image) VALUES ('$category_id','$title','$description','$imagePath')");
    header("Location: s_services.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Add New Service</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label color">Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Select Category --</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label color">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label color">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label color">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-custom">Add Service</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
