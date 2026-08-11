<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>E-Learning Admin Area</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- google font link -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/adminstyle.css">
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-dark fixed-top p-0 shadow" style="background-color: #225470;">
  <a class="navbar-brand col-sm-3 col-md-2 mr-0" href="adminDashboard.php">
    E-Learning <small class="text-white">Admin Area</small>
  </a>
</nav>

<!-- Sidebar + Dashboard Content -->
<div class="container-fluid mb-5" style="margin-top:40px;">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-sm-3 col-md-2 bg-light sidebar d-print-none">
      <div class="sidebar-sticky">
        <ul class="nav flex-column">
          <li class="nav-item"><a class="nav-link" href="adminDashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="course.php"><i class="fab fa-accessible-icon"></i> Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-book-open"></i> Lessons</a></li>
          <li class="nav-item"><a class="nav-link" href="students.php"><i class="fas fa-user-graduate"></i> Students</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-chart-line"></i> Sell Report</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-money-check-alt"></i> Payment Status</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-comment-dots"></i> Feedback</a></li>
          <li class="nav-item"><a class="nav-link" href="adminchangepass.php"><i class="fas fa-key"></i> Change Password</a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </div>
    </nav>
