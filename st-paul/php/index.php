<?php
require 'db.php';
require 'inc_header.php';
?>
<script>
  document.getElementById('page-title').innerText = 'Home';
</script>

<!-- Admissions Popup Modal -->
<div class="modal fade" id="admissionsModal" tabindex="-1" aria-labelledby="admissionsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg border-danger rounded-4 overflow-hidden">
      <div class="modal-header" style="background: linear-gradient(135deg, #e53935, #b71c1c); color: #fff; border-bottom: none;">
        <h5 class="modal-title fw-bold" id="admissionsModalLabel">Admissions Are Open!</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center" style="background: #fce4ec; padding: 30px 20px; position: relative; overflow: hidden;">
        <!-- Decorative shapes -->
        <div style="position:absolute; width:100px; height:100px; background: rgba(255,0,0,0.1); border-radius:50%; top:-20px; left:-20px;"></div>
        <div style="position:absolute; width:150px; height:150px; background: rgba(255,0,0,0.08); border-radius:50%; bottom:-30px; right:-30px;"></div>
        
        <p class="lead fw-semibold mb-4" style="color:#b71c1c; font-size:1.2rem;">
          Applications are now open. Secure your spot today!
        </p>
        <a href="admissions.php" class="btn btn-danger btn-lg shadow-sm" 
           style="border-radius:50px; padding:12px 30px; font-weight:600; transition: transform 0.3s;">
          Apply Now
        </a>
      </div>
    </div>
  </div>
</div>

<!-- WhatsApp Floating Icon -->
<a href="https://wa.me/256700000000" target="_blank" class="whatsapp-float">
  <img src="assets/images/whatsapp-icon.png" alt="WhatsApp Chat" />
</a>

