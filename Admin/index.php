<?php
session_start();

// Jika belum login atau bukan admin
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php"); // kembali ke login
    exit;
}
?>



<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>SIAKAD | Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="../Assets/css/adminlte.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="sidebar-expand-lg sidebar-open bg-body-tertiary">
<div class="app-wrapper">

  <!-- HEADER -->
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#"><i class="bi bi-list"></i></a>
        </li>
        <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Home</a></li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
            <img src="../assets/img/akmal.jpg" class="user-image rounded-circle shadow">
            <span class="d-none d-md-inline">Admin</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
            <li class="user-header text-bg-primary">
              <img src="../assets/img/akmal.jpg" class="rounded-circle shadow">
              <p>Administrator</p>
            </li>
            <li class="user-footer">
              <a href="../logout.php" class="btn btn-danger btn-flat float-end">Logout</a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>

  <!-- SIDEBAR -->
  <aside class="app-sidebar bg-danger shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="index.php" class="brand-link">
        <span class="brand-text fw-light">SIAKAD</span>
      </a>
    </div>

    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column">
          <li class="nav-header">Menu Utama</li>
          <li class="nav-item">
            <a href="?p=mhs" class="nav-link"><i class="bi bi-people"></i> <p>Mahasiswa</p></a>
          </li>
          <li class="nav-item">
            <a href="?p=dosen" class="nav-link"><i class="bi bi-person"></i> <p>Dosen</p></a>
          </li>
          <li class="nav-item">
            <a href="?p=gantipw" class="nav-link"><i class="bi bi-key"></i> <p>Ganti Password</p></a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- MAIN CONTENT (INI YANG TADI HILANG) -->
  <div class="app-main">
    <main class="app-content">
      <div class="container-fluid">
        <?php include "route.php"; ?>
      </div>
    </main>
  </div>

  <!-- FOOTER -->
  <footer class="app-footer">
    <strong>Copyright &copy; 2025 NGSA</strong>
  </footer>

</div>

<script src="../Assets/js/adminlte.js"></script>
</body>
</html>
