<?php
session_start();
$conn = new mysqli("localhost", "root", "", "emirates");
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $username = $_SESSION['username'];

    $query = "SELECT * FROM admin_users WHERE username='$username' LIMIT 1";
    $result = $conn->query($query);
    $user = $result->fetch_assoc();

    if (password_verify($old_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            $hashed = password_hash($new_password, PASSWORD_BCRYPT);
            $update = "UPDATE admin_users SET password='$hashed' WHERE username='$username'";
            if ($conn->query($update)) {
                $message = "<div class='alert alert-success text-center'>✅ Password updated successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger text-center'>❌ Error updating password.</div>";
            }
        } else {
            $message = "<div class='alert alert-warning text-center'>⚠️ New passwords do not match!</div>";
        }
    } else {
        $message = "<div class='alert alert-danger text-center'>❌ Old password is incorrect!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password | Admin Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root {
  --gold-dark: #9c5c1c;
  --gold-light: #f3e58d;
  --dark: #0d1b25;
  --white: #ffffff;
}

/* Body Background */
body {
  background: linear-gradient(135deg, var(--dark), var(--gold-dark));
  font-family: 'Poppins', sans-serif;
  color: var(--dark);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Card */
.card {
  border: none;
  border-radius: 20px;
  background-color: var(--white);
  box-shadow: 0 5px 20px rgba(0,0,0,0.15);
  padding: 30px;
}

/* Heading */
h4 {
  color: var(--gold-dark);
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* Labels */
label {
  color: var(--dark);
  font-weight: 600;
}

/* Input fields */
.form-control {
  border: 2px solid var(--gold-dark);
  border-radius: 10px;
  padding: 10px;
}
.form-control:focus {
  border-color: var(--gold-light);
  box-shadow: 0 0 8px rgba(156,92,28,0.4);
}

/* Buttons */
.btn-primary {
  background: var(--gold-dark);
  border: none;
  font-weight: 600;
  border-radius: 10px;
}
.btn-primary:hover {
  background: var(--gold-light);
  color: var(--dark);
}

.btn-secondary {
  background: var(--dark);
  border: none;
  font-weight: 600;
  border-radius: 10px;
}
.btn-secondary:hover {
  background: var(--gold-dark);
}

/* Alerts */
.alert {
  border-radius: 10px;
  font-weight: 500;
}
</style>
</head>
<body>

<div class="container">
  <div class="col-md-5 mx-auto">
    <div class="card text-center">
      <h4 class="mb-4">Change Password</h4>
      <?= $message ?>
      <form method="POST">
        <div class="mb-3 text-start">
          <label>Old Password</label>
          <input type="password" name="old_password" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
          <label>New Password</label>
          <input type="password" name="new_password" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
          <label>Confirm New Password</label>
          <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Update Password</button>
        <a href="admin_panel.php" class="btn btn-secondary w-100 mt-3">Back</a>
      </form>
    </div>
  </div>
</div>

</body>
</html>
