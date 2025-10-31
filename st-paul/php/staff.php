<?php 
require 'db.php'; 
require 'inc_header.php'; 
?>
<script>document.getElementById('page-title').innerText = 'Staff';</script>

<!-- HEADTEACHER SECTION -->
<section class="headteacher-section container my-5">
  <div class="row align-items-center">
    <div class="col-md-4 text-center">
      <img src="uploads/headteacher.jpg" alt="Headteacher" class="img-fluid rounded shadow-sm headteacher-photo mb-3">
      <h4 class="text-success mb-0">Mr. Katongore</h4>
      <small class="text-muted">Headteacher, St. Paul’s S.S Bukinda</small>
    </div>
    <div class="col-md-8">
      <h3 class="text-success">Message from the Headteacher</h3>
      <p>
        At St. Paul’s Secondary School Bukinda, we believe that education is the foundation
        for community transformation and national development. Our dedicated team of teachers
        and non-teaching staff work tirelessly to ensure that each learner reaches their full potential.
      </p>
      <p>
        We take pride in our tradition of academic excellence and holistic education that prepares
        students not only for examinations but also for life’s challenges. Together, we continue
        to build a brighter future for our students and our nation.
      </p>
      <p class="fw-bold text-end">— Mr. Katongore, Headteacher</p>
    </div>
  </div>
</section>

<hr class="my-5">

<!-- TEACHING STAFF SECTION -->
<h2 class="mb-4 text-center text-success">Teaching Staff</h2>
<div class="row g-4 mb-5 container mx-auto">
<?php
$teaching = $pdo->query("SELECT * FROM staff WHERE category='Teaching' ORDER BY created_at DESC")->fetchAll();
if(!$teaching){ 
    echo '<p class="text-center">No teaching staff found.</p>'; 
}
foreach($teaching as $r){
    $photo = 'uploads/'.($r['photo'] ?: 'placeholder-staff.jpg');
    echo '<div class="col-6 col-md-3 col-lg-2">
            <div class="card p-2 text-center h-100 shadow-sm">
              <img src="'.htmlspecialchars($photo).'" class="staff-thumb img-fluid rounded-circle mb-2">
              <h6>'.htmlspecialchars($r['name']).'</h6>
              <small class="text-muted">'.htmlspecialchars($r['role']).'</small>
            </div>
          </div>';
}
?>
</div>

<!-- NON-TEACHING STAFF SECTION -->
<h2 class="mb-4 text-center text-success">Non-Teaching Staff</h2>
<div class="row g-4 container mx-auto mb-5">
<?php
$nonteaching = $pdo->query("SELECT * FROM staff WHERE category='Non-Teaching' ORDER BY created_at DESC")->fetchAll();
if(!$nonteaching){ 
    echo '<p class="text-center">No non-teaching staff found.</p>'; 
}
foreach($nonteaching as $r){
    $photo = 'uploads/'.($r['photo'] ?: 'placeholder-staff.jpg');
    echo '<div class="col-6 col-md-3 col-lg-2">
            <div class="card p-2 text-center h-100 shadow-sm">
              <img src="'.htmlspecialchars($photo).'" class="staff-thumb img-fluid rounded-circle mb-2">
              <h6>'.htmlspecialchars($r['name']).'</h6>
              <small class="text-muted">'.htmlspecialchars($r['role']).'</small>
            </div>
          </div>';
}
?>
</div>

<style>
.headteacher-photo {
  width: 100%;
  max-width: 250px;
  height: auto;
  object-fit: cover;
  border: 3px solid #2e7d32;
  border-radius: 15px;
}
.staff-thumb {
  width: 80px;
  height: 80px;
  object-fit: cover;
  border: 2px solid #2e7d32;
}
</style>

<?php require 'inc_footer.php'; ?>
