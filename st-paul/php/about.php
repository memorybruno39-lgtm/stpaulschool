<?php 
$page_title = "About Us";
require_once "inc_header.php"; 
?>

<main class="container my-5">

  <!-- Hero / Intro Section -->
  <section class="text-center mb-5">
    <h2 class="display-5 fw-bold animate__animated animate__fadeInDown">About St Paul's S.S. Bukinda</h2>
    <p class="lead mt-3 animate__animated animate__fadeInUp">
      Forming Leaders Through Faith and Learning — The Summit
    </p>
    <hr class="w-25 mx-auto border-success">
  </section>

  <!-- History Section -->
  <section class="mb-5">
    <h3 class="text-success fw-bold mb-3">Our History</h3>
    <p>St Paul’s Secondary School Bukinda was founded on 15th January 1985. It is a Roman Catholic school under Kabale Diocese, offering both Ordinary and Advanced Level classes. The school is fully accredited by the Uganda National Examination Board as Examination Centre Number: U0052. Located in Kabale District, the school is near institutions such as St. Mary’s Church and Kabale Hospital.</p>
    <p>The founder, His Lordship RT. Rev.Samuel Lima (RIP), envisioned a school that would nurture academic excellence alongside moral and spiritual development. The school motto <strong>"The Summit"</strong> reflects our philosophy of aiming higher in all endeavors.</p>
  </section>

  <!-- Mission & Vision Section -->
  <section class="row mb-5">
    <div class="col-md-6 mb-4">
      <div class="p-4 shadow-sm rounded animate__animated animate__fadeInLeft" style="background-color:#e8f5e9;">
        <h4 class="text-success fw-bold">Mission</h4>
        <p>To provide students with quality education for personal growth, moral integrity, and nation building.</p>
      </div>
    </div>
    <div class="col-md-6 mb-4">
      <div class="p-4 shadow-sm rounded animate__animated animate__fadeInRight" style="background-color:#f1f8e9;">
        <h4 class="text-success fw-bold">Vision</h4>
        <p>To produce holistic students, nurturing and empowering young people to reach their full potential.</p>
      </div>
    </div>
  </section>

  <!-- Modern Leadership Timeline -->
  <section class="mb-5">
    <h3 class="text-success fw-bold mb-4">Leadership Over Time</h3>
    <div class="timeline position-relative">

      <!-- Timeline line -->
      <div class="timeline-line position-absolute start-50 top-0 translate-middle-x bg-success"></div>

      <?php
      $leaders = [
        ["name"=>"Mr. Ruhangasiimwe Johnbosco", "period"=>"2005 - 2025", "desc"=>"Led the school focusing on academic excellence and holistic student development."],
        ["name"=>"Mr. Katongore", "period"=>"2025 - Present", "desc"=>"Currently leading the school with innovation, faith, and excellence."]
      ];

      foreach($leaders as $i=>$leader){
        $side = $i%2==0 ? 'start' : 'end'; // alternate sides
        echo '
        <div class="timeline-item row gx-0 mb-5 align-items-center animate__animated animate__fadeInUp">
          <div class="col-12 col-md-6 '.($side=="start"?"text-end pe-md-5":"ps-md-5").'">
            <div class="bg-white shadow-sm p-4 rounded">
              <h5 class="fw-bold text-success">'.$leader["name"].'</h5>
              <small class="text-muted">'.$leader["period"].'</small>
              <p class="mb-0 mt-2">'.$leader["desc"].'</p>
            </div>
          </div>
          <div class="col-12 col-md-6 position-relative d-flex justify-content-center">
            <span class="timeline-icon bg-success rounded-circle shadow"></span>
          </div>
        </div>';
      }
      ?>
    </div>
  </section>

  <!-- Values Section -->
  <section class="mb-5">
    <h3 class="text-success fw-bold mb-3">Core Values</h3>
    <p>At St Paul’s, we emphasize virtues such as Patience, Discipline, Devotion, Perseverance, Faith, Sacrifice, and Optimism. Students are encouraged to aim for excellence in academics, faith, and leadership.</p>
  </section>

</main>

<style>
/* Timeline CSS */
.timeline {
  position: relative;
  padding: 2rem 0;
}
.timeline-line {
  width: 4px;
  height: 100%;
  left: 50%;
}
.timeline-item {
  position: relative;
}
.timeline-icon {
  width: 25px;
  height: 25px;
  top: 0;
  transform: translateY(0);
}
@media(max-width:767px){
  .timeline-line{
    left: 8px;
  }
  .timeline-item .col-md-6{
    text-align: start !important;
    padding-left: 1rem !important;
    padding-right: 1rem !important;
  }
}
</style>

<?php require_once "inc_footer.php"; ?>