<main class="container my-5">

  <!-- Hero Slider Section -->
  <section class="hero-slider mb-5 position-relative">
    <div class="slider">
      <?php
      $slides = $pdo->query("SELECT filename, caption FROM gallery ORDER BY uploaded_at DESC")->fetchAll();
      foreach ($slides as $i => $slide) {
          echo '<div class="slide'.($i===0?' active':'').'">';
          echo '<img src="uploads/'.htmlspecialchars($slide['filename']).'" alt="'.htmlspecialchars($slide['caption']).'">';
          echo '<div class="caption">'.htmlspecialchars($slide['caption']).'</div>';
          echo '</div>';
      }
      ?>
    </div>
    <div class="slider-dots"></div>
    <button class="slider-prev">&#10094;</button>
    <button class="slider-next">&#10095;</button>
  </section>

  <!-- About Section -->
  <section id="about" class="mb-5">
    <h2>About Us</h2>
    <div class="row align-items-center">
      <div class="col-md-6 mb-4">
        <img src="assets/images/about-us.jpg" alt="About Us" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6">
        <p>St Paul's Secondary School Bukinda is dedicated to nurturing academic excellence, discipline, and spiritual growth. Our mission is to empower students to become leaders in their communities.</p>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Academic Excellence</li>
          <li class="list-group-item">Discipline & Character</li>
          <li class="list-group-item">Faith & Spiritual Growth</li>
          <li class="list-group-item">Holistic Development</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Facilities Section -->
  <section id="facilities" class="mb-5">
    <h2>Our Facilities</h2>
    <div class="row g-4">
      <div class="col-md-3 col-sm-6">
        <div class="card h-100 shadow">
          <img src="assets/images/chapel.jpg" class="card-img-top" alt="Chapel">
          <div class="card-body text-center">
            <h5 class="card-title">Chapel</h5>
            <p class="card-text">A serene place for spiritual growth and reflection.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="card h-100 shadow">
          <img src="assets/images/library.jpg" class="card-img-top" alt="Library">
          <div class="card-body text-center">
            <h5 class="card-title">Library</h5>
            <p class="card-text">A hub for academic excellence and research.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="card h-100 shadow">
          <img src="assets/images/computer-lab.jpg" class="card-img-top" alt="Computer Lab">
          <div class="card-body text-center">
            <h5 class="card-title">Computer Lab</h5>
            <p class="card-text">Equipped with modern technology for digital literacy.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="card h-100 shadow">
          <img src="assets/images/sports-grounds.jpg" class="card-img-top" alt="Sports Grounds">
          <div class="card-body text-center">
            <h5 class="card-title">Sports Grounds</h5>
            <p class="card-text">Promoting physical well-being through various sports.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  

  <!-- Marquee Gallery Section -->
  <section id="marquee-gallery" class="mb-5">
    <h2>Photo Highlights</h2>
    <div class="marquee-container overflow-hidden position-relative" style="height: 200px;">
      <div class="marquee-track d-flex animate-marquee">
        <?php
          $stmt = $pdo->query("SELECT filename, caption FROM gallery ORDER BY uploaded_at DESC");
          $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
          $allPhotos = array_merge($photos, $photos); // duplicate for seamless loop
          foreach($allPhotos as $photo){
              echo '<div class="marquee-item text-center mx-3">';
              echo '<img src="uploads/'.htmlspecialchars($photo['filename']).'" alt="'.htmlspecialchars($photo['caption']).'" style="height:150px; width:auto; border-radius:10px; object-fit:cover;">';
              echo '<p class="mt-2">'.htmlspecialchars($photo['caption']).'</p>';
              echo '</div>';
          }
        ?>
      </div>
    </div>
  </section>

  <!-- News / Events Section -->
  <section id="news" class="mb-5">
    <h2>Latest News & Events</h2>
    <div id="eventsCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php
          $stmt = $pdo->query("SELECT title, event_date, short_desc, image FROM events ORDER BY created_at DESC");
          $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
          $chunks = array_chunk($events, 3);
          $active = 'active';
          foreach($chunks as $group){
            echo '<div class="carousel-item '.$active.'"><div class="row g-3">';
            foreach($group as $event){
              echo '<div class="col-md-4"><div class="card h-100 shadow">';
              if($event['image']){
                echo '<img src="uploads/'.htmlspecialchars($event['image']).'" class="card-img-top img-cover" alt="'.htmlspecialchars($event['title']).'">';
              }
              echo '<div class="card-body">';
              echo '<h5 class="card-title">'.htmlspecialchars($event['title']).'</h5>';
              echo '<small class="text-muted">'.htmlspecialchars($event['event_date']).'</small>';
              echo '<p class="card-text mt-2">'.htmlspecialchars($event['short_desc']).'</p>';
              echo '<a href="events.php" class="stretched-link">Read More</a>';
              echo '</div></div></div>';
            }
            echo '</div></div>';
            $active = '';
          }
        ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#eventsCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#eventsCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </section>

  <!-- Downloads Section -->
  <section id="downloads" class="mb-5">
    <h2>Downloads</h2>
    <?php
      $stmt = $pdo->query("SELECT filename, title, description FROM downloads ORDER BY uploaded_at DESC");
      $docs = $stmt->fetchAll(PDO::FETCH_ASSOC);
      if(!$docs){ echo '<p class="text-center">No documents uploaded yet.</p>'; }
      else{
        echo '<div class="row g-4">';
        foreach($docs as $doc){
          echo '<div class="col-md-4 col-sm-6"><div class="card h-100 shadow hover-card">';
          echo '<div class="card-body d-flex flex-column justify-content-between">';
          echo '<h5 class="card-title">'.htmlspecialchars($doc['title']).'</h5>';
          if($doc['description']) echo '<p class="card-text">'.htmlspecialchars($doc['description']).'</p>';
          echo '<a href="uploads/'.htmlspecialchars($doc['filename']).'" class="btn btn-success mt-auto" download>Download</a>';
          echo '</div></div></div>';
        }
        echo '</div>';
      }
    ?>
  </section>
