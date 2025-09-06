<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tour Admin Dashboard</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f6fa;
    }
    .sidebar {
      height: 100vh;
      background: #1e3c72;
      background: linear-gradient(180deg, #2a5298, #1e3c72);
      color: white;
      position: fixed;
      top: 0; left: 0;
      width: 240px;
      transition: all 0.3s;
    }
    .sidebar .nav-link {
      color: #ddd;
      margin: 8px 0;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .sidebar .nav-link.active, .sidebar .nav-link:hover {
      background: rgba(255, 255, 255, 0.15);
      color: #fff;
      border-radius: 4px;
    }
    .content {
      margin-left: 240px;
      padding: 20px;
    }
    .navbar {
      margin-left: 240px;
      background: #fff;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>