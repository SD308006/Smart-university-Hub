<?php
session_start();
require('inc/essentials.php');
adminLogin();
requireSuperAdmin(); // Only superadmin can access student list

// 👉 Admin Sidebar include
require('inc/admin_sidebar.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Users</title>
    <?php require('inc/links.php'); ?>

    <style>
        .blue-bg {
            background-color: #1b4779ff !important;
            color: white;
        }

        .users-card {
            max-width: 1300px;
            margin: auto;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9;
        }

        .btn-dashboard {
            background-color: #1b3966ff;
            color: white;
            font-weight: bold;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .btn-dashboard:hover {
            background-color: #27436dff;
            color: white;
        }

        .search-bar {
            max-width: 400px;
        }

        /* 👉 Sidebar compatibility */
        .main-content {
            margin-left: 250px; /* sidebar width অনুযায়ী */
        }
    </style>
</head>

<body class="bg-light">

<!-- 👉 Main Content Wrapper -->
<div class="main-content">

    <div class="container py-4">
        <div class="users-card">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <!-- Back + Title -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <a href="dashboard.php" class="btn-dashboard">← Back to Dashboard</a>
                        <h3 class="text-primary fw-bold m-0">Students</h3>
                    </div>

                    <!-- Search -->
                    <div class="text-end mb-4">
                        <input type="text"
                               oninput="search_user(this.value)"
                               class="form-control shadow-none search-bar ms-auto"
                               placeholder="Type to search">
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover table-striped border text-center">
                            <thead>
                                <tr class="blue-bg">
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone no.</th>
                                    <th>Location</th>
                                    <th>DOB</th>
                                    <th>Reg_date</th>
                                </tr>
                            </thead>
                            <tbody id="users-data">
                                <!-- Loaded via JS -->
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

<?php require('inc/scripts.php'); ?>
<script src="scripts/users.js"></script>

</body>
</html>
