<?php
session_start();
// Cek apakah user sudah login sebagai admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
include '../config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link href="../assets/style.css" rel="stylesheet">
    <style>
        /* Supaya nyaman di HP, kita kasih jarak di bawah navbar */
        body { padding-top: 70px; background-color: #f8f9fa; }
        .card-dashboard { border: none; border-radius: 15px; transition: 0.3s; }
        .card-dashboard:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">
        <i class="bi bi-shield-lock-fill"></i> Admin Absensi
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="guru.php"><i class="bi bi-person-workspace"></i> Data Guru</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="siswa.php"><i class="bi bi-people-fill"></i> Data Siswa</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="riwayat.php"><i class="bi bi-clock-history"></i> Riwayat Absen</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-warning fw-bold" href="../logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">