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
<title>View Applications</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
</head>
<body>
<div class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Student Applications</h3>
    <div>
      <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<?php
$stmt = $pdo->query("SELECT * FROM applications ORDER BY created_at DESC");
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="table-responsive">
  <table id="applicationsTable" class="table table-bordered table-striped align-middle">
    <thead class="table-dark text-center">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Class</th>
        <th>DOB</th>
        <th>Parent/Guardian</th>
        <th>Contact</th>
        <th>Total Aggregate</th>
        <th>Division</th>
        <th>Declaration</th>
        <th>Results PDF</th>
        <th>View Form</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($applications as $app): ?>
      <tr>
        <td class="text-center"><?= $app['id'] ?></td>
        <td><?= htmlspecialchars($app['first_name'].' '.$app['middle_name'].' '.$app['last_name']) ?></td>
        <td class="text-center"><?= $app['class_applied'] ?></td>
        <td class="text-center"><?= $app['dob'] ?></td>
        <td><?= htmlspecialchars($app['parent_name']) ?></td>
        <td><?= htmlspecialchars($app['contact']) ?></td>
        <td class="text-center"><?= $app['total_agg'] ?></td>
        <td class="text-center"><?= $app['division'] ?></td>
        <td class="text-center"><?= $app['declaration'] ?></td>
        <td class="text-center">
          <?php if(!empty($app['results_pdf'])): ?>
            <a href="download_pdf.php?id=<?= $app['id'] ?>" class="btn btn-sm btn-info">Download</a>
          <?php else: ?>
            <span class="text-danger">No PDF</span>
          <?php endif; ?>
        </td>
        <td class="text-center">
          <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#viewModal<?= $app['id'] ?>">View</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Initialize DataTables -->
<script>
$(document).ready(function() {
    $('#applicationsTable').DataTable({
        "order": [[ 0, "desc" ]], // default sort by ID descending
        "columnDefs": [
            { "orderable": false, "targets": [9,10] } // disable sorting for PDF and View columns
        ],
        "pageLength": 10,
        "lengthMenu": [5,10,25,50,100],
        "language": {
            "search": "Search Applications:"
        }
    });
});
</script>
</div>
</body>
</html>
