<?php 
require 'db.php'; 
require 'inc_header.php'; 
?>
<script>
  document.getElementById('page-title').innerText = 'News & Events';
</script>

<h2 class="mb-4">News & Events</h2>

<?php
$rows = $pdo->query('SELECT * FROM events ORDER BY created_at DESC')->fetchAll();

if(!$rows){
    echo '<p>No events yet. Use the admin panel to add events.</p>';
} else {
    echo '<div class="row g-4">';

    foreach($rows as $e){
        $img = $e['image'] ? 'uploads/'.htmlspecialchars($e['image']) : '';
        $desc = htmlspecialchars($e['description']);
        $shortDesc = strlen($desc) > 150 ? substr($desc, 0, 150).'...' : $desc;

        echo '<div class="col-md-4">';
        echo '<div class="card h-100 shadow-sm">';
        
        if($img) echo '<img src="'.$img.'" class="card-img-top img-fluid" style="height:200px;object-fit:cover;">';
        
        echo '<div class="card-body d-flex flex-column">';
        echo '<h5 class="card-title">'.htmlspecialchars($e['title']).'</h5>';
        echo '<small class="text-muted mb-2">'.htmlspecialchars($e['event_date']).'</small>';
        echo '<p class="card-text flex-grow-1">'.$shortDesc.'</p>';
        
        if(strlen($desc) > 150){
            // Add a "Read More" button that opens a modal
            echo '<button class="btn btn-sm btn-success mt-2" data-bs-toggle="modal" data-bs-target="#eventModal'.$e['id'].'">Read More</button>';
        }
        
        echo '</div>'; // card-body
        echo '</div>'; // card
        echo '</div>'; // col

        // Modal for full description
        if(strlen($desc) > 150){
            echo '
            <div class="modal fade" id="eventModal'.$e['id'].'" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">'.htmlspecialchars($e['title']).'</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">';
            if($img) echo '<img src="'.$img.'" class="img-fluid mb-3">';
            echo '<p>'.$desc.'</p>';
            echo '</div></div></div></div>';
        }
    }

    echo '</div>'; // row
}
?>

<?php require 'inc_footer.php'; ?>
