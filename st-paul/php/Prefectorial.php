<?php 
require 'db.php'; 
require 'inc_header.php'; 
?>
<script>document.getElementById('page-title').innerText = 'Prefectorial Body';</script>

<main class="container my-5">
    <h2 class="mb-4 text-center">Prefectorial Body</h2>
    <p class="text-center">The prefects are student leaders responsible for maintaining discipline and assisting the school administration.</p>

    <div class="row g-3">
        <?php
        $prefects = $pdo->query("SELECT * FROM prefects ORDER BY position")->fetchAll();
        if(!$prefects){
            echo '<p class="text-center">No prefects uploaded yet.</p>';
        } else {
            foreach($prefects as $p){
                $file = 'uploads/prefects/'.htmlspecialchars($p['photo']);
                echo '<div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <div class="card shadow-sm text-center">
                            <img src="'.$file.'" class="card-img-top img-thumb" alt="'.htmlspecialchars($p['name']).'">
                            <div class="card-body p-2">
                                <h6 class="card-title mb-1">'.htmlspecialchars($p['position']).'</h6>
                                <p class="card-text small mb-0">'.htmlspecialchars(substr($p['bio'],0,50)).(strlen($p['bio'])>50?'...':'').'</p>
                            </div>
                        </div>
                    </div>';
            }
        }
        ?>
    </div>
</main>

<style>
.img-thumb {
    height: 120px; /* smaller height for compact display */
    object-fit: cover;
    transition: transform 0.3s;
    cursor: pointer;
}
.img-thumb:hover {
    transform: scale(1.05);
}
.card-body {
    font-size: 0.8rem; /* smaller font for compact layout */
}
</style>

<?php require 'inc_footer.php'; ?>
