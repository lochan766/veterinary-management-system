<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shakshyam Vet & Pet Care</title>

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- ✅ Your Combined CSS (Public + Admin) -->
  <link rel="stylesheet" href="../assets/css/app.css">
</head>

<body class="public-body">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
      <i class="bi bi-heart-pulse-fill text-warning"></i>
      <span>Shakshyam Vet</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-door me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php"><i class="bi bi-person-badge me-1"></i>About</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php"><i class="bi bi-bag-heart me-1"></i>Services</a></li>
        <li class="nav-item"><a class="nav-link" href="blog.php"><i class="bi bi-journal-text me-1"></i>Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="appointment.php"><i class="bi bi-calendar2-check me-1"></i>Appointment</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php"><i class="bi bi-geo-alt me-1"></i>Contact</a></li>

        <!-- ✅ CTA Button -->
        <li class="nav-item ms-lg-2">
          <a class="btn btn-brand btn-sm px-3" href="appointment.php">
            <i class="bi bi-lightning-charge-fill me-1"></i>Book Now
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">