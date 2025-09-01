<?php 
require('../admin/inc/db_config.php');
require('links.php');
?>
<link rel="stylesheet" href="style.css">

<nav id="nav-bar" class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
    <div class="container-fluid">
        <img src="imaages/logo.png" alt="UniVerse Logo" class="logo">
        <a class="navbar-brand me-5 fw-bold fs-3 h-font" href="base.php">UniVerse</a>
        <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- Nav links -->
            </ul>
            <div class="d-flex">
            <?php
                if(isset($_SESSION['login']) && $_SESSION['login'] == true) {
                    echo <<<data
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary shadow-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                $_SESSION[uName]
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end mt-2" aria-labelledby="userDropdown">
                                <li>
                                <a class="dropdown-item px-3 py-2" href="profile.php">
                                    <span class="d-flex align-items-center text-dark">
                                    <i class="bi bi-person-fill me-2 text-primary"></i> Profile
                                    </span>
                                </a>
                                </li>
                                <li>
                                <a class="dropdown-item px-3 py-2 text-danger" href="../logout.php">
                                    <span class="d-flex align-items-center">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </span>
                                </a>
                                </li>
                            </ul>
                        </div>
                    data;
                } else {
                    echo <<<data
                        <button type="button" class="btn btn-primary shadow-none me-lg-2 me-3" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Login
                        </button>
                        <button type="button" class="btn btn-primary shadow-none" data-bs-toggle="modal" data-bs-target="#registerModal">
                            Register
                        </button>
                    data;
                }
            ?>
            </div>
        </div>
    </div>
</nav>

<!-- Login Modal -->
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="login-form">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-circle fs-3 me-2"></i> User Login</h5>
                    <button type="reset" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="text" name="email_mob" required class="form-control">
                    </div>
                    <div class="mb-4">
                        <label>Password</label>
                        <input type="password" name="pass" required class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">LOGIN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Register Modal -->
<div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="register-form">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-lines-fill fs-3 me-2"></i> User Registration</h5>
                    <button type="reset" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <span class="badge bg-light text-dark mb-3">Note: Your details must match with your ID</span>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input name="name" type="text" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input name="email" type="email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Phone Number</label>
                            <input name="phonenum" type="number" class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Address</label>
                            <textarea name="address" class="form-control" rows="1" required></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Reg ID</label>
                            <input name="reg_id" type="number" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Date of Birth</label>
                            <input name="dob" type="date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Password</label>
                            <input name="pass" type="password" class="form-control" required>
                        </div>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Register</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>


<script>
document.addEventListener('DOMContentLoaded', () => {
  const register_form = document.getElementById('register-form');
  const login_form = document.getElementById('login-form');

  if (register_form) {
    register_form.addEventListener('submit', function(e) {
      e.preventDefault();

      let data = new FormData(register_form);
      data.append('register', '');

      const modal = bootstrap.Modal.getInstance(document.getElementById('registerModal'));
      modal.hide();

      let xhr = new XMLHttpRequest();
      xhr.open("POST", "../profile/login_register.php", true);
      xhr.onload = function () {
            // Remove existing alerts before inserting a new one
            document.querySelectorAll('.custom-alert').forEach(el => el.remove());
            
            // Insert the server response (alert)
            document.body.insertAdjacentHTML("afterbegin", xhr.responseText);
            };

      xhr.send(data);
    });
  }

  if (login_form) {
    login_form.addEventListener('submit', function(e) {
      e.preventDefault();

      let data = new FormData(login_form);
      data.append('login', '');

      const modal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
      modal.hide();

      let xhr = new XMLHttpRequest();
      xhr.open("POST", "../profile/login_register.php", true);
      xhr.onload = function () {
      // Remove any previous alerts
            document.querySelectorAll('.custom-alert').forEach(el => el.remove());

            // Insert new alert
            document.body.insertAdjacentHTML("afterbegin", xhr.responseText);


        if (xhr.responseText.includes("Login success")) {
          setTimeout(() => {
            window.location.href = "../../student_side/reg_student/access.php";
          }, 1500);
        }
      };
      xhr.send(data);
    });
  }
});
</script>



