<?php
// Only start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// This is the login page - don't redirect if already logged in
// Let users see the login page even if they're logged in
require("header.php");

?>

<!DOCTYPE html>
<html lang="en">

<body>

  <section class="hero">
    <img src="../imaages/ver.png" alt="Hero Background" class="hero-bg">
    <div class="overlay"></div>
    <div class="hero-text">
        <h1>Start Your Beautiful <br><span>And Bright Future</span></h1>
        <p>There are many variations of passages of Lorem Ipsum available but the majority have suffered alteration.</p>
        <a href="#" class="btn-secondary">Learn More</a>
    </div>
  </section>


  <section class="features">
    <h2 class="features-heading">Our Key Features</h2>
  
    <div class="feature-box">
        <h3>01</h3>
        <h4>Job Facility</h4>
        <p>Available for all students based on merit</p>
    </div>
    <div class="feature-box">
        <h3>02</h3>
        <h4>Skilled Lecturers</h4>
        <p>Experienced teachers from various fields</p>
    </div>
    <div class="feature-box">
        <h3>03</h3>
        <h4>Book Library Facility</h4>
        <p>All subjects books accessible anytime</p>
    </div>
    <div class="feature-box">
        <h3>04</h3>
        <h4>Affordable Price</h4>
        <p>Flexible and affordable tuition fees</p>
    </div>
  </section>


  <section class="about">
  <div class="about-left">
    <div class="image-grid">
      <img src="../imaages/prize.jpg" alt="Prize">
      <img src="../imaages/labw.jpg" alt="Lab">
      <img src="../imaages/people.jpg" alt="People">
      <img src="../imaages/Extra.jpg" alt="Extra">
    </div>
  </div>

  <div class="about-right">
    <h2 class="about-heading">Our Education System Inspires You More.</h2>
    <p>
      There are many variations of passages of Lorem Ipsum available but the majority have suffered alteration in some form by injected humour or randomised words.
    </p>
    <div class="info-boxes">
      <div class="info-box">Education Services</div>
      <div class="info-box">International Hubs</div>
      <div class="info-box">Global Certificate</div>
      <div class="info-box">Standardized Evaluation Zone</div>

    </div>
    <a href="#" class="btn-call">Contact Us Now</a>
  </div>
</section>




  <section class="stats">
    <div class="stats-bg">
      <img src="../imaages/picnic.jpg" alt="picnic">
      <div class="overlay"></div>
    </div>
    <div class="stats-boxes">
      <div class="stat-box">500<br>Total Courses</div>
      <div class="stat-box">1900<br>Our Students</div>
      <div class="stat-box">750<br>Skilled Lecturers</div>
      <div class="stat-box">30<br>Win Awards</div>
    </div>
  </section>

  <section class="courses">
  <h2 class="courses-heading">Let's Check Our Courses</h2>
  <div class="course-box">
    <div class="map-container">
      <img src="../imaages/map.jpg" alt="Campus Map">
    </div>
    <div class="contact-info">
      <div class="contact-card">Phone: +123-456-7890</div>
      <div class="contact-card">Email: northeastuniversity@gmail.edu.bd</div>
      <div class="contact-card">Address: Sheik Ghat, Zithu Miyar Point, Sylhet, BD</div>
    </div>
  </div>
</section>

</body>
</html>