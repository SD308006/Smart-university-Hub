<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$con = mysqli_connect("localhost", "root", "", "university_hub");
if (!$con) {
    die("Database connection failed");
}

$student_id = $_SESSION['student_id'];

$query = "SELECT name, email, dob, address FROM user_cred WHERE id='$student_id'";
$result = mysqli_query($con, $query);
$student = mysqli_fetch_assoc($result);


// Fetch profile & cover images
$profile_q = "SELECT profile_image, cover_image 
              FROM student_profile 
              WHERE student_id='$student_id'";

$profile_r = mysqli_query($con, $profile_q);

if (mysqli_num_rows($profile_r) == 1) {
    $profileData = mysqli_fetch_assoc($profile_r);
} else {
    // Create empty row if not exists
    mysqli_query($con, "INSERT INTO student_profile (student_id) VALUES ('$student_id')");
    $profileData = ['profile_image' => null, 'cover_image' => null];
}



// Academic Info and update Bio


include($_SERVER['DOCUMENT_ROOT'] . "/Final_year/student_side/db_connect.php");

$student_id = $_SESSION['student_id'];

/* ensure profile row exists */
$check = mysqli_query($con,
    "SELECT id FROM student_profile WHERE student_id = $student_id");

if (mysqli_num_rows($check) == 0) {
    mysqli_query($con,
        "INSERT INTO student_profile (student_id) VALUES ($student_id)");
}

/* fetch profile data */
$result = mysqli_query($con,
    "SELECT * FROM student_profile WHERE student_id = $student_id");

$profile = mysqli_fetch_assoc($result);




// Portfolio

include($_SERVER['DOCUMENT_ROOT'] . "/Final_year/student_side/db_connect.php");

$student_id = $_SESSION['student_id'];



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile | University Hub</title>

    <!-- CSS -->
    <link rel="stylesheet" href="stdpr.css">
    <!--<link rel="stylesheet" href="stdpr-images.css">-->


    <!-- Icons -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="stdpr-wrapper">

    <!-- COVER SECTION -->
    <div class="stdpr-cover cover-click">
        <!-- BACK BUTTON -->
        <a href="../student/access.php" class="stdpr-back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>

        <?php if ($profileData['cover_image']) { ?>
            <img src="uploads/cover/<?php echo $profileData['cover_image']; ?>" alt="Cover">
        <?php } else { ?>
            <div class="no-cover-text">No Cover Picture</div>
        <?php } ?>

        <button class="stdpr-btn cover-change-btn">Change Cover</button>

        <form id="coverForm" action="upload_cover.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="cover_image" id="coverInput" hidden>
        </form>

    </div>


    <!-- PROFILE HEADER -->
    <div class="stdpr-header">

        <div class="stdpr-profile-pic profile-click">

        <?php if ($profileData['profile_image']) { ?>
            <img src="uploads/profile/<?php echo $profileData['profile_image']; ?>" alt="Profile">
        <?php } else { ?>
            <div class="no-profile-text">No Profile</div>
        <?php } ?>

        <i class="fas fa-camera profile-camera"></i>

        <form id="profileForm" action="upload_profile.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_image" id="profileInput" hidden>
        </form>

    </div>


        <div class="stdpr-basic-info">
            <h2><?php echo htmlspecialchars($student['name']); ?></h2>

            <p>
                <i class="fas fa-cake-candles"></i>
                <?php echo htmlspecialchars($student['dob']); ?>
            </p>

            <p>
                <i class="fas fa-envelope"></i>
                <?php echo htmlspecialchars($student['email']); ?>
            </p>

            <p>
                <i class="fas fa-location-dot"></i>
                <?php echo htmlspecialchars($student['address']); ?>
            </p>
        </div>


    </div>

    <!-- MAIN CONTENT -->
    <div class="stdpr-main">

        <!-- LEFT PANEL -->
        <div class="stdpr-left">

            <div class="stdpr-card">
                <h3>Academic Information</h3>
                <p><b>Department</b><br>
                <?= htmlspecialchars($profile['department'] ?? 'Not set') ?>
                </p>

                <p><b>Current Semester</b><br>
                <?= htmlspecialchars($profile['semester'] ?? 'Not set') ?>
                </p>

                <button class="stdpr-btn-outline" onclick="openAcademicModal()">
                    Update Info
                </button>

            </div>

            <div class="stdpr-card">
                <h3>About</h3>
                <p><?= nl2br(htmlspecialchars($profile['bio'] ?? 'No bio yet')) ?></p>

                <button class="stdpr-btn-outline" onclick="openBioModal()">
                    Edit Bio
                </button>

            </div>

        </div>




    <!-- MODAL for UPDATE INFO -->


