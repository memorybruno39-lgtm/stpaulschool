<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';

if(!isset($_SESSION['admin'])){
    header('Location: index.php');
    exit;
}

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $level = $_POST['level'];
    $year = intval($_POST['year']);
    $aggregate = trim($_POST['aggregate']);

    if(isset($_FILES['photo']) && $_FILES['photo']['error'] === 0){
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $filename = time().'_'.uniqid().'.'.$ext;
        $target = __DIR__.'/../uploads/performers/'.$filename;

        if(move_uploaded_file($_FILES['photo']['tmp_name'], $target)){
            $stmt = $pdo->prepare("INSERT INTO top_performers (name, level, year, aggregate, photo) VALUES (?, ?, ?, ?, ?)");
            if($stmt->execute([$name, $level, $year, $aggregate, $filename])){
                $message = "Top performer uploaded successfully!";
            } else {
                $message = "Database error. Please try again.";
            }
        } else {
            $message = "Failed to move uploaded file.";
        }
    } else {
        $message = "Please select a photo to upload.";
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Upload Top Performer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h3 class="mb-4">Upload Top Performer</h3>

    <?php if($message): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Student Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Level</label>
            <select name="level" class="form-control" required>
                <option value="">-- Select Level --</option>
                <option value="O">O-Level</option>
                <option value="A">A-Level</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Year</label>
            <input type="number" name="year" class="form-control" min="2010" max="<?php echo date('Y'); ?>" value="<?php echo date('Y'); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Aggregate / Points</label>
            <input type="text" name="aggregate" class="form-control" placeholder="e.g., 10 pts" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Photo</label>
            <input type="file" name="photo" class="form-control" accept="image/*" required>
        </div>

        <button class="btn btn-success">Upload Performer</button>
    </form>
</div>
</body>
</html>
