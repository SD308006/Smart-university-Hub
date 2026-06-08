<?php
ob_start();
session_start();

// Direct database connection
$con = mysqli_connect('localhost', 'root', '', 'university_hub');
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user is superadmin
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    die("Not logged in");
}

if (!isset($_SESSION['adminRole']) || $_SESSION['adminRole'] !== 'superadmin') {
    die("Access denied");
}

ob_end_clean();

// Get the main system superadmin ID from database (role='superadmin' AND company_name='System')
$main_superadmin_query = "SELECT sr_no FROM admin_log WHERE role = 'superadmin' AND company_name = 'System' LIMIT 1";
$main_superadmin_result = mysqli_query($con, $main_superadmin_query);
$main_superadmin_id = 0;
if ($main_superadmin_result && mysqli_num_rows($main_superadmin_result) > 0) {
    $main_superadmin_row = mysqli_fetch_assoc($main_superadmin_result);
    $main_superadmin_id = (int)$main_superadmin_row['sr_no'];
}

// Check if current user is the main system superadmin
$current_admin_id_session = isset($_SESSION['adminId']) ? (int)$_SESSION['adminId'] : 0;
$isMainSuperAdmin = ($main_superadmin_id > 0 && $current_admin_id_session === $main_superadmin_id);

// Get Admins List
if(isset($_POST['get_admins'])) {
    header('Content-Type: text/html; charset=utf-8');
    
    // Re-check if current user is the main system superadmin (ID 2) for this request
    $current_admin_id_session = isset($_SESSION['adminId']) ? (int)$_SESSION['adminId'] : 0;
    $isMainSuperAdmin = ($current_admin_id_session === 2);
    
    $search = isset($_POST['search']) ? $_POST['search'] : '';
    
    if (!empty($search)) {
        $search = mysqli_real_escape_string($con, $search);
        $query = "SELECT sr_no, admin_name, role, company_name FROM admin_log WHERE admin_name LIKE '%$search%' ORDER BY sr_no ASC";
    } else {
        $query = "SELECT sr_no, admin_name, role, company_name FROM admin_log ORDER BY sr_no ASC";
    }
    
    $result = mysqli_query($con, $query);
    
    $data = '<div class="panel-title"><i class="bi bi-people-fill"></i> Admin List</div>';
    $data .= '<table class="admin-table"><thead><tr>';
    $data .= '<th>#</th><th>Username</th><th>Role</th><th>Company</th><th>Actions</th>';
    $data .= '</tr></thead><tbody>';
    
    $i = 1;
    while($row = mysqli_fetch_assoc($result)) {
        $role = trim($row['role']);
        $isSuperAdmin = ($role === 'superadmin');
        
        // Role styling
        if ($role === 'superadmin') {
            $roleStyle = 'background: linear-gradient(135deg, #ef4444, #dc2626); color: white;';
            $roleName = 'Super Admin';
        } elseif ($role === 'job_manager') {
            $roleStyle = 'background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white;';
            $roleName = 'Job Manager';
        } elseif ($role === 'schedule_manager') {
            $roleStyle = 'background: linear-gradient(135deg, #06b6d4, #22d3ee); color: white;';
            $roleName = 'Schedule Manager';
        } elseif ($role === 'event_manager') {
            $roleStyle = 'background: linear-gradient(135deg, #10b981, #34d399); color: white;';
            $roleName = 'Event Manager';
        } elseif ($role === 'contest_manager') {
            $roleStyle = 'background: linear-gradient(135deg, #ec4899, #f472b6); color: white;';
            $roleName = 'Contest Manager';
        } elseif ($role === 'poll_manager') {
            $roleStyle = 'background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white;';
            $roleName = 'Poll Manager';
        } elseif ($role === 'content_manager') {
            $roleStyle = 'background: linear-gradient(135deg, #8b5cf6, #a78bfa); color: white;';
            $roleName = 'Content Manager';
        } elseif ($role === 'student_affairs') {
            $roleStyle = 'background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white;';
            $roleName = 'Student Affairs';
        } elseif ($role === 'employee_admin') {
            $roleStyle = 'background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white;';
            $roleName = 'Job Manager';
        } elseif ($role === 'university_staff') {
            $roleStyle = 'background: linear-gradient(135deg, #06b6d4, #22d3ee); color: white;';
            $roleName = 'Schedule Manager';
        } else {
            $roleStyle = 'background: linear-gradient(135deg, #6b7280, #9ca3af); color: white;';
            $roleName = 'Unknown';
        }
        
        $role_badge = '<span style="' . $roleStyle . ' display: inline-block; padding: 6px 14px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">' . $roleName . '</span>';
        
        $company = !empty($row['company_name']) ? htmlspecialchars($row['company_name']) : '<span style="color: #9ca3af;">—</span>';
        
        // Determine if edit/delete buttons should be enabled
        // Main superadmin (ID 2) can edit/delete other superadmins, but not themselves
        // Other superadmins cannot edit/delete any superadmin accounts
        $current_admin_id = isset($_SESSION['adminId']) ? (int)$_SESSION['adminId'] : 0;
        $target_admin_id = (int)$row['sr_no'];
        
        // Re-check if current user is main superadmin (for this specific row check)
        $isCurrentUserMainSuperAdmin = ($main_superadmin_id > 0 && $current_admin_id === $main_superadmin_id);
        
        $canEdit = true;
        $canDelete = true;
        
        if ($isSuperAdmin) {
            // If it's a superadmin account
            if ($isCurrentUserMainSuperAdmin) {
                // Main superadmin can edit/delete other superadmins, but not themselves
                // Only disable if it's the main superadmin's own account
                if ($target_admin_id === $main_superadmin_id) {
                    $canEdit = false;
                    $canDelete = false;
                }
                // Otherwise, allow edit/delete for other superadmins (canEdit and canDelete remain true)
            } else {
                // Other superadmins cannot edit/delete any superadmin accounts
                $canEdit = false;
                $canDelete = false;
            }
        }
        
        $editBtn = $canEdit
            ? '<button class="btn-icon btn-edit" onclick="editAdmin(' . $row['sr_no'] . ', \'' . htmlspecialchars($row['admin_name']) . '\', \'' . $role . '\', \'' . htmlspecialchars($row['company_name'] ?? '') . '\')"><i class="bi bi-pencil"></i></button>'
            : '<button class="btn-icon btn-edit" disabled><i class="bi bi-pencil"></i></button>';
        
        $deleteBtn = $canDelete
            ? '<button class="btn-icon btn-delete" onclick="deleteAdmin(' . $row['sr_no'] . ')"><i class="bi bi-trash"></i></button>'
            : '<button class="btn-icon btn-delete" disabled><i class="bi bi-trash"></i></button>';
        
        $data .= "<tr>";
        $data .= "<td>$i</td>";
        $data .= "<td>" . htmlspecialchars($row['admin_name']) . "</td>";
        $data .= "<td>$role_badge</td>";
        $data .= "<td>$company</td>";
        $data .= "<td><div class='action-buttons'>$editBtn $deleteBtn</div></td>";
        $data .= "</tr>";
        $i++;
    }
    
    $data .= '</tbody></table>';
    echo $data;
    exit;
}

