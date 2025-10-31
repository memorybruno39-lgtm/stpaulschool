<?php require 'inc_header.php'; ?>
<script>document.getElementById('page-title').innerText = 'Contact';</script>

<main class="container my-5">
    <h2 class="mb-4 text-center">Contact & Visit Us</h2>
    
    <div class="row align-items-center g-4">
        <!-- Contact Form -->
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3">Send a Message</h4>
                <form method="post" action="send_message.php">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" name="message" rows="6" placeholder="Message" required></textarea>
                    </div>
                    <button class="btn btn-success w-100">Send</button>
                </form>

                <hr class="my-4">

                <h5>Contact Details</h5>
                <p>P.O. Box 963 Kabale — Rukiga District<br>
                Email: <a href="mailto:stpaulsbukinda@yahoo.com">stpaulsbukinda@yahoo.com</a><br>
                Tel: 0782 186163</p>
            </div>
        </div>

        <!-- School Image -->
        <div class="col-md-6">
            <div class="position-relative rounded shadow overflow-hidden">
                <img src="assets/images/school-campus.jpg" class="img-fluid rounded" alt="St Paul's S.S. Bukinda">
                <div class="position-absolute bottom-0 start-0 w-100 p-3 text-white" style="background: rgba(0,0,0,0.5);">
                    <h5 class="mb-0">St Paul's S.S. Bukinda</h5>
                    <small>Experience our vibrant learning community</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Map with exact coordinates -->
    <div class="mt-5">
        <h4>Our Location</h4>
        <iframe 
            src="https://maps.google.com/maps?q=-1.204167,30.123889&z=15&output=embed" 
            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</main>

<style>
.card input, .card textarea {
    transition: all 0.3s;
}
.card input:focus, .card textarea:focus {
    box-shadow: 0 0 8px rgba(0, 128, 0, 0.3);
    border-color: #28a745;
}
</style>

<?php require 'inc_footer.php'; ?>
