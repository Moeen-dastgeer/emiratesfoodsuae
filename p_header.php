<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
  header("Location: login.php");
  exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  .navbar-nav .fa-user,
  .navbar-nav .fa-caret-down {
    color: #9c5c1c !important;
  }
 .navbar-nav .nav-link .d-none.d-sm-inline {
    color: #9c5c1c !important;
  }
</style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

<nav class="main-header navbar navbar-expand navbar-light bg-white border-bottom shadow-sm">
  <div class="container-fluid">
    <!-- Sidebar toggle button -->
    <a class="nav-link d-inline-block" data-widget="pushmenu" href="#" role="button">
      <i class="fas fa-bars"></i>
    </a>

    <!-- Brand -->
    <a href="admin_panel.php" class="navbar-brand d-flex align-items-center ms-2">
      <img src="assets/images/logo.png" alt="logo" width="9%"> &nbsp;&nbsp;
      <span class="fw-bold">Emirates Foods and Cash and Carry Admin</span>
    </a>

    <!-- Right navbar links -->
    <ul class="navbar-nav ms-auto">
      <!-- Optional: Notifications -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-bs-toggle="dropdown" href="#" role="button">
          <i class="far fa-user"></i>
          <span class="d-none d-sm-inline ms-1">Admin</span>
          <i class="fas fa-caret-down ms-1"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a href="admin_users_read.php" class="dropdown-item"><i class="fas fa-user-cog me-2"></i> Manage Account</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a href="logout.php" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
<!-- Content -->







