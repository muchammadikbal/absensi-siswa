<?php
session_start();
// Cek apakah user adalah Guru
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'guru') {
    header("Location: ../index.php");
    exit;
}
include '../config.php';

// Ambil data guru yang sedang login (Refresh data setiap pindah halaman)
$id_guru = $_SESSION['user_id'];
$query_guru = mysqli_query($conn, "SELECT * FROM gurus WHERE id = '$id_guru'");
$data_guru = mysqli_fetch_assoc($query_guru);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guru - Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link href="../assets/style.css" rel="stylesheet">
    <style>
        body { padding-top: 80px; } 
        /* Kita pake class CSS dari style.css, tapi khusus navbar guru warnanya beda */
        .navbar-fresh {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-fresh fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">
        <i class="bi bi-mortarboard-fill me-2"></i>Panel Guru
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link text-white" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white fw-bold" href="absensi.php">
            <i class="bi bi-qr-code-scan"></i> Scan Absen
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="riwayat.php">Riwayat</a>
        </li>
        
        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
            <div class="dropdown">
                <a class="btn btn-outline-light dropdown-toggle rounded-pill px-3" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i> <?= substr($data_guru['nama_guru'], 0, 10) ?>...
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item" href="profil.php"><i class="bi bi-gear me-2"></i>Edit Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </li>

      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">