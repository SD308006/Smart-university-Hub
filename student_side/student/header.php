<?php
require('../../UHab/admin/inc/db_config.php');
if(session_status() === PHP_SESSION_NONE) session_start();
require('links.php');
?>

<link rel="stylesheet" href="/Final_year/student_side/student/style.css">


<nav class="navbar navbar-expand-lg uv-navbar bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">

    <div class="container-fluid">

        <img src="../imaages/logo.png" class="uv-logo">
        <a class="navbar-brand fw-bold fs-3 h-font" href="base.php">UniVerse</a>

        <button class="navbar-toggler shadow-none" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

           
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if(isset($_SESSION['login']) && $_SESSION['login'] === true): ?>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="../student/access.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="../events/events.php">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="../feedback/feedback.php">Feedback</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="../jobs/dashboard.php">Jobs & Applications</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="../class_schedule/dashboard.php">Class Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="../contest/contest.php">Contest</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="../calculator/result.php">CGPA Calculator</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="../resume_analyzer/index.php">
                            Resume Analyzer
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="../Polls/index.php">
                            Poll
                        </a>
                    </li>
                <?php endif; ?>
            </ul>



            <!-- RIGHT MENU -->
            <div class="d-flex gap-2">

                <?php if(isset($_SESSION['login']) && $_SESSION['login'] === true && !empty($_SESSION['uName'])): ?>
                         <button id="themeToggle" class="btn btn-outline-secondary">
                        🌙
                        </button>
                    <!-- USER DROPDOWN -->
                    <div class="dropdown user-dropdown">
                        <button class="btn dropdown-toggle" data-bs-toggle="dropdown">
                            <?= htmlspecialchars($_SESSION['uName']); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="../stdProfile/stdprofile.php">Profile</a></li>
                            <li><a class="dropdown-item text-danger" href="../logout.php">Logout</a></li>
                        </ul>

                    </div>
                <?php else: ?>
                    <!-- LOGIN / REGISTER BUTTONS -->
                    <button class="auth-btn login-btn" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                    <button class="auth-btn register-btn" data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
                <?php endif; ?>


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
                        <div class="input-group">
                            <input type="password" name="pass" id="login_pass" required class="form-control">
                            <span class="input-group-text" style="cursor:pointer" id="toggleLoginPass">
                            <i class="bi bi-eye-slash-fill"></i>
                            </span>
                        </div>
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
                            <div class="input-group">
                                <input name="pass" id="reg_pass" type="password" class="form-control" required>
                                <span class="input-group-text" style="cursor:pointer" id="toggleRegPass">
                                <i class="bi bi-eye-slash-fill"></i>
                                </span>
                            </div>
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

  function showAlert(msg, type = "danger") {
    document.querySelectorAll('.custom-alert').forEach(el => el.remove());
    let alert = `
      <div class="alert alert-${type} alert-dismissible fade show custom-alert" role="alert">
        ${msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>`;
    document.body.insertAdjacentHTML("afterbegin", alert);
  }

  // PASSWORD TOGGLE
function togglePassword(inputId, toggleId) {
  const input = document.getElementById(inputId);
  const toggle = document.getElementById(toggleId);
  if (!input || !toggle) return;

  toggle.addEventListener('click', () => {
    if (input.type === "password") {
      input.type = "text";
      toggle.innerHTML = '<i class="bi bi-eye-fill"></i>';
    } else {
      input.type = "password";
      toggle.innerHTML = '<i class="bi bi-eye-slash-fill"></i>';
    }
  });
}

togglePassword("login_pass", "toggleLoginPass");
togglePassword("reg_pass", "toggleRegPass");


  /* ================= REGISTER VALIDATION ================= */
  if (register_form) {
    register_form.addEventListener('submit', function(e) {
      e.preventDefault();

      let name = register_form.name.value.trim();
      let email = register_form.email.value.trim();
      let phone = register_form.phonenum.value.trim();
      let pass = register_form.pass.value;
      let dob = register_form.dob.value;
      let reg_id = register_form.reg_id.value;

      // Name validation
      if (!/^[A-Za-z\s]+$/.test(name)) {
        showAlert("Name must contain only letters and spaces");
        return;
      }

      // Email validation (strict)
      if (!/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com|outlook\.com|hotmail\.com)$/.test(email)) {
        showAlert("Please enter a valid email address");
        return;
      }

      // Phone validation (BD)
      if (!/^01[3-9]\d{8}$/.test(phone)) {
        showAlert("Invalid Bangladeshi phone number");
        return;
      }

      // Password strength
      if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/.test(pass)) {
        showAlert("Password must be 8+ chars, include uppercase, lowercase, number & special char");
        return;
      }

      // Age validation (16+)
      let birthDate = new Date(dob);
      let today = new Date();
      let age = today.getFullYear() - birthDate.getFullYear();
      let m = today.getMonth() - birthDate.getMonth();
      if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
      }
      if (age < 16) {
        showAlert("You must be at least 16 years old");
        return;
      }

      // Reg ID length
      if (!/^\d{12,}$/.test(reg_id)) {
        showAlert("Registration ID must be at least 12 digits");
        return;
      }


      let data = new FormData(register_form);
      data.append('register', '');

      const modal = bootstrap.Modal.getInstance(document.getElementById('registerModal'));
      modal.hide();

      let xhr = new XMLHttpRequest();
      xhr.open("POST", "../profile/login_register.php", true);
      xhr.onload = function () {
        showAlert(xhr.responseText, "success");
      };
      xhr.send(data);
    });
  }

  /* ================= LOGIN ================= */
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
        showAlert(xhr.responseText, "success");

        if (xhr.responseText.includes("Login success")) {
          setTimeout(() => {
            window.location.href = "access.php";
          }, 1500);
        }
      };
      xhr.send(data);
    });
  }

});
</script>

<script>
const toggleBtn = document.getElementById("themeToggle");
const body = document.body;

// Load saved mode
if (localStorage.getItem("theme") === "dark") {
  body.classList.add("dark-mode");
  toggleBtn.innerHTML = "☀️";
}

toggleBtn.addEventListener("click", () => {
  body.classList.toggle("dark-mode");

  if (body.classList.contains("dark-mode")) {
    localStorage.setItem("theme", "dark");
    toggleBtn.innerHTML = "☀️";
  } else {
    localStorage.setItem("theme", "light");
    toggleBtn.innerHTML = "🌙";
  }
});
</script>


