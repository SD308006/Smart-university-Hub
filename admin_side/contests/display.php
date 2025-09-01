<?php
require 'db_config3.php';

// Handle Add New Contest
if (isset($_POST['add_submit'])) {
    $link = mysqli_real_escape_string($con, $_POST['link']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $contact_number = mysqli_real_escape_string($con, $_POST['contact_number']);
    $contest_date = $_POST['contest_date'];

    $today = new DateTime();
    $contestDateObj = new DateTime($contest_date);
    $daysDiff = $today->diff($contestDateObj)->format('%r%a');

    if ($daysDiff > 0) {
        $status = "Upcoming";
    } elseif ($daysDiff == 0) {
        $status = "Ongoing";
    } else {
        $status = "Expired";
    }

    $sql = "INSERT INTO `contests` (link, description, contact_number, contest_date, status)
            VALUES ('$link', '$description', '$contact_number', '$contest_date', '$status')";
    $result = mysqli_query($con, $sql);

    if ($result) {
        header('Location: display.php');
        exit;
    } else {
        echo "Error: " . mysqli_error($con);
    }
}

// Handle Update Contest
if (isset($_POST['update_submit'])) {
    $id = $_POST['update_id'];
    $link = mysqli_real_escape_string($con, $_POST['link']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $contact_number = mysqli_real_escape_string($con, $_POST['contact_number']);
    $contest_date = $_POST['contest_date'];

    $today = new DateTime();
    $contestDateObj = new DateTime($contest_date);
    $daysDiff = $today->diff($contestDateObj)->format('%r%a');

    if ($daysDiff > 0) {
        $status = "Upcoming";
    } elseif ($daysDiff == 0) {
        $status = "Ongoing";
    } else {
        $status = "Expired";
    }

    $update_sql = "UPDATE contests 
                   SET link = '$link', 
                       description = '$description', 
                       contact_number = '$contact_number', 
                       contest_date = '$contest_date', 
                       status = '$status' 
                   WHERE sr_no = '$id'";
    if (mysqli_query($con, $update_sql)) {
        header('Location: display.php');
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contest Link Dashboard - Admin</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <style>
    body { background-color: #bbc5d3ff; font-size: 16px; }
    .container { background: white; padding: 30px; border-radius: 12px; margin-top: 40px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
    h2 { color: #0d47a1; font-weight: bold; margin-bottom: 30px; text-align: center; }
    table th { background-color: #e3f2fd; color: #0d47a1; cursor: pointer; }
    table td, table th { vertical-align: middle; }
    .badge-upcoming { background-color: #2196f3; }
    .badge-ongoing { background-color: #4caf50; }
    .badge-expired { background-color: #f44336; }
    .btn-back { background-color: #306094ff; color: white; border: none; padding: 8px 18px; border-radius: 6px; font-weight: 500; text-decoration: none; }
    .btn-back:hover { background-color: #34587eff; color: white; }
    #searchInput { max-width: 300px; }

    /* Modal style improvements */
    .modal-header {
      background-color: #4a74b3ff;
      color: white;
      border-bottom: none;
    }

    .modal-footer {
      border-top: none;
    }

    .modal-content {
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    /* Button hover in modal footer */
    .modal-footer button.btn-primary:hover {
      background-color: #08306b;
      border-color: #08306b;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Contest Management</h2>
    <a href="../../UHab/admin/dashboard.php" class="btn-back">⬅ Back to Dashboard</a>
  </div>

  <div class="d-flex justify-content-between mb-3">
    <a href="display.php#addModal" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">➕ Add New</a>
    <input type="text" id="searchInput" class="form-control" placeholder="Search..." onkeyup="searchTable()" />
  </div>

  <table class="table table-bordered table-hover text-center align-middle" id="contestTable">
    <thead>
      <tr>
        <th onclick="sortTable(0)">Sr No</th>
        <th onclick="sortTable(1)">Link</th>
        <th onclick="sortTable(2)">Description</th>
        <th onclick="sortTable(3)">Contact Number</th>
        <th onclick="sortTable(4)">Contest Date</th>
        <th>Status</th>
        <th>Days Left</th>
        <th>Operations</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = "SELECT * FROM `contests` ORDER BY contest_date ASC";
      $result = mysqli_query($con, $sql);
      $counter = 1;
      $today = new DateTime();

      if ($result) {
          while ($row = mysqli_fetch_assoc($result)) {
              $sr_no = $row['sr_no'];
              $link = $row['link'];
              $description = $row['description'];
              $contact_number = $row['contact_number'];
              $contest_date = $row['contest_date'];

              $dateObj = new DateTime($contest_date);
              $daysLeft = $today->diff($dateObj)->format('%r%a');

              if ($daysLeft > 0) {
                  $status = "Upcoming";
                  $badge = "badge-upcoming";
              } elseif ($daysLeft == 0) {
                  $status = "Ongoing";
                  $badge = "badge-ongoing";
              } else {
                  $status = "Expired";
                  $badge = "badge-expired";
              }

              echo '<tr>
                <td>'.$counter.'</td>
                <td>
                  <a href="'.$link.'" target="_blank">'.htmlspecialchars($link).'</a><br>
                  <button class="btn btn-sm btn-outline-primary mt-1" onclick="copyLink(\''.htmlspecialchars($link).'\')">📋 Copy</button>
                  <a href="'.$link.'" target="_blank" class="btn btn-sm btn-outline-success mt-1">🔗 Open</a>
                </td>
                <td>'.htmlspecialchars($description).'</td>
                <td><a href="tel:'.$contact_number.'">'.$contact_number.'</a></td>
                <td>'.$contest_date.'</td>
                <td><span class="badge '.$badge.'">'.$status.'</span></td>
                <td>'.($daysLeft >= 0 ? $daysLeft . " days" : "Passed").'</td>
                <td>
                  <button
                    class="btn btn-sm btn-warning me-1 mb-2"
                    data-bs-toggle="modal"
                    data-bs-target="#updateModal"
                    data-id="'.$sr_no.'"
                    data-link="'.htmlspecialchars($link).'"
                    data-description="'.htmlspecialchars($description).'"
                    data-contact="'.$contact_number.'"
                    data-date="'.$contest_date.'"
                  >✏️ Update</button>
                  <a href="delete.php?deleteid='.$sr_no.'" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">🗑️ Delete</a>
                </td>
              </tr>';
              $counter++;
          }
      }
      ?>
    </tbody>
  </table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" class="p-4">
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabel">Add New Contest</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="addLink" class="form-label">Contest Link</label>
            <input type="url" class="form-control" id="addLink" name="link" placeholder="https://example.com" required />
          </div>
          <div class="mb-3">
            <label for="addDescription" class="form-label">Description</label>
            <textarea class="form-control" id="addDescription" name="description" rows="3"></textarea>
          </div>
          <div class="mb-3">
            <label for="addContactNumber" class="form-label">Contact Number</label>
            <input type="tel" class="form-control" id="addContactNumber" name="contact_number" placeholder="+880**********" />
          </div>
          <div class="mb-3">
            <label for="addContestDate" class="form-label">Contest Date</label>
            <input type="date" class="form-control" id="addContestDate" name="contest_date" required />
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="add_submit" class="btn btn-primary w-100">➕ Add Contest</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Update Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" class="p-4">
        <div class="modal-header">
          <h5 class="modal-title" id="updateModalLabel">Update Contest</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="update_id" id="update_id" />
          <div class="mb-3">
            <label for="updateLink" class="form-label">Contest Link</label>
            <input type="url" class="form-control" id="updateLink" name="link" required />
          </div>
          <div class="mb-3">
            <label for="updateDescription" class="form-label">Description</label>
            <textarea class="form-control" id="updateDescription" name="description" rows="3" ></textarea>
          </div>
          <div class="mb-3">
            <label for="updateContactNumber" class="form-label">Contact Number</label>
            <input type="tel" class="form-control" id="updateContactNumber" name="contact_number" placeholder="+880**********" />
          </div>
          <div class="mb-3">
            <label for="updateContestDate" class="form-label">Contest Date</label>
            <input type="date" class="form-control" id="updateContestDate" name="contest_date" required />
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update_submit" class="btn btn-primary w-100">Update Contest</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
></script>

<script>
  // Copy link function
  function copyLink(link) {
    navigator.clipboard.writeText(link).then(() => {
      alert("Link copied to clipboard!");
    });
  }

  // Search function
  function searchTable() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let rows = document.querySelectorAll("#contestTable tbody tr");
    rows.forEach((row) => {
      let text = row.innerText.toLowerCase();
      row.style.display = text.includes(input) ? "" : "none";
    });
  }

  // Sort function
  function sortTable(n) {
    let table = document.getElementById("contestTable");
    let switching = true;
    let dir = "asc";
    let switchcount = 0;

    while (switching) {
      switching = false;
      let rows = table.rows;
      for (let i = 1; i < rows.length - 1; i++) {
        let shouldSwitch = false;
        let x = rows[i].getElementsByTagName("TD")[n] || rows[i].getElementsByTagName("TH")[n];
        let y = rows[i + 1].getElementsByTagName("TD")[n] || rows[i + 1].getElementsByTagName("TH")[n];

        if (dir === "asc" && x.innerText.toLowerCase() > y.innerText.toLowerCase()) {
          shouldSwitch = true;
          break;
        } else if (dir === "desc" && x.innerText.toLowerCase() < y.innerText.toLowerCase()) {
          shouldSwitch = true;
          break;
        }
      }
      if (shouldSwitch) {
        rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
        switching = true;
        switchcount++;
      } else {
        if (switchcount === 0 && dir === "asc") {
          dir = "desc";
          switching = true;
        }
      }
    }
  }

  // Fill the update modal with data from the button's data attributes
  var updateModal = document.getElementById('updateModal');
  updateModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    document.getElementById('update_id').value = button.getAttribute('data-id');
    document.getElementById('updateLink').value = button.getAttribute('data-link');
    document.getElementById('updateDescription').value = button.getAttribute('data-description');
    document.getElementById('updateContactNumber').value = button.getAttribute('data-contact');
    document.getElementById('updateContestDate').value = button.getAttribute('data-date');
  });

  // Reset Add Modal form on close
  var addModal = document.getElementById('addModal');
  addModal.addEventListener('hidden.bs.modal', function () {
    this.querySelector('form').reset();
  });

  // Focus first input on Add Modal open
  addModal.addEventListener('shown.bs.modal', function () {
    this.querySelector('input[name="link"]').focus();
  });
</script>

</body>
</html>
