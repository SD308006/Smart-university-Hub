<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}
require '../../UHab/admin/inc/essentials.php';
require '../../UHab/admin/inc/admin_sidebar.php';
$conn = new mysqli("localhost", "root", "", "university_hub");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- ADMIN ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Toggle Read/Unread
    if (isset($_POST['toggle_id'], $_POST['current_status'])) {
        $id = (int)$_POST['toggle_id'];
        $newStatus = $_POST['current_status'] === 'read' ? 'unread' : 'read';
        $conn->query("UPDATE feedback SET status = '$newStatus' WHERE id = $id");
    }
    // Delete Feedback
    elseif (isset($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        $conn->query("DELETE FROM feedback WHERE id = $id");
    }
    // Admin/Student Feedback Submission (optional)
    elseif (!empty($_POST['subject']) && !empty($_POST['message'])) {
        $subject = $_POST['subject'];
        $message = $_POST['message'];
        $stmt = $conn->prepare("INSERT INTO feedback (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $adminName = "Admin";        // optional default
        $adminEmail = "admin@example.com"; // optional default
        $stmt->bind_param("ssss", $adminName, $adminEmail, $subject, $message);
        $stmt->execute();
        $stmt->close();
    }

    // Redirect to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}





// Step 1: Handle Mark as Read/Unread
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['toggle_id'], $_POST['current_status'])) {
        $id = (int)$_POST['toggle_id'];
        $newStatus = $_POST['current_status'] === 'read' ? 'unread' : 'read';
        $conn->query("UPDATE feedback SET status = '$newStatus' WHERE id = $id");
    }

    // Step 2: Handle Delete
    if (isset($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        $conn->query("DELETE FROM feedback WHERE id = $id");
    }

    
}

// Step 4: Only run feedback insertion when it’s the student sending it
if (isset($_POST['subject'], $_POST['message']) && !isset($_POST['toggle_id']) && !isset($_POST['delete_id'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO feedback (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    $stmt->execute();
    $stmt->close();
}

// Step 4: Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Step 5: Filters
$conditions = [];
if (!empty($_GET['subject'])) {
    $subject = $conn->real_escape_string($_GET['subject']);
    $conditions[] = "subject LIKE '%$subject%'";
}
if (!empty($_GET['date'])) {
    $date = $conn->real_escape_string($_GET['date']);
    $conditions[] = "DATE(submitted_at) = '$date'";
}

// Step 6: Sorting
$sort = $_GET['sort'] ?? 'all';
if ($sort === 'recent') {
    $conditions[] = "submitted_at >= NOW() - INTERVAL 6 MONTH";
} elseif ($sort === 'older') {
    $conditions[] = "submitted_at < NOW() - INTERVAL 6 MONTH";
}

// Step 7: Get total count for pagination
$countSql = "SELECT COUNT(*) AS total FROM feedback";
if (!empty($conditions)) {
    $countSql .= " WHERE " . implode(" AND ", $conditions);
}
$totalResult = $conn->query($countSql);
$totalRow = $totalResult->fetch_assoc();
$totalRecords = $totalRow['total'];

// Step 8: Fetch current page data
$sql = "SELECT id, name, email, subject, message, submitted_at, status FROM feedback";
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY submitted_at DESC LIMIT $limit OFFSET $offset";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="stylea.css" />

  <title>Admin Feedback Page</title>
</head>
<body>

  
  </div>



  <h1 class="page-title">Feedback</h1>

  <div class="container">
    


    <!-- Filter Bar -->
    <div class="filter-bar" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px;">
      <!-- Search Form -->
      <form method="GET" action="" class="search-form" style="display: flex; gap: 10px;">
        <input type="text" name="subject" placeholder="Search by subject" value="<?php echo isset($_GET['subject']) ? htmlspecialchars($_GET['subject']) : ''; ?>">
        <input type="date" name="date" value="<?php echo isset($_GET['date']) ? htmlspecialchars($_GET['date']) : ''; ?>">
        <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
        <button type="submit">Search</button>
      </form>

      <!-- Sort Dropdown -->
      <form method="GET" action="" class="sort-form">
        <input type="hidden" name="subject" value="<?php echo isset($_GET['subject']) ? htmlspecialchars($_GET['subject']) : ''; ?>">
        <input type="hidden" name="date" value="<?php echo isset($_GET['date']) ? htmlspecialchars($_GET['date']) : ''; ?>">
        <select name="sort" onchange="this.form.submit()" style="padding: 6px 12px;">
          <option value="all" <?php if ($sort === 'all') echo 'selected'; ?>>All</option>
          <option value="recent" <?php if ($sort === 'recent') echo 'selected'; ?>>Recent (Last 6 Months)</option>
          <option value="older" <?php if ($sort === 'older') echo 'selected'; ?>>6 Month Older</option>
        </select>
      </form>
    </div>

    <!-- Feedback List -->
    <div class="feedback-list">
      <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <div class="feedback-card <?php echo $row['status'] === 'read' ? 'read' : ''; ?>">
            <div class="avatar"><?php echo strtoupper(substr($row['name'], 0, 1)); ?></div>
            <div class="feedback-content">
              <div class="feedback-status <?php echo $row['status']; ?>">
                <?php echo ucfirst($row['status']); ?>
              </div>
              <h4 class="subject"><?php echo htmlspecialchars($row['subject']); ?></h4>
              <p class="message"><?php echo htmlspecialchars($row['message']); ?></p>
              <p class="email"><?php echo htmlspecialchars($row['email']); ?></p>
              <p class="submitted-at"><?php echo date("d M Y, h:i A", strtotime($row['submitted_at'])); ?></p>
            </div>

            <div class="feedback-actions">
              <!-- Toggle Read/Unread -->
              <form method="post" style="display:inline;">
                <input type="hidden" name="toggle_id" value="<?php echo $row['id']; ?>" />
                <input type="hidden" name="current_status" value="<?php echo $row['status']; ?>" />
                <button type="submit" class="toggle-btn">
                  <?php echo $row['status'] === 'read' ? 'Mark as Unread' : 'Mark as Read'; ?>
                </button>
              </form>

              <!-- Delete -->
              <form method="post" style="display:inline;">
                <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>" />
                <button type="submit" class="delete" onclick="return confirm('Are you sure you want to delete this feedback?');">Delete</button>
              </form>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No feedback found.</p>
      <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalRecords > $page * $limit): ?>
      <div class="see-more-container">
        <a href="?page=<?php echo $page + 1; ?>&subject=<?php echo urlencode($_GET['subject'] ?? ''); ?>&date=<?php echo urlencode($_GET['date'] ?? ''); ?>&sort=<?php echo urlencode($sort); ?>" class="see-more">See More</a>
      </div>
    <?php endif; ?>

    <div class="back-button-container">
      <a href="../../UHab/admin/dashboard.php" class="back-button">← Back to Dashboard</a>
    </div>


  </div>
</body>
</html>

<?php $conn->close(); ?>
