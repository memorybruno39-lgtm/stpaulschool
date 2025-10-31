<?php require 'inc_header.php'; ?>
<script>document.getElementById('page-title').innerText = 'Student Houses';</script>

<main class="container my-5">
    <h2 class="mb-4 text-center">Student Houses</h2>
    <p class="text-center">Our students are grouped into houses to promote teamwork, healthy competition, and school spirit.</p>

    <div class="row g-4 mt-4">

        <?php
        // Example house data
        $houses = [
            [
                'name'=>'St. James',
                'color'=>'#e74c3c',
                'image'=>'assets/images/houses/st_james.jpg',
                'excerpt'=>'St. James House encourages leadership, courage, and unity among students...',
                'link'=>'house_details.php?house=st_james'
            ],
            [
                'name'=>'St. Peters',
                'color'=>'#3498db',
                'image'=>'assets/images/houses/st_peters.jpg',
                'excerpt'=>'St. Peters House promotes discipline, respect, and teamwork. Our house motto is...',
                'link'=>'house_details.php?house=st_peters'
            ],
            [
                'name'=>'St. Augustine',
                'color'=>'#27ae60',
                'image'=>'assets/images/houses/st_augustine.jpg',
                'excerpt'=>'St. Augustine House values creativity, innovation, and academic curiosity...',
                'link'=>'house_details.php?house=st_augustine'
            ],
            [
                'name'=>'St. Mark',
                'color'=>'#f39c12',
                'image'=>'assets/images/houses/st_mark.jpg',
                'excerpt'=>'St. Mark House focuses on excellence, discipline, and perseverance...',
                'link'=>'house_details.php?house=st_mark'
            ],
            [
                'name'=>'St. Ruth',
                'color'=>'#8e44ad',
                'image'=>'assets/images/houses/st_ruth.jpg',
                'excerpt'=>'St. Ruth House builds character, responsibility, and a sense of community...',
                'link'=>'house_details.php?house=st_ruth'
            ]
        ];

        foreach($houses as $h){
            echo '<div class="col-md-4">';
            echo '<div class="card h-100 shadow-sm text-white" style="background-color:'.$h['color'].';">';
            echo '<img src="'.$h['image'].'" class="card-img-top img-fluid" alt="'.$h['name'].'">';
            echo '<div class="card-body">';
            echo '<h5 class="card-title">'.$h['name'].'</h5>';
            echo '<p class="card-text">'.htmlspecialchars($h['excerpt']).'</p>';
            echo '<a href="'.$h['link'].'" class="btn btn-light btn-sm">Read More</a>';
            echo '</div></div></div>';
        }
        ?>

    </div>
</main>

<style>
.card {
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}
.card:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}
.card-img-top {
    height: 180px;
    object-fit: cover;
}
</style>

<?php require 'inc_footer.php'; ?>
