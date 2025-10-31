<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $n = strip_tags($_POST['name']);
  $e = strip_tags($_POST['email']);
  $m = strip_tags($_POST['message']);
  $log = __DIR__ . '/messages.txt';
  $line = date('c') . "\t" . $n . "\t" . $e . "\t" . $m . "\n";
  file_put_contents($log, $line, FILE_APPEND | LOCK_EX);
  header('Location: contact.php?sent=1');
  exit;
}
header('Location: contact.php');
exit;
