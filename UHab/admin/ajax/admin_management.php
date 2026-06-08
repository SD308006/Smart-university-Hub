<?php
session_start();
require('../inc/db_config.php');
require('../inc/essentials.php');
requireSuperAdmin();

if(isset($_POST['get_admins'])) {
    header('Content-Type: text/html; charset=utf-8');
    $search = $_POST['search'] ?? '';

    if (!empty($search)) {
        $query = "SELECT sr_no, admin_name, role, company_name, created_at FROM admin_log WHERE role != 'superadmin' AND admin_name LIKE ? ORDER BY created_at DESC";
        $res = select($query, ["%$search%"], 's');
    } else {
        // Direct query when no parameters needed
        $con = $GLOBALS['con'];
        $query = "SELECT sr_no, admin_name, role, company_name, created_at FROM admin_log WHERE role != 'superadmin' ORDER BY created_at DESC";
        $res = mysqli_query($con, $query);
    }
    $i = 1;
    $data = "";

    while($row = mysqli_fetch_assoc($res)) {
        $date = date("d-m-Y", strtotime($row['created_at'] ?? 'now'));
        if ($row['role'] === 'university_staff') {
            $role_badge = '<span class="badge bg-info">University Staff</span>';
        } else {
            $role_badge = '<span class="badge bg-primary">Employee Admin</span>';
        }

        $data .= "
            <tr>
                <td>$i</td>
                <td>" . htmlspecialchars($row['admin_name']) . "</td>
                <td>$role_badge</td>
                <td>" . htmlspecialchars($row['company_name'] ?? 'N/A') . "</td>
                <td>$date</td>
                <td>
                    <button type='button' class='btn btn-sm btn-outline-danger' onclick='adminManagement.deleteAdmin({$row['sr_no']})'>
                        <i class='bi bi-trash'></i> Delete
                    </button>
                </td>
            </tr>
        ";
        $i++;
    }

    echo $data;
}

if(isset($_POST['add_admin'])) {
    header('Content-Type: application/json');
    $frm_data = filteration($_POST);

    // Validate input
    if (empty($frm_data['admin_name']) || empty($frm_data['admin_pass']) || empty($frm_data['role']) || empty($frm_data['company_name'])) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    // Check if username already exists
    $check_query = "SELECT COUNT(*) as count FROM admin_log WHERE admin_name = ?";
    $check_res = select($check_query, [$frm_data['admin_name']], 's');
    $check_row = mysqli_fetch_assoc($check_res);

    if ($check_row['count'] > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit;
    }

    // Hash password
    $hashed_pass = password_hash($frm_data['admin_pass'], PASSWORD_DEFAULT);

    // Insert new admin
    $query = "INSERT INTO admin_log (admin_name, admin_pass, role, company_name, created_by) VALUES (?, ?, ?, ?, ?)";
    $values = [$frm_data['admin_name'], $hashed_pass, $frm_data['role'], $frm_data['company_name'], $_SESSION['adminId']];
    $types = 'sssss';

    if(insert($query, $values, $types)) {
        $_SESSION['success_message'] = 'Admin created successfully!';
        echo json_encode(['success' => true, 'redirect' => true]);
    } else {
        $_SESSION['error_message'] = 'Failed to create admin. Please try again.';
        echo json_encode(['success' => false, 'message' => 'Failed to create admin']);
    }
}

if(isset($_POST['delete_admin'])) {
    header('Content-Type: application/json');
    $admin_id = (int)$_POST['admin_id'];

    // Prevent deleting yourself
    if ($admin_id == $_SESSION['adminId']) {
        echo json_encode(['success' => false, 'message' => 'Cannot delete your own account']);
        exit;
    }

    // Prevent deleting other superadmins
    $check_query = "SELECT role FROM admin_log WHERE sr_no = ?";
    $check_res = select($check_query, [$admin_id], 'i');
    $check_row = mysqli_fetch_assoc($check_res);

    if ($check_row && $check_row['role'] === 'superadmin') {
        echo json_encode(['success' => false, 'message' => 'Cannot delete superadmin accounts']);
        exit;
    }

    $query = "DELETE FROM admin_log WHERE sr_no = ?";
    $values = [$admin_id];
    $types = 'i';

    if(update($query, $values, $types) !== false) {
        $_SESSION['success_message'] = 'Admin deleted successfully!';
        echo json_encode(['success' => true, 'redirect' => true]);
    } else {
        $_SESSION['error_message'] = 'Failed to delete admin. Please try again.';
        echo json_encode(['success' => false, 'message' => 'Failed to delete admin']);
    }
}
?>