<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Fetch current record
$res = $conn->query("SELECT * FROM contact_info WHERE id=$id");
$row = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = $_POST['address'];
    $map_link = $_POST['map_link'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $conn->query("UPDATE contact_info SET address='$address', map_link='$map_link', phone='$phone', email='$email' WHERE id=$id");
    header("Location: contact_info.php");
    exit;
}
?>

<?php include 'p_header.php'; ?>
<?php include 'p_sidebar.php'; ?>

<div class="container mt-5">
    <h3 class="color mb-4">Edit Contact Info</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label color">Address</label>
            <input type="text" name="address" class="form-control" value="<?= $row['address'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Map Link</label>
            <input type="url" name="map_link" class="form-control" value="<?= $row['map_link'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= $row['phone'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label color">Email</label>
            <input type="email" name="email" class="form-control" value="<?= $row['email'] ?>" required>
        </div>
        <button type="submit" class="btn btn-custom">Update Contact Info</button>
    </form>
</div>

<?php include 'p_footer.php'; ?>