<!-- Reviews / Testimonials Section -->
  <section id="reviews" class="mb-5">
    <h2>What Our Students Say</h2>
    <div class="row g-4">
      <?php
        $reviews = [
          ['photo'=>'assets/images/student1.jpg','name'=>'Jane Achieng','feedback'=>'St Paul\'s has nurtured me academically and spiritually. The teachers are supportive and always available.'],
          ['photo'=>'assets/images/student2.jpg','name'=>'Samuel Kato','feedback'=>'The computer lab and library are top-notch. I have learned so much and feel ready for higher education.'],
          ['photo'=>'assets/images/student3.jpg','name'=>'Grace Namara','feedback'=>'I love the environment here. The school promotes discipline and excellence in every aspect.']
        ];

        foreach($reviews as $review){
          echo '<div class="col-md-4 col-sm-6 text-center">';
          echo '<div class="card shadow-sm p-3 h-100">';
          echo '<img src="'.htmlspecialchars($review['photo']).'" alt="'.htmlspecialchars($review['name']).'" class="rounded-circle mx-auto mb-3" style="width:80px; height:80px; object-fit:cover;">';
          echo '<p class="fst-italic" style="font-size:0.95rem;">"'.htmlspecialchars($review['feedback']).'"</p>';
          echo '<h6 class="fw-bold mt-2">'.htmlspecialchars($review['name']).'</h6>';
          echo '</div></div>';
        }
      ?>
    </div>
  </section>
 <!-- Contact Section -->
<section id="contact" class="mb-5">
  <h2>Contact Us</h2>
  <div class="row g-4 align-items-start">
    <!-- Contact Info Column -->
    <div class="col-md-5">
      <div class="card p-3 shadow mb-3">
        <h5>Address</h5>
        <p>St Paul's S.S. Bukinda,<br>Kabale District, Uganda</p>
      </div>
      <div class="card p-3 shadow mb-3">
        <h5>Email</h5>
        <p>info@stpaulsbukinda.ac.ug</p>
      </div>
      <div class="card p-3 shadow mb-3">
        <h5>Phone</h5>
        <p>+256 700 000 000</p>
      </div>
      <div class="card p-3 shadow">
        <h5>Working Days</h5>
        <ul class="list-unstyled mb-0">
          <li>Monday – Friday: <strong>8:00 AM – 5:00 PM</strong></li>
          <li>Saturday: <strong>9:00 AM – 1:00 PM</strong></li>
          <li>Sunday: <span class="text-danger">Closed</span></li>
        </ul>
      </div>
    </div>

    <!-- Map Column -->
    <div class="col-md-7">
      <div class="card shadow h-100">
        <iframe src="https://maps.google.com/maps?q=Kabale%20District&t=&z=13&ie=UTF8&iwloc=&output=embed"
                width="100%" height="100%" style="border:0; min-height:400px;" allowfullscreen="" loading="lazy"></iframe>
      </div>
    </div>
  </div>
</section>

</main>

<?php require 'inc_footer.php'; ?>

<!-- Animations & Bootstrap JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Admissions modal show on load
  document.addEventListener('DOMContentLoaded', function() {
    var admissionsModal = new bootstrap.Modal(document.getElementById('admissionsModal'));
    admissionsModal.show();
  });

  // Hero Slider Script
  const slides = document.querySelectorAll('.hero-slider .slide');
  const dotsContainer = document.querySelector('.slider-dots');
  const prevBtn = document.querySelector('.slider-prev');
  const nextBtn = document.querySelector('.slider-next');
  let currentSlide = 0;

  slides.forEach((_, i) => {
    const dot = document.createElement('span');
    dot.classList.add('dot');
    if(i===0) dot.classList.add('active');
    dot.addEventListener('click', () => goToSlide(i));
    dotsContainer.appendChild(dot);
  });

  function goToSlide(index) {
    slides[currentSlide].classList.remove('active');
    dotsContainer.children[currentSlide].classList.remove('active');
    slides[index].classList.add('active');
    dotsContainer.children[index].classList.add('active');
    currentSlide = index;
  }

  function nextSlide() { goToSlide((currentSlide + 1) % slides.length); }
  function prevSlide() { goToSlide((currentSlide - 1 + slides.length) % slides.length); }

  nextBtn.addEventListener('click', nextSlide);
  prevBtn.addEventListener('click', prevSlide);
  setInterval(nextSlide, 5000); // auto-slide every 5s
