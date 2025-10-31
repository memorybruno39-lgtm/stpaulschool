<?php
if(!isset($page_title)) $page_title = "St Paul's S.S. Bukinda";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title) ?></title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Animate.css for animations -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/style.css">

  <style>
    /* Top bar */
    .top-bar {
      background-color: #6d4c41;
      color: white;
      font-size: 0.9rem;
      padding: 0.3rem 0;
    }
    .top-bar a {
      color: #fff;
      text-decoration: none;
      margin-left: 0.5rem;
    }
    .top-bar a:hover {
      color: #c8e6c9;
    }

    /* Navbar */
    .navbar {
      background-color: #2e7d32;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }
    .navbar-brand strong {
      font-size: 1.3rem;
      line-height: 1.2;
    }
    .navbar-brand small {
      display: block;
      font-size: 0.75rem;
      opacity: 0.85;
    }
    .nav-link {
      position: relative;
      transition: all 0.3s ease;
      font-weight: 500;
      color: #fff !important;
    }
    .nav-link::after {
      content: '';
      display: block;
      height: 3px;
      width: 0;
      background: #c8e6c9;
      transition: width 0.3s;
      position: absolute;
      bottom: 0;
      left: 0;
    }
    .nav-link:hover::after, .nav-link.active::after {
      width: 100%;
    }

    /* Page title banner */
    .page-title-banner {
      background-color: #6d4c41;
      padding: 2rem 0;
      text-align: center;
      color: white;
      font-weight: 600;
      font-size: 2rem;
      letter-spacing: 1px;
      box-shadow: inset 0 -4px 8px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<!-- Top contact bar -->
<div class="top-bar">
  <div class="container d-flex justify-content-between align-items-center">
    <div>
      <i class="bi bi-geo-alt-fill"></i> Kabale, Uganda
      &nbsp; | &nbsp;
      <i class="bi bi-envelope-fill"></i> info@stpaulsbukinda.ac.ug
      &nbsp; | &nbsp;
      <i class="bi bi-telephone-fill"></i> +256 700 000 000
    </div>
    <div>
      <a href="#" target="_blank"><i class="bi bi-facebook"></i></a>
      <a href="#" target="_blank"><i class="bi bi-instagram"></i></a>
      <a href="#" target="_blank"><i class="bi bi-twitter"></i></a>
      <a href="#" target="_blank"><i class="bi bi-tiktok"></i></a>
    </div>
  </div>
</div>

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <div class="logo-placeholder rounded-circle" style="width:50px; height:50px; background-color:white;"></div>
      <div>
        <strong>St Paul's S.S. Bukinda</strong>
        <small>"The Summit"</small>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <?php
        $nav_items = [
  "Home"=>"index.php",
  "About"=>"about.php",
  "Admissions"=>"admissions.php",
  "Academics"=>"academics.php",
  "Student Life"=>"student-life.php",
  "Staff"=>"staff.php",
  "News"=>"events.php",
  "Gallery"=>"gallery.php",
  "Downloads"=>"downloads.php",
  "Alumni"=>"alumni.php",  // <-- Added Alumni
  "Contact"=>"contact.php"
];

        foreach($nav_items as $name=>$link){
          $active = basename($_SERVER['PHP_SELF'])==$link ? "active" : "";
          echo "<li class='nav-item'><a class='nav-link $active' href='$link'>$name</a></li>";
        }
        ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Page Title Banner -->
<div class="page-title-banner">
  <?= htmlspecialchars($page_title) ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
