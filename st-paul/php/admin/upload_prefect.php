<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';

if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $position = $_POST['position'];
    $bio = $_POST['bio'] ?? '';

    // Upload file
    $targetDir = '../uploads/prefects/';
    if(!is_dir($targetDir)) mkdir($targetDir, 0755, true);

    $filename = time() . '_' . basename($_FILES['photo']['name']);
    $targetFile = $targetDir . $filename;

    if(move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)){
        $stmt = $pdo->prepare("INSERT INTO prefects (name, position, bio, photo) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $position, $bio, $filename]);
        header('Location: admin_dashboard.php?success=Prefect uploaded successfully');
    } else {
        echo "Failed to upload photo.";
    }
}
?>
