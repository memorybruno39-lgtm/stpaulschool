<footer class="py-5" style="background:#111;color:#fff;">
  <div class="container">
    <div class="row gy-4">
      <!-- About / Contact Info -->
      <div class="col-md-4">
        <h5>St Paul's S.S. Bukinda</h5>
        <p>P.O. Box 963 Kabale — Rukiga District<br>
        Email: <a href="mailto:stpaulsbukinda@yahoo.com" class="text-white">stpaulsbukinda@yahoo.com</a><br>
        Tel: 0782 186163</p>
        <div class="mt-2">
          <a href="#" class="text-white me-2"><i class="bi bi-facebook fs-5"></i></a>
          <a href="#" class="text-white me-2"><i class="bi bi-instagram fs-5"></i></a>
          <a href="#" class="text-white"><i class="bi bi-twitter fs-5"></i></a>
        </div>
      </div>

      <!-- Quick Links in 2 Columns -->
      <div class="col-md-4">
        <h5>Quick Links</h5>
        <div class="row">
          <div class="col-6">
            <ul class="list-unstyled">
              <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
              <li><a href="about.php" class="text-white text-decoration-none">About</a></li>
              <li><a href="admissions.php" class="text-white text-decoration-none">Admissions</a></li>
              <li><a href="academics.php" class="text-white text-decoration-none">Academics</a></li>
              <li><a href="student-life.php" class="text-white text-decoration-none">Student Life</a></li>
            </ul>
          </div>
          <div class="col-6">
            <ul class="list-unstyled">
              <li><a href="staff.php" class="text-white text-decoration-none">Staff</a></li>
              <li><a href="events.php" class="text-white text-decoration-none">News</a></li>
              <li><a href="gallery.php" class="text-white text-decoration-none">Gallery</a></li>
              <li><a href="downloads.php" class="text-white text-decoration-none">Downloads</a></li>
              <li><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Newsletter / Subscribe -->
      <div class="col-md-4">
        <h5>Newsletter</h5>
        <p>Subscribe to receive updates on school events and news.</p>
        <form id="newsletterForm" class="d-flex" method="post">
          <input type="email" name="email" class="form-control me-2" placeholder="Email address" required>
          <button type="submit" class="btn btn-success">Subscribe</button>
        </form>
        <div id="newsletterMessage" class="mt-2"></div>
      </div>
    </div>

    <hr class="mt-4" style="border-color:#444;">

    <div class="d-flex justify-content-between align-items-center pt-3">
      <small>© <?php echo date('Y'); ?> St Paul's S.S. Bukinda. All rights reserved.</small>
      <div>
        <a href="privacy.php" class="text-white text-decoration-none me-3">Privacy Policy</a>
        <a href="downloads.php" class="text-white text-decoration-none">Downloads</a>
      </div>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Newsletter AJAX -->
<script>
document.getElementById('newsletterForm').addEventListener('submit', function(e){
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    fetch('subscribe.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const msg = document.getElementById('newsletterMessage');
        msg.innerText = data.message;
        msg.className = data.status === 'success' ? 'text-success' : 'text-danger';
        if(data.status === 'success') form.reset();
    })
    .catch(err => console.error(err));
});
</script>
