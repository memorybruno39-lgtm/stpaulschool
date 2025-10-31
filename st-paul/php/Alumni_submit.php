<?php
require 'db.php';

// Check if form is submitted
if($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Collect and sanitize form inputs
    $full_name = trim($_POST['full_name']);
    $class_year = trim($_POST['class_year']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $organisation = trim($_POST['organisation']);

    // Handle photo upload
    $photo_name = null;
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed_ext = ['jpg','jpeg','png','gif'];
        $file_tmp = $_FILES['photo']['tmp_name'];
        $file_name = $_FILES['photo']['name'];
        $file_size = $_FILES['photo']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Validate extension
        if(!in_array($file_ext, $allowed_ext)) {
            die("Error: Invalid file type. Only JPG, PNG, GIF allowed.");
        }

        // Validate file size (max 2MB)
        if($file_size > 2 * 1024 * 1024) {
            die("Error: File too large. Maximum 2MB allowed.");
        }

        // Move uploaded file
        $photo_name = uniqid('alumni_').'.'.$file_ext;
        $upload_dir = __DIR__.'/uploads/';
        if(!move_uploaded_file($file_tmp, $upload_dir.$photo_name)) {
            die("Error: Failed to upload photo.");
        }
    } else {
        die("Error: Please upload a photo.");
    }

    // Insert into database
    $stmt = $pdo->prepare("INSERT INTO alumni (full_name, class_year, phone, email, organisation, photo) 
                           VALUES (:full_name, :class_year, :phone, :email, :organisation, :photo)");
    $stmt->execute([
        ':full_name' => $full_name,
        ':class_year' => $class_year,
        ':phone' => $phone,
        ':email' => $email,
        ':organisation' => $organisation,
        ':photo' => $photo_name
    ]);

    // Redirect back to alumni page with success message
    header("Location: Alumni.php?success=1");
    exit;
}
?>
