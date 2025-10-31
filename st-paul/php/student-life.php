<?php require 'inc_header.php'; ?>
<script>document.getElementById('page-title').innerText = 'Student Life';</script>

<main class="container my-5">
    <h2 class="mb-4 text-center">Student Life</h2>
    <p class="text-center">Explore the different aspects of student life at St Paul's Secondary School Bukinda.</p>

    <div class="row g-4 mt-5">
        <div class="col-md-3">
            <a href="prefectorial.php" class="text-decoration-none">
                <div class="card shadow-sm text-center h-100">
                    <div class="card-body">
                        <h5 class="card-title">Prefectorial Body</h5>
                        <p class="card-text">Meet the student leaders responsible for discipline and guidance.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="clubs.php" class="text-decoration-none">
                <div class="card shadow-sm text-center h-100">
                    <div class="card-body">
                        <h5 class="card-title">Student Clubs</h5>
                        <p class="card-text">Participate in various clubs to develop skills and creativity.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="houses.php" class="text-decoration-none">
                <div class="card shadow-sm text-center h-100">
                    <div class="card-body">
                        <h5 class="card-title">Student Houses</h5>
                        <p class="card-text">Learn about our houses and colors that encourage teamwork and sportsmanship.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="dormitories.php" class="text-decoration-none">
                <div class="card shadow-sm text-center h-100">
                    <div class="card-body">
                        <h5 class="card-title">Dormitories</h5>
                        <p class="card-text">Explore our safe and comfortable boarding facilities.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</main>

<?php require 'inc_footer.php'; ?>
