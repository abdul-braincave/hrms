<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Grid View Menu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .main{
        padding:20%;
    }
    .menu-item {
      padding: 5px 5px;
      border: 1px solid #ddd;
      border-radius: 8px;
      text-align: center;
      transition: 0.3s;
    }
    .menu-item:hover {
      background-color: #f8f9fa;
      transform: scale(1.05);
      cursor: pointer;
    }
    .menu-icon {
      font-size: 2rem;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
<div class="container py-5 main align-items-center">
  <div class="row g-4">
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">📁</div>
        <div>HRMS</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">📊</div>
        <div>Projects</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">👤</div>
        <div>Sales</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">⚙️</div>
        <div>Procurement</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">🧾</div>
        <div>Finance</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">💬</div>
        <div>Inventory</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">📅</div>
        <div>CRM</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">🔔</div>
        <div>Assets</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">💬</div>
        <div>System</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">📅</div>
        <div>Support</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="menu-item">
        <div class="menu-icon">🔔</div>
        <div>Knowledgebase</div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
