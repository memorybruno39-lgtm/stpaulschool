<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';

if(!isset($_SESSION['admin'])){
    header('Location: index.php');
    exit;
}

// Handle AJAX upload
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])){
    if(!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);

    $event = $_POST['event'] ?? 'General';
    $caption = $_POST['caption'] ?? '';

    $f = $_FILES['file'];
    $name = preg_replace('/[^A-Za-z0-9._-]/','_', basename($f['name']));
    $target = UPLOAD_DIR . $name;

    if(move_uploaded_file($f['tmp_name'], $target)){
        $stmt = $pdo->prepare('INSERT INTO gallery (filename, caption, event, uploaded_at) VALUES (?,?,?,NOW())');
        $stmt->execute([$name, $caption, $event]);
        echo json_encode(['status'=>'success','file'=>$name]);
    } else {
        echo json_encode(['status'=>'error']);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Drag & Drop Bulk Upload</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
#drop-zone {
    border: 3px dashed #2e7d32;
    border-radius: 10px;
    padding: 50px;
    text-align: center;
    color: #2e7d32;
    font-weight: bold;
    transition: background 0.3s;
}
#drop-zone.dragover {
    background: #e8f5e9;
}
#file-list img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    margin: 5px;
    border-radius: 5px;
}
</style>
</head>
<body class="p-5">

<div class="container">
    <h2 class="mb-4 text-success">Drag & Drop Gallery Upload</h2>

    <div class="mb-3">
        <label>Event / Album:</label>
        <input type="text" id="event" class="form-control" placeholder="St. Paul's Day" required>
    </div>
    <div class="mb-3">
        <label>Caption (optional):</label>
        <input type="text" id="caption" class="form-control" placeholder="Caption for all photos">
    </div>

    <div id="drop-zone">Drag & drop photos here or click to select files</div>
    <input type="file" id="file-input" multiple style="display:none;">
    <div id="file-list" class="d-flex flex-wrap mt-3"></div>
    <button id="upload-btn" class="btn btn-success mt-3">Upload All</button>
</div>

<script>
const dropZone = document.getElementById('drop-zone');
const fileInput = document.getElementById('file-input');
const fileList = document.getElementById('file-list');
const uploadBtn = document.getElementById('upload-btn');

let filesToUpload = [];

// Drag events
dropZone.addEventListener('click', ()=>fileInput.click());
dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
dropZone.addEventListener('dragleave', e => { e.preventDefault(); dropZone.classList.remove('dragover'); });
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    handleFiles(e.dataTransfer.files);
});

// File input
fileInput.addEventListener('change', e => handleFiles(e.target.files));

function handleFiles(files){
    for(let f of files){
        filesToUpload.push(f);
        let img = document.createElement('img');
        img.src = URL.createObjectURL(f);
        fileList.appendChild(img);
    }
}

// Upload function
uploadBtn.addEventListener('click', () => {
    const eventName = document.getElementById('event').value.trim();
    const caption = document.getElementById('caption').value.trim();
    if(!eventName){ alert('Please enter an event name'); return; }
    if(filesToUpload.length === 0){ alert('No files to upload'); return; }

    for(let f of filesToUpload){
        let formData = new FormData();
        formData.append('file', f);
        formData.append('event', eventName);
        formData.append('caption', caption);

        fetch('drag_upload_gallery.php', {method:'POST', body: formData})
            .then(res => res.json())
            .then(data => {
                console.log(data);
                if(data.status==='success'){
                    // optionally remove uploaded thumbnail or mark it uploaded
                }
            })
            .catch(err => console.error(err));
    }

    alert('Upload started! Refresh gallery to see new photos.');
});
</script>
</body>
</html>
