<?php

if (!function_exists('adminLogin')) {
    function adminLogin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if(!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']==true)){
            echo"<script>
                window.location.href='index.php';
            </script>";
            exit;
        }
    }
}

if (!function_exists('isSuperAdmin')) {
    function isSuperAdmin() {
        return isset($_SESSION['adminRole']) && $_SESSION['adminRole'] === 'superadmin';
    }
}

if (!function_exists('isJobManager')) {
    function isJobManager() {
        return isset($_SESSION['adminRole']) && 
               ($_SESSION['adminRole'] === 'job_manager' || $_SESSION['adminRole'] === 'employee_admin');
    }
}

if (!function_exists('isScheduleManager')) {
    function isScheduleManager() {
        return isset($_SESSION['adminRole']) && 
               ($_SESSION['adminRole'] === 'schedule_manager' || $_SESSION['adminRole'] === 'university_staff');
    }
}

if (!function_exists('isEventManager')) {
    function isEventManager() {
        return isset($_SESSION['adminRole']) && $_SESSION['adminRole'] === 'event_manager';
    }
}

if (!function_exists('isContestManager')) {
    function isContestManager() {
        return isset($_SESSION['adminRole']) && $_SESSION['adminRole'] === 'contest_manager';
    }
}

if (!function_exists('isPollManager')) {
    function isPollManager() {
        return isset($_SESSION['adminRole']) && $_SESSION['adminRole'] === 'poll_manager';
    }
}

if (!function_exists('isContentManager')) {
    function isContentManager() {
        return isset($_SESSION['adminRole']) && $_SESSION['adminRole'] === 'content_manager';
    }
}

if (!function_exists('isStudentAffairs')) {
    function isStudentAffairs() {
        return isset($_SESSION['adminRole']) && $_SESSION['adminRole'] === 'student_affairs';
    }
}

// Legacy compatibility
if (!function_exists('isEmployeeAdmin')) {
    function isEmployeeAdmin() {
        return isJobManager();
    }
}

if (!function_exists('isUniversityStaff')) {
    function isUniversityStaff() {
        return isScheduleManager();
    }
}

if (!function_exists('getAdminCompany')) {
    function getAdminCompany() {
        return $_SESSION['adminCompany'] ?? '';
    }
}

if (!function_exists('getAdminRole')) {
    function getAdminRole() {
        return $_SESSION['adminRole'] ?? '';
    }
}

if (!function_exists('requireSuperAdmin')) {
    function requireSuperAdmin() {
        if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
            echo"<script>
                alert('Please login first.');
                window.location.href='index.php';
            </script>";
            exit;
        }

        if (!isSuperAdmin()) {
            $currentRole = $_SESSION['adminRole'] ?? 'not_set';
            echo"<script>
                alert('Access denied. Superadmin privileges required. Current role: $currentRole');
                window.location.href='dashboard.php';
            </script>";
            exit;
        }
    }
}

if (!function_exists('requireJobManager')) {
    function requireJobManager() {
        if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
            echo"<script>
                alert('Please login first.');
                window.location.href='index.php';
            </script>";
            exit;
        }

        if (!isSuperAdmin() && !isJobManager()) {
            $currentRole = $_SESSION['adminRole'] ?? 'not_set';
            echo"<script>
                alert('Access denied. Job Manager or Superadmin privileges required.');
                window.location.href='dashboard.php';
            </script>";
            exit;
        }
    }
}

if (!function_exists('requireScheduleManager')) {
    function requireScheduleManager() {
        if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
            echo"<script>
                alert('Please login first.');
                window.location.href='index.php';
            </script>";
            exit;
        }

        if (!isSuperAdmin() && !isScheduleManager()) {
            $currentRole = $_SESSION['adminRole'] ?? 'not_set';
            echo"<script>
                alert('Access denied. Schedule Manager or Superadmin privileges required.');
                window.location.href='dashboard.php';
            </script>";
            exit;
        }
    }
}

if (!function_exists('requireEventManager')) {
    function requireEventManager() {
        if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
            echo"<script>
                alert('Please login first.');
                window.location.href='index.php';
            </script>";
            exit;
        }

        if (!isSuperAdmin() && !isEventManager()) {
            $currentRole = $_SESSION['adminRole'] ?? 'not_set';
            echo"<script>
                alert('Access denied. Event Manager or Superadmin privileges required.');
                window.location.href='dashboard.php';
            </script>";
            exit;
        }
    }
}

if (!function_exists('requireContestManager')) {
    function requireContestManager() {
        if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
            echo"<script>
                alert('Please login first.');
                window.location.href='index.php';
            </script>";
            exit;
        }

        if (!isSuperAdmin() && !isContestManager()) {
            $currentRole = $_SESSION['adminRole'] ?? 'not_set';
            echo"<script>
                alert('Access denied. Contest Manager or Superadmin privileges required.');
                window.location.href='dashboard.php';
            </script>";
            exit;
        }
    }
}

if (!function_exists('requirePollManager')) {
    function requirePollManager() {
        if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
            echo"<script>
                alert('Please login first.');
                window.location.href='index.php';
            </script>";
            exit;
        }

        if (!isSuperAdmin() && !isPollManager()) {
            $currentRole = $_SESSION['adminRole'] ?? 'not_set';
            echo"<script>
                alert('Access denied. Poll Manager or Superadmin privileges required.');
                window.location.href='dashboard.php';
            </script>";
            exit;
        }
    }
}

// Legacy compatibility - keep for backward compatibility
if (!function_exists('requireUniversityStaff')) {
    function requireUniversityStaff() {
        return requireScheduleManager();
    }
}

if (!function_exists('checkJobAccess')) {
    function checkJobAccess($company_name) {
        if (isSuperAdmin()) {
            return true;
        } elseif (isJobManager()) {
            $admin_company = getAdminCompany();
            return !empty($admin_company) && $admin_company === $company_name;
        }
        return false;
    }
}

if (!function_exists('redirect')) {
    function redirect($url){
        echo"<script>
            window.location.href='$url';
        </script>";
        exit;
    }
}

if (!function_exists('alert')) {
    function alert($type,$msg){
        $bs_class = ($type == "success") ? "alert-success" : "alert-danger";
        echo <<<alert
        <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
            <strong class="me-3">$msg</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
alert;
    }
}

?>
