<?php
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $bio = $_POST['bio'];
    $category = $_POST['category'] ?? 'Teaching'; // new field for category
    $photoName = '';

    if (!empty($_FILES['photo']['name'])) {
        $photoName = time() . '_' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/" . $photoName);
    }

    $stmt = $pdo->prepare("INSERT INTO staff (name, role, bio, photo, category, created_at) VALUES (?,?,?,?,?,NOW())");
    $stmt->execute([$name, $role, $bio, $photoName, $category]);

    header("Location: admin.php");
    exit;
}
?>
