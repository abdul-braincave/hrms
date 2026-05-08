<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sidebar with Logo + Top Bar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <!--html header-->
@include('layout.header')
<!--html header-->
  <style>
    body {
      margin: 0;
      background-color: #f1f5f9;
      font-family: 'Segoe UI', sans-serif;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      width: 200px;
      background-color: #ffffff;
      border-right: 1px solid #ddd;
      z-index: 999;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .sidebar .logo {
      height: 60px;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 20px;
      color: #0d6efd;
      border-bottom: 1px solid #ddd;
    }

    .sidebar nav {
      width: 100%;
      padding-top: 10px;
    }

    .sidebar nav a {
      display: block;
      padding: 12px 20px;
      margin: 8px 10px;
      border-radius: 10px;
      color: #561c24;
      text-decoration: none;
      background-color: #ffffff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      transition: background-color 0.3s, transform 0.2s;
    }

    .sidebar nav a:hover {
      background-color: #561c24;
      color: #ffffff;
      transform: translateX(5px);
    }

    .sidebar nav a i {
      margin-right: 10px;
      /* color: #561c24; */
    }

    /* Top bar */
    .top-bar {
      position: fixed;
      top: 0;
      left: 200px;
      right: 0;
      height: 50px;
      background-color: #ffffff;
      border-bottom: 1px solid #ddd;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      z-index: 1000;
    }

    .top-bar .title {
      font-weight: bold;
      font-size: 18px;
    }

    .top-bar .actions i {
      margin-left: 15px;
      font-size: 18px;
      color: #333;
      cursor: pointer;
    }

     .main-content {
      margin-left: 200px;
      padding: 80px 20px 20px;
    }

    /* Stat Cards */
    .stat-card {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      transition: 0.3s ease;
    }

    .stat-card i {
      font-size: 24px;
      color: #0d6efd;
      margin-bottom: 10px;
    }

    .stat-card h4 {
      margin: 5px 0;
      font-size: 24px;
      font-weight: 600;
    }

    .stat-card p {
      margin: 0;
      color: #555;
    }

    .stat-card:hover {
      background-color: #e9f1ff;
      transform: translateY(-5px);
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <!-- Logo section -->
  <div class="logo">
    <i class="fas fa-rocket"></i> MyApp
  </div>

  <!-- Menu -->
  <nav>
    <a href="#"><i class="fas fa-home"></i> Home</a>
    <a href="#"><i class="fas fa-folder"></i> Files</a>
    <a href="#"><i class="fas fa-chart-bar"></i> Reports</a>
    <a href="#"><i class="fas fa-users"></i> Users</a>
    <a href="#"><i class="fas fa-cogs"></i> Settings</a>
    <a href="#"><i class="fas fa-bell"></i> Alerts</a>
    <a href="#"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </nav>
</div>

<!-- Top Bar -->
<div class="top-bar">
  <div class="title">Dashboard</div>
  <div class="actions">
    <i class="fas fa-search"></i>
    <i class="fas fa-user-circle"></i>
  </div>
</div>

<!-- Main Content -->
<div class="main-content">
  <div class="container">
    <!-- Statistics Section -->
    @yield('content')
  </div>
</div>


 <!--common modals-->
    @include('modals.actions-modal-wrapper')
    @include('modals.common-modal-wrapper')
    @include('modals.plain-modal-wrapper')
    {{-- @include('pages.authentication.modal.relogin') --}}

    <!--js footer-->
    @include('layout.footerjs')

    <!--js automations-->
    @include('layout.automationjs')

    <!--[note: no sanitizing required] for this trusted content, which is added by the admin-->
    {!! config('system.settings_theme_body') !!}
</body>
</html>
