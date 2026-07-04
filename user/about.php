<?php include('header.php'); ?>

<style>
/* 🔷 About Heading Style */
.about-text {
    max-width: 1178px;
    font-size: 1rem;
    text-align: center;
    margin: 40px auto;
    padding: 30px;
    background: linear-gradient(135deg, #333, #888, #222);
    background-size: 300% 300%;
    animation: animateGradient 8s ease infinite;
    color: white;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(245, 236, 236, 0.7);
}
.about-text h2 {
    font-size: 2.2rem;
    margin-bottom: 20px;
}
.about-text p {
    margin: 10px 0;
    line-height: 1.5;
}
@keyframes animateGradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* 🔷 Card Styling */
.image-bg-section {
    position: relative;
    background-size: cover;
    background-position: center;
    min-height: 400px;
    display: flex;
    align-items: center;
    padding: 60px;
    margin: 65px;
    border-radius: 12px;
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
}
.image-bg-section.right-text {
    justify-content: flex-end;
    background-image: url('uploads/images/pexels-pixabay-159206.jpg');
}
.image-bg-section.left-text {
    justify-content: flex-start;
    background-image: url('uploads/images/pexels-pixabay-164745.jpg');
}
.image-bg-section .text-box {
    background-color: rgba(0, 0, 0, 0.7);
    color: #fff;
    max-width: 420px;
    padding: 30px;
    border-radius: 12px;
    text-align: left;
    box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
}

/* 🔷 Team Section */
.team-member {
    margin: auto;
    padding: 60px;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(245, 240, 240, 0.61);
}
.team-member img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    box-shadow: 0 0 13px rgba(253, 249, 249, 0.64);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.team-member img:hover {
    transform: scale(1.15);
    box-shadow: 0 0 20px rgba(255, 255, 255, 0.8);
}
.team-member h5 {
    margin-top: 15px;
    font-weight: 600;
    color: #fff;
}
.h2 {
    text-align: center;
    justify-content: center;
}
.team-member p {
    color: #eee;
    font-style: italic;
    font-size: 0.95rem;
}
</style>

<br><br><br><br><br><br><br><br>

<!-- 🔷 About Us Section -->
<div class="about-text">
    <h2>About Us</h2>
    <p>Welcome to <strong>SoundHub</strong>, your ultimate destination for the latest music, trending albums, and exclusive artist releases.</p>
    <p>Whether you're a casual listener or a music enthusiast, our site offers a rich library of music content with artist bios, album details, and much more.</p>
    <p>We are constantly evolving and growing, so stay tuned for more features!</p>
    <p><strong>Thank you for being part of our musical journey.</strong></p>
</div>

<!-- 🔷 Background Image with Right Text -->
<div class="image-bg-section right-text mt-2">
    <div class="text-box">
        <h3>Our Global Vision</h3>
        <p>We bring you the best beats from every corner of the world — experience the sound that unites us all.</p>
    </div>
</div>

<!-- 🔷 Background Image with Left Text -->
<div class="image-bg-section left-text">
    <div class="text-box">
        <h3>SoundHub Mission</h3>
        <p>Discover, listen, and share music like never before. We're building the future of digital sound.</p>
    </div>
</div>

<br><br><br>

<!-- 🔷 Team Section -->
<section class="container team-member mb-4">
    <h2 class="h2 mb-5">Meet Our Team</h2>
    <div class="row justify-content-center text-center">
        <div class="col-md-3 col-sm-6 mb-4">
            <h5>1. MUHAMMAD JAWAD HUSSAIN
            </h5>
            <p>CREATIVE BROTHER</p>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <h5>2. M. MOMIN</h5>
            <p>HOSTING  BROTHER</p>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <h5>3. M. ARMAN</h5>
            <p>DOCUMENTATION BROTHER</p>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <h5>4. HARIS</h5>
            <p>DOCUMENTATION BROTHER</p>
        </div>
    </div>
</section>

<?php include('footer.php'); ?>
