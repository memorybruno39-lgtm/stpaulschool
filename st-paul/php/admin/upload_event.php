<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $imgname = null;
  if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
    if(!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR,0755,true);
    $imgname = preg_replace('/[^A-Za-z0-9._-]/','_',basename($_FILES['image']['name']));
    move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $imgname);
  }
  $stmt = $pdo->prepare('INSERT INTO events (title,description,event_date,image) VALUES (?,?,?,?)');
  $stmt->execute([$_POST['title'], $_POST['description'], $_POST['event_date'] ?: null, $imgname]);
}
header('Location: dashboard.php');
exit;
