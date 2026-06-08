<?php
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'university_hub';

$con = mysqli_connect($hname, $uname, $pass, $db);
if (!$con) {
    die("Cannot Connect to Database: " . mysqli_connect_error());
}

session_start();

// ALERT FUNCTION
function alert($type, $msg) {
    $bs_class = ($type == "success") ? "alert-success" : "alert-danger";
    echo <<<alert
    <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
        <strong class="me-3">$msg</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    alert;
}

// REGISTER
if (isset($_POST['register'])) {
    $u_exist = "SELECT * FROM `user_cred` WHERE `name` = '{$_POST['name']}' OR `email` = '{$_POST['email']}'";
    $result = mysqli_query($con, $u_exist);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $result_fetch = mysqli_fetch_assoc($result);
            if ($result_fetch['name'] == $_POST['name']) {
                alert("error", "{$result_fetch['name']} - Username already taken");
            } else {
                alert("error", "{$result_fetch['email']} - Email already registered");
            }
        } else {
            $password = password_hash($_POST['pass'], PASSWORD_BCRYPT);
            $query = "INSERT INTO `user_cred`(`name`, `email`, `address`, `phonenum`, `reg_id`, `dob`, `password`) 
                      VALUES ('{$_POST['name']}','{$_POST['email']}','{$_POST['address']}','{$_POST['phonenum']}','{$_POST['reg_id']}','{$_POST['dob']}','$password')";
            if (mysqli_query($con, $query)) {
                alert("success", "Registration successful");
            } else {
                alert("error", "Error: Could not insert user");
            }
        }
    } else {
        alert("error", "Database error");
    }
}

// LOGIN
if (isset($_POST['login'])) {
    $email_or_phone = $_POST['email_mob'];
    $pass = $_POST['pass'];

    $query = "SELECT * FROM user_cred WHERE email='$email_or_phone' OR phonenum='$email_or_phone'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($pass, $row['password'])) {

            $_SESSION['login'] = true;

            // existing
            $_SESSION['uId'] = $row['id'];
            $_SESSION['uName'] = $row['name'];
            $_SESSION['uPhone'] = $row['phonenum'];

            // ADD THESE FOR POLL SYSTEM
            $_SESSION['student_id'] = $row['id'];   // VERY IMPORTANT
            $_SESSION['student_name'] = $row['name'];

            alert("success", "Login success");
        }
        else {
            alert("error", "Incorrect password");
        }
    } else {
        alert("error", "User not found");
    }
}
?>