// Add Admin
if(isset($_POST['add_admin'])) {
    ob_clean();
    header('Content-Type: application/json');
    
    $admin_name = mysqli_real_escape_string($con, trim($_POST['admin_name']));
    $admin_pass = $_POST['admin_pass'];
    $role = mysqli_real_escape_string($con, trim($_POST['role']));
    $company_name = isset($_POST['company_name']) ? mysqli_real_escape_string($con, trim($_POST['company_name'])) : '';
    
    if (empty($admin_name) || empty($admin_pass) || empty($role)) {
        echo json_encode(['success' => false, 'message' => 'All fields required']);
        exit;
    }
    
    // SECURITY: Prevent creating superadmin accounts (only existing superadmins can create other superadmins, but validate anyway)
    if ($role === 'superadmin') {
        // This should never happen since only superadmin can access this file, but double-check
        if (!isset($_SESSION['adminRole']) || $_SESSION['adminRole'] !== 'superadmin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized: Cannot create superadmin account']);
            exit;
        }
    }
    
    // Validate company name for job_manager
    if ($role === 'job_manager' && empty($company_name)) {
        echo json_encode(['success' => false, 'message' => 'Company name is required for Job Manager']);
        exit;
    }
    
    // Check if username exists
    $check = mysqli_query($con, "SELECT COUNT(*) as count FROM admin_log WHERE admin_name = '$admin_name'");
    $row = mysqli_fetch_assoc($check);
    
    if ($row['count'] > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit;
    }
    
    $hashed_pass = password_hash($admin_pass, PASSWORD_DEFAULT);
    $created_by = isset($_SESSION['adminId']) ? $_SESSION['adminId'] : 0;
    
    $query = "INSERT INTO admin_log (admin_name, admin_pass, role, company_name, created_by) VALUES ('$admin_name', '$hashed_pass', '$role', '$company_name', $created_by)";
    
    if(mysqli_query($con, $query)) {
        echo json_encode(['success' => true, 'message' => 'Admin added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add admin']);
    }
    exit;
}

