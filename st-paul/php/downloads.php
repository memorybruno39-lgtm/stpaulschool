<?php 
require 'db.php'; 
require 'inc_header.php'; 
?>
<script>
  document.getElementById('page-title').innerText = 'Downloads';
</script>

<h2 class="mb-4 text-success">Downloads</h2>

<?php
$files = $pdo->query('SELECT * FROM downloads ORDER BY uploaded_at DESC')->fetchAll();

if(!$files){
    echo '<p>No documents uploaded yet. Use the admin panel to upload files.</p>';
} else {
    echo '<div class="row g-4">';
    foreach($files as $f){
        $fileUrl = 'uploads/'.htmlspecialchars($f['filename']);
        $title = htmlspecialchars($f['title'] ?: $f['filename']);
        $ext = pathinfo($f['filename'], PATHINFO_EXTENSION);

        // Choose icon based on extension
        switch(strtolower($ext)){
            case 'pdf': $icon = '📄'; break;
            case 'doc':
            case 'docx': $icon = '📝'; break;
            case 'xls':
            case 'xlsx': $icon = '📊'; break;
            case 'zip': $icon = '🗜️'; break;
            default: $icon = '📁'; break;
        }

        $date = date('M d, Y', strtotime($f['uploaded_at']));

        echo '<div class="col-md-4">';
        echo '<a href="'.$fileUrl.'" target="_blank" class="text-decoration-none text-dark">';
        echo '<div class="card h-100 shadow-sm hover-card p-3">';
        echo '<div class="d-flex align-items-center mb-2">';
        echo '<span style="font-size:2rem;margin-right:10px;">'.$icon.'</span>';
        echo '<div>';
        echo '<h5 class="mb-0">'.$title.'</h5>';
        echo '<small class="text-muted">'.$date.'</small>';
        echo '</div></div>';
        echo '<p class="mb-0">Click to download</p>';
        echo '</div></a></div>';
    }
    echo '</div>'; // row
}
?>

<style>
.hover-card {
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
    border-radius: 12px;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}
</style>

<?php require 'inc_footer.php'; ?>
