<?php
if(session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Complaint Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <style>
    body { padding-top:70px; }
    .nav-brand { font-weight:700; }
    /* White navbar */
.cl {
    background-color: white !important;
}

/* Black text for ALL links and brand */
.navbar .nav-link,
.navbar-brand {
    color: black !important;
    font-weight: 600;
}
/* 
/* Black hamburger icon */
.custom-toggler .navbar-toggler-icon {
    background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='black' stroke-width='3' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E") !important;
}

/* Black border around hamburger */
.custom-toggler {
    border-color: black !important;
    background-color:black !important;
}

/* Force black hamburger icon */
.navbar-toggler.custom-toggler .navbar-toggler-icon {
    background-image: none !important;
}

.navbar-toggler.custom-toggler .navbar-toggler-icon::before {
    content: "";
    display: block;
    width: 25px;
    height: 2px;
    background-color: black;
    box-shadow: 0 7px 0 0 black, 0 14px 0 0 black;
} */
/* White hamburger icon */
.custom-toggler .navbar-toggler-icon {
    background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='white' stroke-width='3' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E") !important;
}

/* White border for hamburger */
.custom-toggler {
    border-color: white !important;
    background-color: transparent !important;
}


  </style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




</head>
<body>
<!-- <nav class="navbar navbar-expand-lg cl fixed-top"> -->
  <nav class="navbar navbar-expand-lg cl fixed-top">

  <a class="navbar-brand nav-brand cp " href="#index.php">ComplaintPortal</a>
  <!-- <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navBar" aria-controls="navBar" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button> -->
  <button class="navbar-toggler custom-toggler" type="button" 
        data-toggle="collapse" data-target="#navBar" aria-controls="navBar" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
</button>

  <div class="collapse navbar-collapse" id="navBar">
    <ul class="navbar-nav mr-auto">
    <?php if(isset($_SESSION['user_id'])): ?>
      <?php if($_SESSION['role'] == 'admin'): ?>
        <li class="nav-item"><b><a class="nav-link   cou" href="/port/admin/dashboard.php">ADMIN</a></b></li>
      <?php else: ?>
        <li class="nav-item"><b><a class="nav-link  cou" href="/port/user/dashboard.php">DASHBOARD</a></b></li>
      <?php endif; ?>
    <?php endif; ?>
    </ul>
    <ul class="navbar-nav">
    <?php if(isset($_SESSION['user_id'])): ?>
      <li class="nav-item"><a class="nav-link cp" href="/port/logout.php">Logout</a></li>
    <?php else: ?>
      <li class="nav-item "><a class="nav-link cp" href="/port/login.php">Login</a></li>
      <li class="nav-item "><a class="nav-link cp" href="/port/register.php">Register</a></li>
    <?php endif; ?>
    </ul>
  </div>
</nav>
<div class="container">