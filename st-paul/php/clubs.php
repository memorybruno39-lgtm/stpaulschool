<?php require 'inc_header.php'; ?>
<script>document.getElementById('page-title').innerText = 'Student Clubs';</script>

<main class="container my-5">
    <h2 class="mb-4 text-center">Student Clubs</h2>
    <p class="text-center">At St Paul's, students can join various clubs to explore their talents, enhance skills, and develop leadership.</p>

    <div class="row g-4 mt-4">

        <!-- Example Club Card -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm hover-zoom">
                <img src="assets/images/clubs/debate_club.jpg" class="card-img-top" alt="Debate Club">
                <div class="card-body text-center">
                    <h5 class="card-title">Debate Club</h5>
                    <p class="card-text">Enhance your public speaking, reasoning, and critical thinking skills.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm hover-zoom">
                <img src="assets/images/clubs/science_club.jpg" class="card-img-top" alt="Science Club">
                <div class="card-body text-center">
                    <h5 class="card-title">Science Club</h5>
                    <p class="card-text">Engage in experiments, research projects, and science competitions.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm hover-zoom">
                <img src="assets/images/clubs/music_club.jpg" class="card-img-top" alt="Music Club">
                <div class="card-body text-center">
                    <h5 class="card-title">Music Club</h5>
                    <p class="card-text">Learn instruments, sing, and participate in school concerts and events.</p>
                </div>
            </div>
        </div>

        <!-- Add more clubs as needed -->
    </div>
</main>

<style>
.hover-zoom img {
    transition: transform 0.3s, box-shadow 0.3s;
}
.hover-zoom:hover img {
    transform: scale(1.05);
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}
</style>

<?php require 'inc_footer.php'; ?>
