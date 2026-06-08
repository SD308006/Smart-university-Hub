<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}
require '../../UHab/admin/inc/essentials.php';

// Only superadmin or poll manager can access
if (!isSuperAdmin() && !isPollManager()) {
    header('Location: ../../UHab/admin/dashboard.php');
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "university_hub";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

require '../../UHab/admin/inc/admin_sidebar.php';
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Polling System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="poll.css">
</head>
<body>
    <!-- Header -->
    <header class="poll-header text-center py-3 position-relative">
        <a href="../../UHab/admin/dashboard.php" class="btn btn-back">← Back</a>
        <h1>Polling System</h1>
    </header>

    <div class="container-fluid d-flex align-items-center" style="min-height: calc(100vh - 80px);">

    <div class="container-fluid d-flex align-items-center" style="min-height: calc(100vh - 200px);">
        <div class="row w-100 align-items-stretch">
            
            <!-- Left Panel: Create Poll -->
            <div class="col-md-4 mb-4 d-flex">
                <div class="card shadow-sm p-3 w-100 h-100">
                    <h4>Create New Poll</h4>
                    <form id="pollForm" method="POST">
                        <div class="mb-3">
                            <label for="title" class="form-label">Poll Title</label>
                            <input type="text" id="title" name="title" class="form-control" placeholder="write poll title here" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-flex justify-content-between align-items-center">
                                Options:
                                <button type="button" id="addOptionBtn" class="btn btn-sm btn-outline-primary" title="Add Option">+</button>
                            </label>
                            <div id="optionsContainer">
                                <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 1" required>
                                <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 2" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="3" placeholder="write poll description here"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" id="start_date" name="start_date" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" id="end_date" name="end_date" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Start Poll</button>
                    </form>
                </div>
            </div>

            <!-- Right Panel: Poll History -->
            <div class="col-md-8 mb-4 d-flex">
                <div class="card shadow-sm p-3 w-100 h-100">
                    <h4>Poll History</h4>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Actions</th>
                                <th>See Result</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $result = $conn->query("SELECT * FROM polls ORDER BY created_at DESC");

                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $status = "Closed";
                                    $badgeClass = "bg-secondary";
                                    $today = date("Y-m-d");

                                    if ($today >= $row['start_date'] && $today <= $row['end_date']) {
                                        $status = "Active";
                                        $badgeClass = "bg-success";
                                    }

                                    $reopenDisabled = ($status === "Active") ? "disabled style='opacity: 0.5; cursor: not-allowed;'" : "";

                                    echo "<tr>
                                        <td>{$row['title']}</td>
                                        <td><span class='badge {$badgeClass}'>{$status}</span></td>
                                        <td>
                                            <button class='btn btn-sm btn-warning reopen-btn' {$reopenDisabled} data-poll-id='{$row['poll_id']}'>Reopen</button>
                                            <button class='btn btn-sm btn-danger delete-btn' data-poll-id='{$row['poll_id']}'>Delete</button>
                                        </td>
                                        <td>
                                            <a href='see_result.php?id={$row['poll_id']}' class='btn btn-sm btn-primary'>See Result</a>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center'>No polls found</td></tr>";
                            }
                            ?>
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Reopen Modal -->
    <div id="reopenModal" class="modal fade" tabindex="-1" aria-labelledby="reopenModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form id="reopenForm">
            <div class="modal-header">
            <h5 class="modal-title" id="reopenModalLabel">Reopen Poll</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <input type="hidden" id="reopenPollId" name="poll_id" />
            <div class="mb-3">
                <label for="newStartDate" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="newStartDate" name="start_date" required />
            </div>
            <div class="mb-3">
                <label for="newEndDate" class="form-label">End Date</label>
                <input type="date" class="form-control" id="newEndDate" name="end_date" required />
            </div>
            </div>
            <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Done</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
        </div>
    </div>
    </div>


    <!-- Option adding script -->
    <script>
        const addOptionBtn = document.getElementById('addOptionBtn');
        const optionsContainer = document.getElementById('optionsContainer');

        addOptionBtn.addEventListener('click', () => {
            const currentOptions = optionsContainer.querySelectorAll('input[name="options[]"]');
            if (currentOptions.length < 3) {
                const newOptionNumber = currentOptions.length + 1;
                const input = document.createElement('input');
                input.type = 'text';
                input.name = 'options[]';
                input.className = 'form-control mb-2';
                input.placeholder = `Option ${newOptionNumber}`;
                input.required = true;
                optionsContainer.appendChild(input);

                if (currentOptions.length + 1 >= 3) {
                    addOptionBtn.style.display = 'none';
                }
            }
        });
    </script>

    <!-- AJAX form submit & popup -->
    <script>
        document.getElementById('pollForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('save_poll.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if (data.includes("success")) {
                    const popup = document.createElement('div');
                    popup.className = 'popup';
                    popup.innerText = 'Poll Created Successfully!';
                    document.body.appendChild(popup);
                    setTimeout(() => popup.remove(), 3000);
                    this.reset();
                } else {
                    alert("Error: " + data);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    </script>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> <!-- Add if not already included -->

    <script>
    const reopenModal = new bootstrap.Modal(document.getElementById('reopenModal'));

    document.querySelectorAll('.reopen-btn').forEach(button => {
        button.addEventListener('click', function() {
            const pollId = this.getAttribute('data-poll-id');
            document.getElementById('reopenPollId').value = pollId;

            document.getElementById('newStartDate').value = '';
            document.getElementById('newEndDate').value = '';

            reopenModal.show();
        });
    });


    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            const pollId = this.getAttribute('data-poll-id');
            if (confirm('Are you sure you want to delete this poll? This action cannot be undone.')) {
                fetch('delete_poll.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ poll_id: pollId })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('Poll deleted successfully!');
                        // Remove the row from the table
                        this.closest('tr').remove();
                    } else {
                        alert('Error deleting poll: ' + data.message);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Something went wrong during deletion.');
                });
            }
        });
    });



    // Handle reopen form submit
    document.getElementById('reopenForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const pollId = document.getElementById('reopenPollId').value;
        const startDate = document.getElementById('newStartDate').value;
        const endDate = document.getElementById('newEndDate').value;

        if (!startDate || !endDate) {
        alert('Please select both start and end dates.');
        return;
        }

        if (startDate > endDate) {
        alert('Start date cannot be after end date.');
        return;
        }

        fetch('reopen_poll.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ poll_id: pollId, start_date: startDate, end_date: endDate })
        })
        .then(res => res.json())
        .then(data => {
        if(data.success){
            alert('Poll reopened successfully!');
            location.reload(); // Refresh to show updated status
        } else {
            alert('Error: ' + data.message);
        }
        })
        .catch(err => {
        console.error(err);
        alert('Something went wrong.');
        });

        reopenModal.hide();
    });
    </script>

    </div>
</body>
</html>
