<?php
require('inc/essentials.php');
require('inc/db_config.php');

session_start();
if ((isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] == true)) {
    redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login Panel</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Merienda&family=Poppins&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/common.css">

  <style>
  /* Page background */
  body {
    font-family: sans-serif;
    margin: 0;
    padding: 0;
    min-height: 100vh;
    background: linear-gradient(to bottom right, #cceeff, #ffffff); /* sky blue to white */
    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* Login box - larger now */
  .login-form {
    width: 500px; /* Increased from 400px */
    background: linear-gradient(145deg, #2062a3ff, #0059b3, #66ccff); /* dark blue to sky blue */
    border-radius: 10px;
    color: white;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
  }

  .login-form h4 {
    background-color: rgba(0, 0, 0, 0.2);
    margin: 0;
    padding: 20px;
    font-size: 1.6rem;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    font-weight: bold;
    text-align: center;
  }

  .login-form .p-4 {
    padding: 30px; /* increased padding for better spacing */
    background-color: rgba(255, 255, 255, 0.1);
  }

  .login-form .form-control {
    background-color: #e6f2ff;
    border: none;
    text-align: center;
    font-size: 1.1rem;
    margin-bottom: 20px;
    padding: 12px 15px;
    border-radius: 5px;
  }

  .login-form .form-control:focus {
    outline: none;
    box-shadow: 0 0 6px #66ccff;
  }

  .login-form .btn {
    background-color: #021930ff;
    border: none;
    font-size: 1.1rem;
    padding: 12px;
    width: 100%;
    border-radius: 5px;
  }

  .login-form .btn:hover {
    background-color: #7f98b1ff;
  }
</style>


</head>

<body class="bg-light">

    <div class="login-form text-center rounded bg-white shadow overflow-hidden">
        <form method="POST">
            <h4 class="bg-dark text-white py-3">ADMIN LOGIN PANEL</h4>
            <div class="p-4">
                <div class="mb-3">
                    <input name="admin_name" required type="text" class="form-control shadow-none text-center" placeholder="Admin Name">
                </div>
                <div class="mb-4">
                    <input name="admin_pass" required type="password" class="form-control shadow-none text-center" placeholder="Password">
                </div>
                <button name="login" type="submit" class="btn text-white custom-bg shadow-none">LOGIN</button>
            </div>
        </form>
    </div>

<?php
    if (isset($_POST['login'])) {
        $frm_data = filteration($_POST);

        $query = "SELECT * FROM `admin_log` WHERE `admin_name`=?";
        $values = [$frm_data['admin_name']];

        $res = select($query, $values, "s");
        if ($res->num_rows == 1) {
            $row = mysqli_fetch_assoc($res);

            // Check password - handle both hashed and plain text for backward compatibility
            $password_valid = false;
            if (password_verify($frm_data['admin_pass'], $row['admin_pass'])) {
                $password_valid = true;
            } elseif ($frm_data['admin_pass'] === $row['admin_pass']) {
                $password_valid = true;
                // If password is plain text, hash it for future logins
                $hashed_pass = password_hash($frm_data['admin_pass'], PASSWORD_DEFAULT);
                $update_query = "UPDATE admin_log SET admin_pass = ? WHERE sr_no = ?";
                update($update_query, [$hashed_pass, $row['sr_no']], "si");
            }

            if ($password_valid) {
                session_start();
                $_SESSION['adminLogin'] = true;
                $_SESSION['adminId'] = $row['sr_no'];
                $_SESSION['adminRole'] = $row['role'] ?? 'employee_admin';
                $_SESSION['adminCompany'] = $row['company_name'] ?? '';
                redirect('dashboard.php');
            } else {
                alert('error', 'Login failed - Invalid Credentials!');
            }
        } else {
            alert('error', 'Login failed - Invalid Credentials!');
        }
    }
    ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
