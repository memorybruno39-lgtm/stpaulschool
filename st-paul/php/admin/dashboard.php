<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  .img-preview { width:120px; height:80px; object-fit:cover; border-radius:6px; }
</style>
</head>
<body>
<div class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Admin Dashboard</h3>
    <div>
      <a href="logout.php" class="btn btn-outline-secondary">Logout</a>
      <a href="../index.php" class="btn btn-primary">View Site</a>
    </div>
  </div>

  <div class="row">

    <!-- LEFT COLUMN -->
    <div class="col-md-6">

      <!-- Staff Upload -->
      <div class="card p-3 mb-3">
        <h5>Upload Staff</h5>
        <form action="upload_staff.php" method="post" enctype="multipart/form-data">
          <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Full name" required></div>
          <div class="mb-2"><input type="text" name="role" class="form-control" placeholder="Role (e.g., Headteacher)"></div>

          <!-- Staff Category Dropdown -->
          <div class="mb-2">
            <select name="category" class="form-control" required>
              <option value="">-- Select Staff Type --</option>
              <option value="Teaching">Teaching Staff</option>
              <option value="Non-Teaching">Non-Teaching Staff</option>
            </select>
          </div>

          <div class="mb-2"><textarea name="bio" class="form-control" placeholder="Short bio"></textarea></div>
          <div class="mb-2"><input type="file" name="photo" accept="image/*" required></div>
          <button class="btn btn-success w-100">Upload Staff</button>
        </form>
      </div>
      

      <!-- Prefectorial Body Upload -->
      <div class="card p-3 mb-3">
        <h5>Upload Prefect</h5>
        <form action="upload_prefect.php" method="post" enctype="multipart/form-data">
            <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Full name" required></div>
            <div class="mb-2"><input type="text" name="position" class="form-control" placeholder="Position (e.g., Head Prefect)" required></div>
            <div class="mb-2"><textarea name="bio" class="form-control" placeholder="Short bio (optional)"></textarea></div>
            <div class="mb-2"><input type="file" name="photo" accept="image/*" required></div>
            <button class="btn btn-success w-100">Upload Prefect</button>
        </form>
      </div>

      <!-- Event Upload -->
      <div class="card p-3 mb-3">
        <h5>Upload Event</h5>
        <form action="upload_event.php" method="post" enctype="multipart/form-data">
          <div class="mb-2"><input type="text" name="title" class="form-control" placeholder="Title" required></div>
          <div class="mb-2"><input type="date" name="event_date" class="form-control"></div>
          <div class="mb-2"><textarea name="description" class="form-control" placeholder="Description"></textarea></div>
          <div class="mb-2"><input type="file" name="image" accept="image/*"></div>
          <button class="btn btn-primary w-100">Upload Event</button>
        </form>
      </div>

      <!-- Top Performers Upload -->
      <div class="card p-3 mb-3">
        <h5>Upload Top Performer</h5>
        <form action="upload_performer.php" method="post" enctype="multipart/form-data">
          <div class="mb-2"><input type="number" name="year" class="form-control" placeholder="Year (e.g., 2025)" required></div>
          <div class="mb-2">
            <select name="level" class="form-control" required>
              <option value="">-- Select Level --</option>
              <option value="O">O-Level</option>
              <option value="A">A-Level</option>
            </select>
          </div>
          <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Student Name" required></div>
          <div class="mb-2"><input type="text" name="aggregate" class="form-control" placeholder="Aggregate / Points" required></div>
          <div class="mb-2"><textarea name="description" class="form-control" placeholder="Remarks (optional)"></textarea></div>
          <div class="mb-2"><input type="file" name="photo" accept="image/*" required></div>
          <button class="btn btn-success w-100">Upload Performer</button>
        </form>
      </div>

      <!-- Gallery Upload -->
      <div class="card p-3 mb-3">
        <h5>Upload Gallery Photo</h5>
        <form action="upload_gallery.php" method="post" enctype="multipart/form-data">
          <div class="mb-2"><input type="file" name="photo" accept="image/*" required></div>
          <div class="mb-2"><input type="text" name="caption" class="form-control" placeholder="Caption (optional)"></div>
          <div class="mb-2">
            <select name="album" class="form-control" required>
              <option value="">-- Select Album --</option>
              <?php
              $albums = $pdo->query("SELECT DISTINCT album FROM gallery ORDER BY album")->fetchAll(PDO::FETCH_COLUMN);
              foreach($albums as $a){
                  echo '<option value="'.htmlspecialchars($a).'">'.htmlspecialchars($a).'</option>';
              }
              ?>
              <option value="New Album">Create New Album</option>
            </select>
          </div>
          <div class="mb-2" id="new-album-div" style="display:none;">
            <input type="text" name="new_album" class="form-control" placeholder="Enter new album name">
          </div>
          <button class="btn btn-info w-100">Upload Photo</button>
        </form>
        <script>
          const albumSelect = document.querySelector('select[name="album"]');
          const newAlbumDiv = document.getElementById('new-album-div');
          albumSelect.addEventListener('change', function(){
              newAlbumDiv.style.display = this.value === 'New Album' ? 'block' : 'none';
          });
        </script>
      </div>

    </div>
