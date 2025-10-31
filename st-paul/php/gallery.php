<?php
require 'db.php';
require 'inc_header.php';

$event = $_GET['event'] ?? '';
if(!$event){
    echo '<p>No event specified.</p>';
    require 'inc_footer.php';
    exit;
}
?>
<script>
  document.getElementById('page-title').innerText = 'Gallery: <?php echo htmlspecialchars($event); ?>';
</script>

<h2 class="mb-4">Gallery: <?php echo htmlspecialchars($event); ?></h2>

<?php
$photos = $pdo->prepare("SELECT * FROM gallery WHERE event = ? ORDER BY uploaded_at DESC");
$photos->execute([$event]);
$imgs = $photos->fetchAll();

if(!$imgs){
    echo '<p>No photos in this album yet.</p>';
} else {
    echo '<div class="row g-3">';
    foreach($imgs as $i){
        $file = 'uploads/'.htmlspecialchars($i['filename']);
        $caption = htmlspecialchars($i['caption']);
        echo '<div class="col-6 col-md-3">';
        echo '<div class="card border-0 shadow-sm gallery-card">';
        echo '<img src="'.$file.'" class="img-thumb img-fluid rounded" data-bs-toggle="modal" data-bs-target="#galleryModal" data-caption="'.$caption.'" data-src="'.$file.'">';
        echo '</div></div>';
    }
    echo '</div>';
}
?>

<!-- Modal for lightbox -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-body p-0 position-relative">
        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
        <img src="" id="modal-img" class="img-fluid rounded">
        <p id="modal-caption" class="text-white mt-2 text-center"></p>
      </div>
    </div>
  </div>
</div>

<style>
.img-thumb { width: 100%; height: 180px; object-fit: cover; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer; }
.img-thumb:hover { transform: scale(1.05); box-shadow: 0 10px 20px rgba(0,0,0,0.3); }
.gallery-card { overflow: hidden; }
</style>

<script>
const modalImg = document.getElementById('modal-img');
const modalCaption = document.getElementById('modal-caption');

document.querySelectorAll('.img-thumb').forEach(img=>{
    img.addEventListener('click', ()=>{
        modalImg.src = img.dataset.src;
        modalCaption.innerText = img.dataset.caption || '';
    });
});
</script>

<?php require 'inc_footer.php'; ?>
