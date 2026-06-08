<?php
session_start();
require_once('../UHab/admin/inc/essentials.php');
adminLogin();
requireSuperAdmin(); // Only superadmin can access settings
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Settings Page</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    .top-bar-student {
      background: #ffffff;
      padding: 15px;
      text-align: center;
      font-size: 24px;
      font-weight: bold;
      border-bottom: 1px solid #ccc;
      color: #333;
    }

    .back-button-container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 70vh;
    }

    .back-button {
      padding: 12px 24px;
      font-size: 16px;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      cursor: pointer;
    }

    .back-button:hover {
      background-color: #2980b9;
    }
  </style>
</head>
<body>

  <div class="top-bar-student">Student</div>

  <div class="back-button-container">
    <a href="../../UHab/admin/dashboard.php" class="back-button">← Back to Dashboard</a>
  </div>

</body>
</html>
