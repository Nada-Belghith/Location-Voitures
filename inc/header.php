<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Go Speed</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="/assets/img/favicon.png" rel="icon">
  <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="/inc/css/bootstrap.min.css" rel="stylesheet">
  <link href="/inc/css/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="/inc/css/aos/aos.css" rel="stylesheet">
  <link href="/inc/css/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="/inc/css/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="/inc/css/main.css" rel="stylesheet">


  <!-- =======================================================
  * Template Name: Vlava
  * Template URL: https://bootstrapmade.com/vlava-free-bootstrap-one-page-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <img src="/assets/img/logo.svg" alt="" style="width: 100px; height: auto;">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <!-- Uncomment the line below if you also wish to use an image logo -->

        <h1 class="sitename">Go Speed</h1>
      </a>

    </div>


    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="http://locationvoitures/index.php?action=home" class="active"><i class="fa fa-home"></i>Home</a></li>

        <?php if (isset($_SESSION['user'])): ?>
          <!-- Affichage pour un utilisateur connecté -->
          <li><a href="http://locationvoitures/index.php?action=logout">Logout</a></li>
            <?php
            if ($_SESSION['role'] == 'admin') {
            echo '<a href="index.php?action=adminProfile" style="text-decoration: none; color: inherit;">
              <i class="bi bi-person-circle"></i> ' . htmlspecialchars($_SESSION['user']->name) . '
            </a>';
            } else {
            echo '<a href="index.php?action=userProfile" style="text-decoration: none; color: inherit;">
              <i class="bi bi-person-circle"></i> ' . htmlspecialchars($_SESSION['user']->name) . '
            </a>';
            }
            ?>
        <?php else: ?>
          <!-- Affichage pour un utilisateur non connecté -->
          <li><a href="http://locationvoitures/index.php?action=loginShow">Login</a></li>
          <li><a href="http://locationvoitures/index.php?action=signUpShow">Sign Up</a></li>
        <?php endif; ?>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>


    </div>
  </header>