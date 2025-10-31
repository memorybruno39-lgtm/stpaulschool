<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['doc'])){
  if(!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR,0755,true);
  $f = $_FILES['doc'];
  $name = preg_replace('/[^A-Za-z0-9._-]/','_',basename($f['name']));
  $target = UPLOAD_DIR . $name;
  if(move_uploaded_file($f['tmp_name'],$target)){
    $stmt = $pdo->prepare('INSERT INTO downloads (filename,title,description) VALUES (?,?,?)');
    $stmt->execute([$name, $_POST['title'], $_POST['description'] ?? null]);
  }
}
header('Location: dashboard.php');
exit;
