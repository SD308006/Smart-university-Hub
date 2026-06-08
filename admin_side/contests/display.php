<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}
require '../../UHab/admin/inc/essentials.php';
require 'db_config3.php';
require '../../UHab/admin/inc/admin_sidebar.php';

// Only superadmin or contest manager can access
if (!isSuperAdmin() && !isContestManager()) {
    header('Location: ../../UHab/admin/dashboard.php');
    exit;
}
// -----------------------------------
// Update status of contests in DB
mysqli_query($con,"
UPDATE contests 
SET status = 
CASE 
    WHEN NOW() < start_datetime THEN 'Upcoming'
    WHEN NOW() BETWEEN start_datetime AND end_datetime THEN 'Ongoing'
    ELSE 'Expired'
END
");

// -----------------------------------
// Add New Contest
if(isset($_POST['add_submit'])){
    $link = mysqli_real_escape_string($con,$_POST['link']);
    $description = mysqli_real_escape_string($con,$_POST['description']);
    $contact_number = mysqli_real_escape_string($con,$_POST['contact_number']);
    $start_datetime = $_POST['start_datetime'];
    $end_datetime = $_POST['end_datetime'];

    if(strtotime($end_datetime) <= strtotime($start_datetime)){
        echo "<script>alert('End datetime must be after Start datetime');</script>";
    } else {
        $duration_minutes = round((strtotime($end_datetime) - strtotime($start_datetime)) / 60);
        $status = "Upcoming";

        $sql = "INSERT INTO contests 
            (link, description, contact_number, start_datetime, end_datetime, duration_minutes, status)
            VALUES 
            ('$link','$description','$contact_number','$start_datetime','$end_datetime','$duration_minutes','$status')";
        mysqli_query($con,$sql);
        header("Location: display.php");
        exit;
    }
}

// -----------------------------------
// Update Contest
if(isset($_POST['update_submit'])){
    $id = (int)$_POST['update_id'];
    $link = mysqli_real_escape_string($con,$_POST['link']);
    $description = mysqli_real_escape_string($con,$_POST['description']);
    $contact_number = mysqli_real_escape_string($con,$_POST['contact_number']);
    $start_datetime = $_POST['start_datetime'];
    $end_datetime = $_POST['end_datetime'];

    if(strtotime($end_datetime) <= strtotime($start_datetime)){
        echo "<script>alert('End datetime must be after Start datetime');</script>";
    } else {
        $duration_minutes = round((strtotime($end_datetime) - strtotime($start_datetime)) / 60);
        $update_sql = "UPDATE contests SET 
            link='$link', 
            description='$description', 
            contact_number='$contact_number', 
            start_datetime='$start_datetime', 
            end_datetime='$end_datetime',
            duration_minutes='$duration_minutes'
            WHERE sr_no='$id'";
        mysqli_query($con,$update_sql);
        header("Location: display.php");
        exit;
    }
}

// -----------------------------------
// Fetch Contests
$sql = "SELECT * FROM contests ORDER BY start_datetime ASC";
$result = mysqli_query($con,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contest Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f0f4f7; font-family:Arial,sans-serif; }
.container { background:white; padding:30px; border-radius:12px; margin-top:40px; box-shadow:0 0 15px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#0d47a1; margin-bottom:30px; }
.badge-upcoming { background-color:#2196f3; }
.badge-ongoing { background-color:#4caf50; }
.badge-expired { background-color:#f44336; }
.btn-back { background:#306094; color:white; padding:8px 18px; border-radius:6px; text-decoration:none; margin-bottom:20px; display:inline-block;}
.btn-back:hover { background:#34587e; }
.table td, .table th { vertical-align: middle; text-align:center; }
/* ===== FIX: Main content sidebar er jonno space nibe ===== */
body {
  margin-left: 250px;
}

/* Mobile view */
@media (max-width: 768px) {
  body {
    margin-left: 0;
  }
}

</style>
</head>
<body>
<div class="container">

<a href="../../UHab/admin/dashboard.php" class="btn-back">⬅ Back to Dashboard</a>

<h2>Contest Management</h2>

<!-- Add Button -->
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">➕ Add Contest</button>

<table class="table table-bordered text-center">
<thead>
<tr>
<th>Sr</th>
<th>Link</th>
<th>Description</th>
<th>Contact</th>
<th>Start</th>
<th>End</th>
<th>Status</th>
<th>Time Left</th>
<th>Duration</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php $count=1; while($row=mysqli_fetch_assoc($result)): ?>
<tr>
<td><?= $count++ ?></td>
<td>
<a href="<?= htmlspecialchars($row['link']) ?>" target="_blank"><?= htmlspecialchars($row['link']) ?></a><br>
<button class="btn btn-sm btn-outline-primary mt-1" onclick="copyLink('<?= htmlspecialchars($row['link']) ?>')">📋 Copy</button>
<a href="<?= htmlspecialchars($row['link']) ?>" target="_blank" class="btn btn-sm btn-outline-success mt-1">🔗 Open</a>
</td>
<td><?= htmlspecialchars($row['description']) ?></td>
<td><a href="tel:<?= htmlspecialchars($row['contact_number']) ?>"><?= htmlspecialchars($row['contact_number']) ?></a></td>
<td><?= htmlspecialchars($row['start_datetime']) ?></td>
<td><?= htmlspecialchars($row['end_datetime']) ?></td>
<td><span class="badge" id="status-<?= $row['sr_no'] ?>"></span></td>
<td id="timeleft-<?= $row['sr_no'] ?>"></td>
<td><?= htmlspecialchars($row['duration_minutes']) ?> min</td>
<td>
<button class="btn btn-warning btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#updateModal" 
data-id="<?= $row['sr_no'] ?>" 
data-link="<?= htmlspecialchars($row['link']) ?>" 
data-description="<?= htmlspecialchars($row['description']) ?>" 
data-contact="<?= htmlspecialchars($row['contact_number']) ?>" 
data-start="<?= htmlspecialchars($row['start_datetime']) ?>" 
data-end="<?= htmlspecialchars($row['end_datetime']) ?>">✏️ Update</button>
<a href="delete.php?deleteid=<?= $row['sr_no'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">🗑️ Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content">
<form method="post">
<div class="modal-header"><h5>Add Contest</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<label>Link</label><input type="url" class="form-control" name="link" required>
<label>Description</label><textarea class="form-control" name="description"></textarea>
<label>Contact</label><input type="tel" class="form-control" name="contact_number">
<label>Start Date & Time</label><input type="datetime-local" class="form-control" name="start_datetime" required>
<label>End Date & Time</label><input type="datetime-local" class="form-control" name="end_datetime" required>
</div>
<div class="modal-footer"><button class="btn btn-primary w-100" name="add_submit">Add</button></div>
</form>
</div>
</div>
</div>

<!-- Update Modal -->
<div class="modal fade" id="updateModal">
<div class="modal-dialog">
<div class="modal-content">
<form method="post">
<input type="hidden" name="update_id" id="update_id">
<div class="modal-header"><h5>Update Contest</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<label>Link</label><input type="url" class="form-control" id="updateLink" name="link" required>
<label>Description</label><textarea class="form-control" id="updateDescription" name="description"></textarea>
<label>Contact</label><input type="tel" class="form-control" id="updateContactNumber" name="contact_number">
<label>Start Date & Time</label><input type="datetime-local" class="form-control" id="updateStart" name="start_datetime" required>
<label>End Date & Time</label><input type="datetime-local" class="form-control" id="updateEnd" name="end_datetime" required>
</div>
<div class="modal-footer"><button class="btn btn-primary w-100" name="update_submit">Update</button></div>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Copy link
function copyLink(link){ navigator.clipboard.writeText(link).then(()=>alert("Link copied!")); }

// Fill Update Modal
var updateModal = document.getElementById('updateModal');
updateModal.addEventListener('show.bs.modal', function(event){
    var button = event.relatedTarget;
    document.getElementById('update_id').value = button.dataset.id;
    document.getElementById('updateLink').value = button.dataset.link;
    document.getElementById('updateDescription').value = button.dataset.description;
    document.getElementById('updateContactNumber').value = button.dataset.contact;
    document.getElementById('updateStart').value = button.dataset.start.replace(' ','T');
    document.getElementById('updateEnd').value = button.dataset.end.replace(' ','T');
});

// Countdown & Status
<?php
mysqli_data_seek($result,0);
while($row=mysqli_fetch_assoc($result)):
?>
(function(){
    let start = new Date("<?= $row['start_datetime'] ?>");
    let end = new Date("<?= $row['end_datetime'] ?>");
    let statusElem = document.getElementById("status-<?= $row['sr_no'] ?>");
    let timeElem = document.getElementById("timeleft-<?= $row['sr_no'] ?>");

    function update(){
        let now = new Date();
        let diff, statusText;

        if(now < start){
            diff = start - now;
            statusText = "Upcoming";
            statusElem.className = "badge badge-upcoming";
        } else if(now >= start && now <= end){
            diff = end - now;
            statusText = "Ongoing";
            statusElem.className = "badge badge-ongoing";
        } else {
            diff = 0;
            statusText = "Expired";
            statusElem.className = "badge badge-expired";
        }

        statusElem.textContent = statusText;

        if(diff > 0){
            let d = Math.floor(diff / (1000*60*60*24));
            let h = Math.floor((diff%(1000*60*60*24))/(1000*60*60));
            let m = Math.floor((diff%(1000*60*60))/(1000*60));
            let s = Math.floor((diff%(1000*60))/1000);
            timeElem.textContent = 
                (d>0?d+"d ":"") + 
                (h>0?h+"h ":"") + 
                (m>0?m+"m ":"") + 
                (s>0?s+"s":"");
        } else {
            timeElem.textContent = "0s";
        }
    }

    update();
    setInterval(update,1000);
})();
<?php endwhile; ?>
</script>
</body>
</html>
