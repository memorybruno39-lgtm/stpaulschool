<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';

// Only admin can access
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect and sanitize form inputs
    $name = trim($_POST['name']);
    $year = trim($_POST['year']);
    $position = trim($_POST['position']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $occupation = trim($_POST['occupation']);
    $company = trim($_POST['company']);

    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $file_name = $_FILES['photo']['name'];
        $file_tmp = $_FILES['photo']['tmp_name'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {
            $_SESSION['error'] = "Invalid file type. Allowed: jpg, jpeg, png, gif.";
            header("Location: admin_dashboard.php");
            exit;
        }

        // Rename file to prevent conflicts
        $new_file_name = uniqid('leader_') . '.' . $ext;
        $upload_path = __DIR__ . '/../uploads/' . $new_file_name;

        if (!move_uploaded_file($file_tmp, $upload_path)) {
            $_SESSION['error'] = "Failed to upload photo.";
            header("Location: admin_dashboard.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "Photo is required.";
        header("Location: admin_dashboard.php");
        exit;
    }

    // Insert into database
    $stmt = $pdo->prepare("INSERT INTO alumni_leaders 
        (name, year, position, phone, email, occupation, company, photo) 
        VALUES (:name, :year, :position, :phone, :email, :occupation, :company, :photo)");

    $stmt->execute([
        ':name' => $name,
        ':year' => $year,
        ':position' => $position,
        ':phone' => $phone,
        ':email' => $email,
        ':occupation' => $occupation,
        ':company' => $company,
        ':photo' => $new_file_name
    ]);

    $_SESSION['success'] = "Alumni Leader added successfully.";
    header("Location: admin_dashboard.php");
    exit;
} else {
    // Redirect if accessed directly
    header("Location: admin_dashboard.php");
    exit;
}
