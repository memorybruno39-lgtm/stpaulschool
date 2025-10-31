<?php
require 'db.php';
require 'inc_header.php';
$page_title = "Alumni";
?>

<main class="container my-5">

  <!-- Welcome Section -->
  <section class="mb-5 text-center">
    <h1 class="fw-bold">Welcome Alumni & Leaders</h1>
    <p class="lead">Reconnect with St. Paul's S.S. Bukinda community and join our network.</p>
  </section>

  <!-- Alumni Leader Message -->
  <section class="row mb-5 align-items-center">
    <div class="col-md-3 text-center mb-3">
      <img src="uploads/leader_photo.jpg" alt="Alumni Leader" class="img-fluid rounded-circle" style="max-width:150px;">
    </div>
    <div class="col-md-9">
      <h4 class="fw-bold">Message from our Alumni Leader</h4>
      <p>Hello dear alumni! Our mission is to keep the spirit of St. Paul's alive through networking, mentorship, and collaboration. Join us to make a positive impact.</p>
      <p><strong>- John Doe, Alumni Leader</strong></p>
    </div>
  </section>
  
  <!-- Alumni Leaders Section -->
  <section class="mb-5">
    <h3 class="mb-3">Our Alumni Leaders</h3>
    <div class="row">
      <?php
      $leaders = $pdo->query("SELECT * FROM alumni_leaders ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
      foreach($leaders as $l):
      ?>
      <div class="col-md-4 mb-3">
        <div class="card shadow h-100 text-center p-3">
          <img src="uploads/<?= htmlspecialchars($l['photo']) ?>" alt="<?= htmlspecialchars($l['name']) ?>" class="rounded-circle mb-2" style="height:100px; width:100px; object-fit:cover;">
          <h5><?= htmlspecialchars($l['name']) ?></h5>
          <p class="mb-1"><strong><?= htmlspecialchars($l['position']) ?></strong> (<?= htmlspecialchars($l['year']) ?>)</p>
          <p class="mb-0"><?= htmlspecialchars($l['occupation']) ?> at <?= htmlspecialchars($l['company']) ?></p>
          <small>Phone: <?= htmlspecialchars($l['phone']) ?> | Email: <?= htmlspecialchars($l['email']) ?></small>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Alumni Registration & Social Links -->
  <section class="row mb-5">
    <!-- Left: Registration Form -->
    <div class="col-md-6 mb-4">
      <div class="card shadow p-4">
        <h4 class="mb-3">Register as an Alumni</h4>
        <form action="alumni_submit.php" method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" name="full_name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Class / Year Graduated</label>
            <input type="text" class="form-control" name="class_year" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Occupation</label>
            <input type="text" class="form-control" name="occupation" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" class="form-control" name="phone" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Organisation / Institution</label>
            <input type="text" class="form-control" name="organisation">
          </div>
          <div class="mb-3">
            <label class="form-label">Upload Photo</label>
            <input type="file" class="form-control" name="photo" accept="image/*" required>
          </div>
          <button type="submit" class="btn btn-success w-100">Register</button>
        </form>
      </div>
    </div>

    <!-- Right: Social / Connect Links -->
    <div class="col-md-6 mb-4">
      <div class="card shadow p-4 text-center">
        <h4 class="mb-3">Connect With Us</h4>
        <a href="https://chat.whatsapp.com/YOUR_GROUP_LINK" target="_blank" class="btn btn-success mb-2 w-100">
          <i class="bi bi-whatsapp"></i> Join Our WhatsApp Group
        </a>
        <a href="https://www.tiktok.com/@YOUR_TIKTOK_HANDLE" target="_blank" class="btn btn-dark mb-2 w-100">
          <i class="bi bi-tiktok"></i> Follow on TikTok
        </a>
        <a href="https://twitter.com/YOUR_X_HANDLE" target="_blank" class="btn btn-primary mb-2 w-100">
          <i class="bi bi-twitter"></i> Follow on X
        </a>
        <a href="https://www.instagram.com/YOUR_INSTAGRAM_HANDLE" target="_blank" class="btn btn-danger mb-2 w-100">
          <i class="bi bi-instagram"></i> Follow on Instagram
        </a>
      </div>
    </div>
  </section>

  <!-- Alumni Table -->
  <section class="mb-5">
    <h3 class="mb-3">Registered Alumni</h3>
    <div class="table-responsive">
      <table id="alumniTable" class="table table-bordered table-striped align-middle">
        <thead class="table-dark text-center">
          <tr>
            <th>Photo</th>
            <th>Full Name</th>
            <th>Class / Year</th>
            <th>Occupation</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Organisation</th>
            <th>Edit</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $alumni = $pdo->query("SELECT * FROM alumni ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
          foreach($alumni as $a):
          ?>
          <tr>
            <td class="text-center">
              <?php if(!empty($a['photo'])): ?>
                <img src="uploads/<?= htmlspecialchars($a['photo']) ?>" alt="Photo" style="height:60px; width:60px; object-fit:cover; border-radius:50%;">
              <?php else: ?>
                <span class="text-muted">No Photo</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($a['full_name']) ?></td>
            <td class="text-center"><?= htmlspecialchars($a['class_year']) ?></td>
            <td><?= htmlspecialchars($a['occupation']) ?></td>
            <td><?= htmlspecialchars($a['phone']) ?></td>
            <td><?= htmlspecialchars($a['email']) ?></td>
            <td><?= htmlspecialchars($a['organisation']) ?></td>
            <td class="text-center">
              <a href="alumni_edit.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>

<?php require 'inc_footer.php'; ?>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"/>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#alumniTable').DataTable({
        "pageLength": 20, // show 20 per page
        "lengthChange": false,
        "order": [[1, "asc"]],
        "responsive": true // mobile friendly, collapses table nicely
    });
});
</script>
