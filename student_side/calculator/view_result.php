<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost","root","","university_hub");
if($conn->connect_error){
    http_response_code(500);
    echo json_encode(["error"=>"DB error"]);
    exit;
}

$reg = $_GET['reg'] ?? '';
if(!$reg){
    http_response_code(400);
    echo json_encode(["error"=>"Enter Registration number"]);
    exit;
}

$digits = preg_replace('/\D/','',$reg);
if(strlen($digits) < 12){
    http_response_code(400);
    echo json_encode(["error"=>"Registration number must contain at least 12 digits"]);
    exit;
}
$last12 = substr($digits, -12);

/* ---------- STUDENT ---------- */
$stmt = $conn->prepare(
    "SELECT * FROM students WHERE RIGHT(registration_no,12)=?"
);
$stmt->bind_param("s",$last12);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows === 0){
    echo json_encode(["error"=>"Student not found"]);
    exit;
}
$student = $res->fetch_assoc();
$student_id = $student['id'];

/* ---------- SEMESTERS ---------- */
$stmt = $conn->prepare(
    "SELECT id, semester_name, total_credits, semester_gpa
     FROM semesters
     WHERE student_id=?
     ORDER BY semester_name ASC"
);
$stmt->bind_param("i",$student_id);
$stmt->execute();
$res = $stmt->get_result();

$totalCredits = 0;
$totalPoints  = 0;
$semesters = [];

while($s = $res->fetch_assoc()){
    $stmt2 = $conn->prepare(
        "SELECT course_code, course_title, credit, grade_point
         FROM courses WHERE semester_id=?"
    );
    $stmt2->bind_param("i",$s['id']);
    $stmt2->execute();
    $coursesRes = $stmt2->get_result();

    $courses = [];
    while($c = $coursesRes->fetch_assoc()){
        $courses[] = $c;
    }

    $s['courses'] = $courses;

    $totalCredits += $s['total_credits'];
    $totalPoints  += $s['total_credits'] * $s['semester_gpa'];

    $semesters[] = $s;
}

$overall = $totalCredits ? round($totalPoints / $totalCredits, 2) : 0;

echo json_encode([
    "student"       => $student,
    "semesters"     => $semesters,
    "overall_cgpa"  => $overall
]);