</script>

<style>
/* Hero Slider */
.hero-slider { position: relative; height: 70vh; overflow: hidden; border-radius:10px; margin-bottom:50px; }
.hero-slider .slide { position: absolute; top:0; left:0; width:100%; height:100%; opacity:0; transition: opacity 1s ease-in-out; }
.hero-slider .slide.active { opacity:1; z-index:1; }
.hero-slider img { width:100%; height:100%; object-fit:cover; }
.hero-slider .caption { position:absolute; bottom:20px; left:50%; transform:translateX(-50%); background:rgba(0,0,0,0.5); color:#fff; padding:10px 20px; border-radius:5px; }

/* Navigation Dots */
.slider-dots { position:absolute; bottom:15px; left:50%; transform:translateX(-50%); display:flex; gap:8px; }
.slider-dots .dot { width:12px; height:12px; border-radius:50%; background:#fff; opacity:0.5; cursor:pointer; transition: all 0.4s ease; }
.slider-dots .dot.active { width:16px; height:16px; opacity:1; background:#2e7d32; }

/* Navigation Arrows */
.slider-prev, .slider-next { position:absolute; top:50%; transform:translateY(-50%); font-size:2rem; color:#fff; background:rgba(0,0,0,0.4); border:none; padding:5px 10px; cursor:pointer; border-radius:5px; transition: background 0.3s; }
.slider-prev:hover, .slider-next:hover { background:rgba(0,0,0,0.7); }
.slider-prev { left:15px; } .slider-next { right:15px; }

/* Hover effect for cards */
.hover-card { transition: transform 0.3s, box-shadow 0.3s; }
.hover-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }

/* Headings */
h2 { position: relative; display: inline-block; padding-bottom: 5px; margin-bottom: 20px; font-weight:600; }
h2::after { content: ''; position: absolute; left:0; bottom:0; width:50px; height:3px; background-color:#2e7d32; border-radius:2px; }

/* Marquee Styles */
.marquee-container { width:100%; }
.marquee-track { display:flex; gap:20px; }
.marquee-item { flex:0 0 auto; }
@keyframes marqueeScroll { 0%{transform:translateX(0);} 100%{transform:translateX(-50%);} }
.animate-marquee { display:flex; animation:marqueeScroll 20s linear infinite; }

/* WhatsApp Icon */
.whatsapp-float { position:fixed; bottom:20px; right:20px; z-index:1000; width:60px; height:60px; }
.whatsapp-float img { width:100%; height:100%; }

/* Other styles */
.img-cover { object-fit: cover; height: 180px; width: 100%; }
.card-title { font-size:1.25rem; font-weight:600; }
.card-text { color:#555; margin-bottom:1rem; }
.btn-success { background-color:#2e7d32; border:none; }
.btn-success:hover { background-color:#1b5e20; }

/* Reviews Section */
#reviews .card { border-radius:12px; transition: transform 0.3s, box-shadow 0.3s; }
#reviews .card:hover { transform: translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.15); }

/* Responsive */
@media(max-width:768px){ .marquee-container{height:150px;} .marquee-item img{height:100px;} }
/* Page Background with Circular Patterns */
body { background: #ffffff; position: relative; overflow-x: hidden; }
body::before, body::after { content: ""; position: absolute; border-radius: 50%; z-index: 0; }
body::before { width: 200px; height: 200px; background: rgba(0, 150, 136, 0.1); top: -50px; left: -50px; }
body::after { width: 300px; height: 300px; background: rgba(3, 169, 244, 0.08); bottom: -100px; right: -100px; }
body span.bg-circle { position: absolute; border-radius: 50%; background: rgba(0, 150, 136, 0.06); z-index: 0; }
</style>
