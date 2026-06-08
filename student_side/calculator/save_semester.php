<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost","root","","university_hub");
if($conn->connect_error){
    http_response_code(500);
    die(json_encode(["error"=>"DB connection failed"]));
}

$data = json_decode(file_get_contents("php://input"), true);

$name     = trim($data['name'] ?? '');
$reg      = trim($data['reg'] ?? '');
$semester = trim($data['semester'] ?? '');
$courses  = $data['courses'] ?? [];

/* ---------- BASIC VALIDATION ---------- */
if(!$name || !$reg || !$semester || empty($courses)){
    http_response_code(400);
    echo json_encode(["error"=>"All fields required"]);
    exit;
}

if(str_word_count($name) < 2){
    http_response_code(400);
    echo json_encode(["error"=>"Full name must have at least 2 words"]);
    exit;
}

/* ---------- LAST 12 DIGIT REG ---------- */
$numericReg = preg_replace('/\D/','',$reg);
$last12 = substr($numericReg, -12);

if(strlen($last12) < 12){
    http_response_code(400);
    echo json_encode(["error"=>"Registration number must have at least 12 digits"]);
    exit;
}

/* ---------- SEMESTER FORMAT ---------- */
if(!preg_match('/^(SPRING|FALL|SUMMER)-\d{4}$/i', $semester)){
    http_response_code(400);
    echo json_encode(["error"=>"Semester must be SPRING-YYYY, FALL-YYYY, SUMMER-YYYY"]);
    exit;
}

/* ---------- STUDENT CHECK (LAST 12 DIGIT MATCH) ---------- */
$stmt = $conn->prepare(
    "SELECT id, name FROM students WHERE RIGHT(registration_no,12)=?"
);
$stmt->bind_param("s", $last12);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows > 0){
    $student = $res->fetch_assoc();
    $student_id = $student['id'];

    if(strtolower($student['name']) !== strtolower($name)){
        http_response_code(400);
        echo json_encode(["error"=>"This registration number already exists with another name"]);
        exit;
    }
}else{
    $stmt = $conn->prepare(
        "INSERT INTO students(name, registration_no) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $name, $reg);
    $stmt->execute();
    $student_id = $stmt->insert_id;
}

/* ---------- PREVENT DUPLICATE SEMESTER ---------- */
$stmt = $conn->prepare(
    "SELECT id FROM semesters WHERE student_id=? AND semester_name=?"
);
$stmt->bind_param("is", $student_id, $semester);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows > 0){
    http_response_code(400);
    echo json_encode(["error"=>"Semester already saved"]);
    exit;
}

/* ---------- GPA CALCULATION ---------- */
$totalCredits = 0;
$totalPoints  = 0;

foreach($courses as $c){
    $code   = trim($c['code'] ?? '');
    $title  = trim($c['title'] ?? '');
    $credit = floatval($c['credit'] ?? 0);
    $grade  = floatval($c['grade'] ?? 0);

    if(!$code || !$title){
        http_response_code(400);
        echo json_encode(["error"=>"Course code and title required"]);
        exit;
    }

    if($credit <= 0){
        http_response_code(400);
        echo json_encode(["error"=>"Credit must be positive"]);
        exit;
    }

    $totalCredits += $credit;
    $totalPoints  += $credit * $grade;
}

$gpa = round($totalPoints / $totalCredits, 2);

/* ---------- SAVE SEMESTER ---------- */
$stmt = $conn->prepare(
    "INSERT INTO semesters(student_id, semester_name, total_credits, semester_gpa)
     VALUES (?,?,?,?)"
);
$stmt->bind_param("isdd", $student_id, $semester, $totalCredits, $gpa);
$stmt->execute();
$semester_id = $stmt->insert_id;

/* ---------- SAVE COURSES ---------- */
$stmt = $conn->prepare(
    "INSERT INTO courses(semester_id, course_code, course_title, credit, grade_point)
     VALUES (?,?,?,?,?)"
);

foreach($courses as $c){
    $stmt->bind_param(
        "issdd",
        $semester_id,
        $c['code'],
        $c['title'],
        $c['credit'],
        $c['grade']
    );
    $stmt->execute();
}

echo json_encode([
    "status"=>"success",
    "semester_gpa"=>$gpa,
    "total_credits"=>$totalCredits
]);
