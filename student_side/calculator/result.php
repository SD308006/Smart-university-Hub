<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}

require('../student/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>University Result System</title>
<link rel="stylesheet" href="../student/style.css">
<link rel="stylesheet" href="../css/command.css">
<style>

/* ================= GENERAL ================= */
body {
    background: #e9eef3;
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #1c1e21;
    margin: 0;
    padding: 0;
}

/* ================= CARD (GLASS + NEUMORPHISM) ================= */
.card {
    background: hsla(193, 57%, 89%, 0.85);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.07), 0 6px 10px rgba(0,0,0,0.05);
    padding: 2rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(241, 8, 8, 0.12), 0 8px 15px rgba(0,0,0,0.08);
}

/* ================= HEADINGS ================= */
h4, h5 {
    font-weight: 700;
    color: #0d6efd;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

/* ================= FORM ELEMENTS ================= */
.form-control, .form-select {
    border-radius: 12px;
    border: none;
    padding: 0.6rem 1rem;
    box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}
.form-control:focus, .form-select:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(13,110,253,0.25);
}

/* ================= TABLE ================= */
.table {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(233, 62, 62, 0.05);
}
.table th, .table td {
    vertical-align: middle !important;
    padding: 0.75rem 1rem;
}
.table thead {
    background: linear-gradient(90deg, #0d6efd, #3b82f6);
    color: #1b0f0f;
    font-weight: 600;
}
.table tbody tr:hover {
    background: rgba(13,110,253,0.05);
    transform: scale(1.01);
    transition: 0.2s;
}

/* ================= BUTTONS ================= */
.btn {
    border-radius: 12px;
    padding: 0.55rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
.btn-success {
    background: linear-gradient(135deg, #28a745, #198754);
    color: #fff;
}
.btn-success:hover {
    background: linear-gradient(135deg, #198754, #28a745);
    transform: translateY(-2px);
}
.btn-primary {
    background: linear-gradient(135deg, #0d6efd, #3b82f6);
    color: #fff;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #3b82f6, #0d6efd);
    transform: translateY(-2px);
}
.btn-warning {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    color: #212529;
}
.btn-warning:hover {
    background: linear-gradient(135deg, #e0a800, #ffc107);
    transform: translateY(-2px);
}
.btn-danger {
    background: linear-gradient(135deg, #dc3545, #b02a37);
    color: #fff;
}
.btn-danger:hover {
    background: linear-gradient(135deg, #b02a37, #dc3545);
    transform: translateY(-2px);
}
.btn-dark {
    background: linear-gradient(135deg, #343a40, #212529);
    color: #fff;
}
.btn-dark:hover {
    background: linear-gradient(135deg, #212529, #343a40);
    transform: translateY(-2px);
}

/* ================= ALERTS ================= */
.alert {
    border-radius: 12px;
    padding: 1rem 1.5rem;
    font-weight: 500;
    font-size: 0.95rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* ================= CONTAINER ================= */
.container {
    max-width: 1200px;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
    .row > [class^="col-"] {
        margin-bottom: 1rem;
    }
    .d-flex.gap-2 {
        flex-direction: column !important;
    }
    .ms-auto {
        margin-left: 0 !important;
    }
}


</style>
</head>
<body>

<div class="container my-4">
<div class="card shadow p-4">
<h4 class="text-center mb-4">Semester Result Management System</h4>

<!-- Student Info -->
<div class="row mb-3">
  <div class="col-md-4">
    <label class="form-label">Student Name</label>
    <input id="name" class="form-control">
  </div>
  <div class="col-md-4">
    <label class="form-label">Registration No</label>
    <input id="reg" class="form-control">
  </div>
  <div class="col-md-4">
    <label class="form-label">Semester</label>
    <input id="semester" class="form-control" placeholder="SPRING-2024">
  </div>
</div>

<!-- Course Table -->
<table class="table table-bordered text-center" id="courseTable">
<thead class="table-primary">
<tr>
<th>Code</th>
<th>Title</th>
<th>Credit</th>
<th>Grade</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<tr>
<td><input class="form-control"></td>
<td><input class="form-control"></td>
<td><input type="number" step="0.5" class="form-control"></td>
<td>
<select class="form-select">
<option value="">Select</option>
<option value="4.00">A+</option><option value="3.75">A</option>
<option value="3.50">A-</option><option value="3.25">B+</option>
<option value="3.00">B</option><option value="2.75">B-</option>
<option value="2.50">C+</option><option value="2.25">C</option>
<option value="2.00">D</option><option value="0.00">F</option>
</select>
</td>
<td><button class="btn btn-danger btn-sm" onclick="removeRow(this)">Remove</button></td>
</tr>
</tbody>
</table>

<!-- Buttons -->
<div class="d-flex gap-2">
<button class="btn btn-success" onclick="addCourse()">Add Course</button>
<button class="btn btn-primary" onclick="calculateGPA()">Calculate Semester GPA</button>
<button class="btn btn-warning ms-auto" onclick="saveSemester()">Save Semester</button>
</div>

<!-- Result Box -->
<div class="alert alert-info mt-4" id="resultBox">Semester result will appear here</div>

<hr>

<!-- View Previous -->
<div class="d-flex gap-2">
<button class="btn btn-dark" onclick="viewResult()">View Previous Semesters & Overall CGPA</button>
</div>
<div id="history" class="mt-4"></div>

</div>
</div>

<script>
let semesterGPA = 0, semesterCredits = 0;

// Add a new course row
function addCourse() {
  let r = document.querySelector("#courseTable tbody").insertRow();
  r.innerHTML = `
    <td><input class="form-control"></td>
    <td><input class="form-control"></td>
    <td><input type="number" step="0.5" class="form-control"></td>
    <td>
      <select class="form-select">
        <option value="">Select</option>
        <option value="4.00">A+</option><option value="3.75">A</option>
        <option value="3.50">A-</option><option value="3.25">B+</option>
        <option value="3.00">B</option><option value="2.75">B-</option>
        <option value="2.50">C+</option><option value="2.25">C</option>
        <option value="2.00">D</option><option value="0.00">F</option>
      </select>
    </td>
    <td><button class="btn btn-danger btn-sm" onclick="removeRow(this)">Remove</button></td>`;
}

// Remove a course row
function removeRow(btn) { btn.closest("tr").remove(); }

// Validate student data before calculation or saving
function validateStudent() {
  let name = document.getElementById("name").value.trim();
  let reg = document.getElementById("reg").value.trim();
  let semester = document.getElementById("semester").value.trim();

  if (!name || !reg || !semester) { alert("Name, Reg No & Semester required"); return false; }
  if (name.split(" ").length < 2) { alert("Full name must have at least 2 words"); return false; }
  if (reg.length < 12) { alert("Registration number must be at least 12 characters"); return false; }

  if (!/^(SPRING|FALL|SUMMER)-\d{4}$/i.test(semester)) {
    alert("Semester must be SPRING-YYYY, FALL-YYYY, SUMMER-YYYY"); return false;
  }
  return true;
}

// Calculate GPA
function calculateGPA() {
  if (!validateStudent()) return;

  let rows = document.querySelectorAll("#courseTable tbody tr");
  let totalCredits = 0, totalPoints = 0;

  for (let r of rows) {
    let credit = parseFloat(r.cells[2].querySelector("input").value);
    let grade = parseFloat(r.cells[3].querySelector("select").value);
    if (isNaN(credit) || isNaN(grade) || credit <= 0) { alert("Positive credit & grade required"); return; }
    totalCredits += credit;
    totalPoints += credit * grade;
  }

  if (totalCredits === 0) { alert("Enter valid course data"); return; }

  semesterCredits = totalCredits;
  semesterGPA = (totalPoints / totalCredits).toFixed(2);
  document.getElementById("resultBox").innerHTML = `<strong>Semester GPA:</strong> ${semesterGPA}<br><strong>Total Credits:</strong> ${semesterCredits}`;
}

// Save semester
function saveSemester() {
  if (!validateStudent()) return;
  if (semesterCredits === 0) { alert("Calculate GPA first"); return; }

  let courses = [];
  document.querySelectorAll("#courseTable tbody tr").forEach(r => {
    let c = {
      code: r.cells[0].querySelector("input").value.trim(),
      title: r.cells[1].querySelector("input").value.trim(),
      credit: parseFloat(r.cells[2].querySelector("input").value),
      grade: parseFloat(r.cells[3].querySelector("select").value)
    };
    if (c.code && !isNaN(c.credit) && !isNaN(c.grade)) courses.push(c);
  });

  fetch("save_semester.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      name: document.getElementById("name").value,
      reg: document.getElementById("reg").value,
      semester: document.getElementById("semester").value,
      courses: courses
    })
  })
  .then(r => r.json())
  .then(d => {
    if (d.error) { alert(d.error); }
    else { alert("Semester saved successfully!"); viewResult(); }
  });
}

// View previous semesters and overall CGPA (based on last 13 digits only)
function viewResult() {
  let reg = document.getElementById("reg").value.trim();
  if (!reg) return;

  fetch(`view_result.php?reg=${encodeURIComponent(reg)}`)
    .then(r => r.json())
    .then(d => {
      if (d.error) {
        document.getElementById("history").innerHTML = `<div class="alert alert-danger">${d.error}</div>`;
        return;
      }

      let html = `<h5>Previous Semesters</h5>`;
      d.semesters.forEach((s) => {
        html += `<div class="card mb-2 p-2">
        <strong>${s.semester_name}</strong> | Credits: ${s.total_credits} | GPA: ${s.semester_gpa}
        <table class="table table-bordered mt-2"><tr><th>Code</th><th>Title</th><th>Credit</th><th>Grade</th></tr>`;
        s.courses.forEach(c => {
          html += `<tr><td>${c.course_code}</td><td>${c.course_title}</td><td>${c.credit}</td><td>${c.grade_point}</td></tr>`;
        });
        html += `</table></div>`;
      });
      html += `<div class="alert alert-success mt-2"><strong>Overall CGPA:</strong> ${d.overall_cgpa}</div>`;
      document.getElementById("history").innerHTML = html;
    });
}

// Auto-fetch previous semesters on blur of registration input
document.getElementById("reg").addEventListener("blur", () => { viewResult(); });

</script>
</body>
</html>