<div class="stdpr-modal" id="academicModal">
    <div class="stdpr-modal-box">
        <h3>Update Academic Information</h3>

        <form method="POST" action="update_academic.php">

            <label>Department</label>
            <input type="text" name="department" required>

            <label>Current Semester</label>
            <select name="semester" required>
                <option value="">Select Semester</option>
                <option>1st Semester</option>
                <option>2nd Semester</option>
                <option>3rd Semester</option>
                <option>4th Semester</option>
                <option>5th Semester</option>
                <option>6th Semester</option>
                <option>7th Semester</option>
                <option>8th Semester</option>
            </select>

            <div class="stdpr-modal-actions">
                <button type="button" onclick="closeAcademicModal()">Cancel</button>
                <button type="submit" class="stdpr-btn-fill">Save</button>
            </div>

        </form>
    </div>
</div>







    <!-- MODAL for EDIT BIO -->

<div class="stdpr-modal" id="bioModal">
    <div class="stdpr-modal-box">
        <h3>Edit Bio</h3>

        <form method="POST" action="update_bio.php">

            <textarea name="bio" maxlength="1000"
                placeholder="Write your bio..." required></textarea>

            <div class="stdpr-modal-actions">
                <button type="button" onclick="closeBioModal()">Cancel</button>
                <button type="submit" class="stdpr-btn-fill">Save</button>
            </div>

        </form>
    </div>
</div>






        <!-- RIGHT PANEL -->
        <div class="stdpr-right">

            <div class="stdpr-portfolio-head">
                <h3>Projects Portfolio</h3>
                <button class="stdpr-btn" onclick="openProjectModal()">+ Add Project</button>
            </div>

            <?php include "add_project.php"; ?>

            <div class="stdpr-projects">
            <?php
            $result = mysqli_query($con,
                "SELECT * FROM student_projects 
                WHERE student_id = $student_id 
                ORDER BY created_at DESC");

            while ($project = mysqli_fetch_assoc($result)) {
            ?>
                <div class="stdpr-project-card">

                    <img src="uploads/thumbnails/<?= htmlspecialchars($project['thumbnail']) ?>">

                    <div class="stdpr-project-body">
                        <h4><?= htmlspecialchars($project['title']) ?></h4>
                        <p><?= htmlspecialchars($project['description']) ?></p>
                    </div>

                    <div class="stdpr-project-actions">
                        <a href="view_project.php?id=<?= $project['id'] ?>" class="stdpr-action-btn">
                            View
                        </a>

                        <a href="delete_project.php?id=<?= $project['id'] ?>" 
                            class="stdpr-action-btn delete"
                            onclick="return confirm('Delete this project?')">
                            Delete
                        </a>
                    </div>


                </div>

            <?php } ?>
            </div>


              
             

            <!-- ACTIVITIES -->
            <div class="stdpr-activities">
                <h3>See Your Activities</h3>

                <a href="/Final_year/student_side/feedback/feedback_history.php" 
                    class="stdpr-big-btn">
                        Feedback
                </a>

                <a href="/Final_year/student_side/Polls/submit_vote.php" 
                    class="stdpr-big-btn">
                        Polls
                </a>

                <a href="/Final_year/student_side/jobs/job_history.php" 
                    class="stdpr-big-btn">
                Job & Application
                </a>
            </div>


        </div>

    </div>

</div>

<!-- JS -->


<!-- JS for Portfolio -->

<script>
function openProjectModal() {
    document.getElementById("projectModal").style.display = "flex";
}
function closeProjectModal() {
    document.getElementById("projectModal").style.display = "none";
}
</script>








<script src="stdpr.js"></script>
<!--<script src="stdpr-images.js"></script>-->

</body>
</html>