<!-- Alumni Leaders Management -->
<div class="card p-3 mb-3">
  <h5>Manage Alumni Leaders</h5>

  <div class="row">
    <!-- LEFT: Small Form -->
    <div class="col-md-4">
      <form action="upload_leader.php" method="post" enctype="multipart/form-data">
        <div class="mb-2"><input type="text" name="name" class="form-control form-control-sm" placeholder="Full Name" required></div>
        <div class="mb-2"><input type="text" name="year" class="form-control form-control-sm" placeholder="Year Graduated" required></div>
        <div class="mb-2"><input type="text" name="position" class="form-control form-control-sm" placeholder="Position" required></div>
        <div class="mb-2"><input type="text" name="phone" class="form-control form-control-sm" placeholder="Phone Number"></div>
        <div class="mb-2"><input type="email" name="email" class="form-control form-control-sm" placeholder="Email"></div>
        <div class="mb-2"><input type="text" name="occupation" class="form-control form-control-sm" placeholder="Occupation"></div>
        <div class="mb-2"><input type="text" name="company" class="form-control form-control-sm" placeholder="Company"></div>
        <div class="mb-2"><input type="file" name="photo" accept="image/*" class="form-control form-control-sm" required></div>
        <button class="btn btn-success btn-sm w-100">Add Leader</button>
      </form>
    </div>

    <!-- RIGHT: Existing Leaders Table -->
    <div class="col-md-8">
      <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th>Photo</th>
              <th>Name</th>
              <th>Year</th>
              <th>Position</th>
              <th>Phone</th>
              <th>Email</th>
              <th>Occupation</th>
              <th>Company</th>
              <th>Edit</th>
              <th>Delete</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $leaders = $pdo->query("SELECT * FROM alumni_leaders ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
            foreach($leaders as $l):
            ?>
            <tr>
              <td class="text-center">
                <?php if(!empty($l['photo'])): ?>
                  <img src="../uploads/<?= htmlspecialchars($l['photo']) ?>" class="img-preview" alt="Leader Photo">
                <?php else: ?>
                  <span class="text-muted">No Photo</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($l['name']) ?></td>
              <td><?= htmlspecialchars($l['year']) ?></td>
              <td><?= htmlspecialchars($l['position']) ?></td>
              <td><?= htmlspecialchars($l['phone']) ?></td>
              <td><?= htmlspecialchars($l['email']) ?></td>
              <td><?= htmlspecialchars($l['occupation']) ?></td>
              <td><?= htmlspecialchars($l['company']) ?></td>
              <td class="text-center">
                <a href="edit_leader.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
              </td>
              <td class="text-center">
                <a href="delete_leader.php?id=<?= $l['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

    <!-- RIGHT COLUMN -->
    <div class="col-md-6">

      <!-- Document Upload -->
      <div class="card p-3 mb-3">
        <h5>Upload Document (PDF/DOC)</h5>
        <form action="upload_doc.php" method="post" enctype="multipart/form-data">
          <div class="mb-2"><input type="text" name="title" class="form-control" placeholder="Document title (e.g., Fees Structure)"></div>
          <div class="mb-2">
            <input type="file" name="doc" accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>
          </div>
          <button class="btn btn-warning w-100">Upload Document</button>
        </form>
      </div>

      <!-- Quick Stats -->
      <div class="card p-3 mb-3">
        <h5>Quick Stats</h5>
        <?php
        $s1 = $pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn();
        $s2 = $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn();
        $s3 = $pdo->query('SELECT COUNT(*) FROM events')->fetchColumn();
        $s4 = $pdo->query('SELECT COUNT(*) FROM downloads')->fetchColumn();
        $s5 = $pdo->query('SELECT COUNT(*) FROM applications')->fetchColumn();
        $s6 = $pdo->query('SELECT COUNT(*) FROM prefects')->fetchColumn();
        ?>
        <ul>
          <li>Staff: <?php echo $s1; ?></li>
          <li>Gallery images: <?php echo $s2; ?></li>
          <li>Events: <?php echo $s3; ?></li>
          <li>Documents: <?php echo $s4; ?></li>
          <li>Applications: <?php echo $s5; ?></li>
          <li>Prefects: <?php echo $s6; ?></li>
        </ul>
      </div>

      <!-- View Applications -->
      <div class="card p-3 text-center">
        <h5>Student Applications</h5>
        <p>View all submitted admission applications.</p>
        <a href="view_applications.php" class="btn btn-outline-primary w-100">View Applications</a>
      </div>

    </div>
  </div>

</div>
</body>
</html>
