<?php
$conn = new mysqli("localhost", "root", "", "emirates");

// Fetch the footer content (assuming only one row)
$result = $conn->query("SELECT * FROM footer_content LIMIT 1");
$footer = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hotline_text = $_POST['hotline_text'];
    $phone = $_POST['phone'];
    $facebook = $_POST['facebook'];
    $linkedin = $_POST['linkedin'];
    $instagram = $_POST['instagram'];
    $youtube = $_POST['youtube'];

    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $targetDir = "assets/images/"; 
        $fileName = time() . "_" . basename($_FILES['logo']['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetFile)) {
            $logoPath = $fileName;
        } else {
            $logoPath = $footer['logo']; // fallback
        }
    } else {
        $logoPath = $footer['logo'];
    }

    $conn->query("UPDATE footer_content SET 
        hotline_text='$hotline_text',
        phone='$phone',
        logo='$logoPath',
        facebook='$facebook',
        linkedin='$linkedin',
        instagram='$instagram',
        youtube='$youtube'
        WHERE id=".$footer['id']);

    header("Location: read_footer_content.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Footer Content</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label color">Hotline Text</label>
            <input type="text" name="hotline_text" class="form-control" value="<?= $footer['hotline_text'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= $footer['phone'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Logo</label><br>
            <img src="assets/images/<?= $footer['logo'] ?>" width="120" height="80" style="object-fit:cover; margin-bottom:10px;"><br>
            <input type="file" name="logo" class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
            <label class="form-label color">Facebook</label>
            <input type="text" name="facebook" class="form-control" value="<?= $footer['facebook'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label color">LinkedIn</label>
            <input type="text" name="linkedin" class="form-control" value="<?= $footer['linkedin'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label color">Instagram</label>
            <input type="text" name="instagram" class="form-control" value="<?= $footer['instagram'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label color">YouTube</label>
            <input type="text" name="youtube" class="form-control" value="<?= $footer['youtube'] ?>">
        </div>
        <button type="submit" class="btn btn-custom">Update Footer</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