// Edit Admin
if(isset($_POST['edit_admin'])) {
    ob_clean();
    header('Content-Type: application/json');
    
    // Re-check if current user is the main system superadmin for this request
    $current_admin_id_session = isset($_SESSION['adminId']) ? (int)$_SESSION['adminId'] : 0;
    $isMainSuperAdmin = ($main_superadmin_id > 0 && $current_admin_id_session === $main_superadmin_id);
    
    $admin_id = (int)$_POST['admin_id'];
    $admin_name = mysqli_real_escape_string($con, trim($_POST['admin_name']));
    $role = mysqli_real_escape_string($con, trim($_POST['role']));
    $company_name = isset($_POST['company_name']) ? mysqli_real_escape_string($con, trim($_POST['company_name'])) : '';
    $admin_pass = isset($_POST['admin_pass']) ? trim($_POST['admin_pass']) : '';
    
    if (empty($admin_name) || empty($role)) {
        echo json_encode(['success' => false, 'message' => 'Username and role required']);
        exit;
    }
    
    // Validate company name for job_manager
    if ($role === 'job_manager' && empty($company_name)) {
        echo json_encode(['success' => false, 'message' => 'Company name is required for Job Manager']);
        exit;
    }
    
    // SECURITY: Get current admin info
    $check = mysqli_query($con, "SELECT role FROM admin_log WHERE sr_no = $admin_id");
    if (!$check || mysqli_num_rows($check) == 0) {
        echo json_encode(['success' => false, 'message' => 'Admin not found']);
        exit;
    }
    $current_admin = mysqli_fetch_assoc($check);
    $current_role = trim($current_admin['role']);
    
    // SECURITY: Handle superadmin account editing
    if ($current_role === 'superadmin') {
        // Main superadmin can edit other superadmins, but not themselves
        if ($isMainSuperAdmin) {
            if ($admin_id == $main_superadmin_id) {
                echo json_encode(['success' => false, 'message' => 'Cannot edit your own account']);
                exit;
            }
            // Main superadmin can edit other superadmins (including role changes) - allowed
        } else {
            // Other superadmins can only edit their own account, and cannot change role
            if ($admin_id != ($_SESSION['adminId'] ?? 0)) {
                echo json_encode(['success' => false, 'message' => 'Cannot edit other superadmin accounts']);
                exit;
            }
            if ($role !== 'superadmin') {
                echo json_encode(['success' => false, 'message' => 'Cannot change your own role from superadmin']);
                exit;
            }
        }
    }
    
    // SECURITY: Prevent non-superadmins from promoting to superadmin (shouldn't happen, but double-check)
    if ($role === 'superadmin' && $current_role !== 'superadmin') {
        if (!isset($_SESSION['adminRole']) || $_SESSION['adminRole'] !== 'superadmin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized: Cannot promote to superadmin']);
            exit;
        }
    }
    
    // Check username doesn't exist for other admins
    $check = mysqli_query($con, "SELECT COUNT(*) as count FROM admin_log WHERE admin_name = '$admin_name' AND sr_no != $admin_id");
    $row = mysqli_fetch_assoc($check);
    
    if ($row['count'] > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit;
    }
    
    if (!empty($admin_pass)) {
        $hashed_pass = password_hash($admin_pass, PASSWORD_DEFAULT);
        $query = "UPDATE admin_log SET admin_name = '$admin_name', admin_pass = '$hashed_pass', role = '$role', company_name = '$company_name' WHERE sr_no = $admin_id";
    } else {
        $query = "UPDATE admin_log SET admin_name = '$admin_name', role = '$role', company_name = '$company_name' WHERE sr_no = $admin_id";
    }
    
    if(mysqli_query($con, $query)) {
        echo json_encode(['success' => true, 'message' => 'Admin updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update admin']);
    }
    exit;
}

// Delete Admin
if(isset($_POST['delete_admin'])) {
    ob_clean();
    header('Content-Type: application/json');
    
    // Re-check if current user is the main system superadmin for this request
    $current_admin_id_session = isset($_SESSION['adminId']) ? (int)$_SESSION['adminId'] : 0;
    $isMainSuperAdmin = ($main_superadmin_id > 0 && $current_admin_id_session === $main_superadmin_id);
    
    $admin_id = (int)$_POST['admin_id'];
    
    // Check if not deleting yourself
    if ($admin_id == ($_SESSION['adminId'] ?? 0)) {
        echo json_encode(['success' => false, 'message' => 'Cannot delete your own account']);
        exit;
    }
    
    // Check if not superadmin (unless main superadmin ID 2)
    $check = mysqli_query($con, "SELECT role FROM admin_log WHERE sr_no = $admin_id");
    $row = mysqli_fetch_assoc($check);
    
    if ($row['role'] === 'superadmin' && !$isMainSuperAdmin) {
        echo json_encode(['success' => false, 'message' => 'Cannot delete superadmin']);
        exit;
    }
    
    // Prevent main superadmin from deleting themselves
    if ($isMainSuperAdmin && $admin_id == $main_superadmin_id) {
        echo json_encode(['success' => false, 'message' => 'Cannot delete your own account']);
        exit;
    }
    
    $query = "DELETE FROM admin_log WHERE sr_no = $admin_id";
    
    if(mysqli_query($con, $query)) {
        echo json_encode(['success' => true, 'message' => 'Admin deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete admin']);
    }
    exit;
}

mysqli_close($con);
?>
