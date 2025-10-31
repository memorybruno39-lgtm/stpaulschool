<?php 
require 'db.php'; 
require 'inc_header.php'; 
?> 
<script>document.getElementById('page-title').innerText = 'Academics';</script>

<main class="container my-5">
    <h2 class="mb-4 text-center">Top Performers (2010 - 2025)</h2>
    <p class="text-center">Celebrating academic excellence at St Paul's S.S. Bukinda.</p>

    <?php
    // Get all years dynamically
    $years = $pdo->query("SELECT DISTINCT year FROM top_performers ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);

    if(!$years){
        echo '<p class="text-center">No top performers uploaded yet.</p>';
    } else {
        foreach($years as $year){
            echo "<div class='year-section mb-5'>";
            echo "<h4 class='text-success mb-3'>$year</h4>";

            // O-Level
            $o_students = $pdo->prepare("SELECT * FROM top_performers WHERE year=? AND level='O' ORDER BY id ASC");
            $o_students->execute([$year]);
            $o_students = $o_students->fetchAll();

            if($o_students){
                echo "<h5>O-Level Top 3</h5><div class='row g-4 mb-3'>";
                foreach($o_students as $s){
                    $file = 'uploads/performers/'.htmlspecialchars($s['photo']);
                    echo "<div class='col-md-4 text-center performer-card'>
                            <img src='$file' class='rounded-circle mb-2 performer-photo'>
                            <h6>".htmlspecialchars($s['name'])."</h6>
                            <p class='text-muted mb-1'>".htmlspecialchars($s['aggregate'])."</p>
                          </div>";
                }
                echo "</div>";
            }

            // A-Level
            $a_students = $pdo->prepare("SELECT * FROM top_performers WHERE year=? AND level='A' ORDER BY id ASC");
            $a_students->execute([$year]);
            $a_students = $a_students->fetchAll();

            if($a_students){
                echo "<h5>A-Level Top 3</h5><div class='row g-4 mb-5'>";
                foreach($a_students as $s){
                    $file = 'uploads/performers/'.htmlspecialchars($s['photo']);
                    echo "<div class='col-md-4 text-center performer-card'>
                            <img src='$file' class='rounded-circle mb-2 performer-photo'>
                            <h6>".htmlspecialchars($s['name'])."</h6>
                            <p class='text-muted mb-1'>".htmlspecialchars($s['aggregate'])."</p>
                          </div>";
                }
                echo "</div>";
            }

            echo "</div>"; // end year-section
        }
    }
    ?>

    <!-- Additional Academic Sections -->
    <section class="academic-sections my-5">
        <h3 class="text-center mb-4">Academic Facilities</h3>
        <div class="row g-4">
            <!-- Library -->
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <img src="assets/images/library.jpg" class="card-img-top" alt="School Library">
                    <div class="card-body">
                        <h5 class="card-title text-success">Library</h5>
                        <p class="card-text">
                            Our well-stocked library provides students with a quiet space for research and reading. 
                            It offers textbooks, reference materials, and digital resources to enhance academic performance.
                        </p>
                        <a href="#" class="btn btn-outline-success btn-sm">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Learning Resources -->
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <img src="assets/images/resources.jpg" class="card-img-top" alt="Learning Resources">
                    <div class="card-body">
                        <h5 class="card-title text-success">Learning Resources</h5>
                        <p class="card-text">
                            St. Paul’s S.S. Bukinda integrates modern learning resources such as computer labs, 
                            e-learning tools, and practical laboratories to support student-centered education.
                        </p>
                        <a href="#" class="btn btn-outline-success btn-sm">Explore Resources</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.performer-photo{
    width: 100px;
    height: 100px;
    object-fit: cover;
}
.performer-card{
    transition: transform 0.3s, box-shadow 0.3s;
}
.performer-card:hover{
    transform: scale(1.05);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}
.academic-sections .card-img-top{
    height: 220px;
    object-fit: cover;
}
</style>

<?php require 'inc_footer.php'; ?>
