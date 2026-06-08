<?php
session_start();
include 'db.php';

$poll_id    = (int) $_POST['poll_id'];
$new_option = (int) $_POST['option_id'];
$student_id = (int) $_SESSION['student_id'];

/* --------------------------------------------------
   STEP 1: Check if student already voted in this poll
-------------------------------------------------- */
$check = $conn->prepare("
    SELECT option_id 
    FROM poll_votes 
    WHERE poll_id = ? AND student_id = ?
");
$check->bind_param("ii", $poll_id, $student_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {

    // Student already voted → get old option
    $row = $result->fetch_assoc();
    $old_option = (int) $row['option_id'];

    // If student selected a DIFFERENT option
    if ($old_option !== $new_option) {

        // Decrease old option vote
        $conn->query("
            UPDATE poll_options 
            SET votes = votes - 1 
            WHERE option_id = $old_option
        ");

        // Increase new option vote
        $conn->query("
            UPDATE poll_options 
            SET votes = votes + 1 
            WHERE option_id = $new_option
        ");

        // Update poll_votes table
        $update = $conn->prepare("
            UPDATE poll_votes 
            SET option_id = ?, vote_time = NOW() 
            WHERE poll_id = ? AND student_id = ?
        ");
        $update->bind_param("iii", $new_option, $poll_id, $student_id);
        $update->execute();
    }

    $message = "Your vote has been updated successfully!";

} else {

    /* -----------------------------------
       STEP 2: First-time vote
    ----------------------------------- */

    // Insert vote
    $insert = $conn->prepare("
        INSERT INTO poll_votes (poll_id, student_id, option_id, vote_time)
        VALUES (?, ?, ?, NOW())
    ");
    $insert->bind_param("iii", $poll_id, $student_id, $new_option);
    $insert->execute();

    // Increase option vote count
    $conn->query("
        UPDATE poll_options 
        SET votes = votes + 1 
        WHERE option_id = $new_option
    ");

    $message = "Your vote has been submitted successfully!";
}

echo "<script>
    alert('$message');
    window.location='index.php?tab=history';
</script>";
?>
