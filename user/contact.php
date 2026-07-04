
<?php
include('header.php');
include('config.php'); // 👈 make sure this contains your DB connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    $subject = mysqli_real_escape_string($connect, $_POST['subject']);
    $message = mysqli_real_escape_string($connect, $_POST['message']);

    $query = "INSERT INTO contact_messages (name, email, subject, message) 
              VALUES ('$name', '$email', '$subject', '$message')";

    if (mysqli_query($connect, $query)) {
        echo "<script>document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('success-message').style.display = 'block';
        });</script>";
    } else {
        echo "<script>alert('Error saving message: " . addslashes(mysqli_error($connect)) . "');</script>";
    }
}
?>

<style>
.contact_form_container, .contact_info {
  background: #1d1d1d;
  padding: 30px;
  height: 485px;
  border-radius: 20px;
  box-shadow: 0 0 20px rgba(0,0,0,0.4);
}
.contact_info_list img {
  width: 100%;
  max-width: 650px; /* Adjust this as needed */
  height: 370px;
  border-radius: 10px; /* Optional: for rounded corners */
}

.contact_input {
  width: 100%;
  padding: 12px;
  margin-bottom: 15px;
  background: #333; 
  border: none;
  color: #fff;
  border-radius: 5px;
}
.contact_title{
    color: #4e4646ff;
}
.contact_button {
   background: linear-gradient(to right, #fd3463ff, #e6b0e3ff);
  color: white;
  padding: 12px 25px;
  border: none;
  border-radius: 20px;
  font-weight: bold;
  transition: background 0.3s ease;
}

.contact_button:hover {
  background: #96546fff, #fd6e90ff;
}

   
    .form-control { 
         background-color:rgba(92, 89, 89, 0.49) ;
    }

    .table.img {
        border-radius: 8px;
        width: 380px;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
    }

    /* 🔷 Contact Banner Style */
.contact-banner {
    display: flex;
background-image: url('uploads/images/pexels-pixabay-159376.jpg');

    background-size: cover;
    background-position: center;
    height: 375px;
    align-items: center;
    justify-content: center;
    position: relative;
   
    /* margin: 75px 91px 20px 265px; Adjust margin if needed */
    box-shadow: 0 0 25px rgba(253, 249, 249, 0.77);
}

/* Dark overlay for text visibility */
.contact-banner .overlay {
    background-color: rgba(32, 31, 31, 0.5);
    padding: 2px;
    border-radius: 16px;
    text-align: center;
}

.contact-banner h1 {
    color: #fff;
    font-size: 3rem;
    margin: 0;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
}
/* ✅ Second Banner (Sound Info) */
.sound-info-banner {
     
    background-color: rgba(255, 255, 255, 0.1); /* Transparent feel */
        /* margin: 75px 70px 45px 190px;  */
    padding: 40px;
    border-radius: 12px;
    text-align: center;
    margin: 170px;
    box-shadow: 0 0 25px rgba(105, 97, 97, 0.76);
}
.sound-info-banner h2 {
    font-size: 2rem;
    color: rgba(117, 107, 107, 0.77);
    margin-bottom: 15px;
}
.sound-info-banner p {
    font-size: 1.1rem;
    color: rgba(117, 107, 107, 0.77);
    margin-bottom: 30px;
}
.sound-info-banner .sound-image {
    width: 380px;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
}



</style>
<br><br><br>
<!--  Contact Banner Section -->
<div class="contact-banner mt-5">
  <div class="overlay">
    <h1>Contact Us</h1>
  </div>
</div>
<!--  Second Banner: About Sound -->
<div class="sound-info-banner">
  <div class="text-content mt-4">
    <h2>Feel the Power of Sound</h2>
    <p>Sound is not just music, it's emotion, energy, and connection. At SoundHub, we believe every beat has a story.</p>
    <img src="uploads/images/img.jpg" alt="Sound Speaker" class="sound-image">
  </div>
</div>
<!-- -  Success Message Box -->
<div id="success-message" style="display: none; text-align:center; background: #c076aaff; color: white; padding: 15px; margin: 20px auto; border-radius: 10px; width: 80%; max-width: 500px;">
  Your message has been submitted successfully!
</div>

<!-- Contact -->
<div class="contact">
  <div class="container">
    <div class="row">

      <!-- Contact Form -->
      <div class="col-lg-6">
        <div class="contact_form_container">
          <div class="contact_title">Send us a message</div>
          <br><br>
          <form action="#" class="contact_form" id="contact_form">
            <input type="text" class="contact_input" placeholder="Name" required>
            <input type="email" class="contact_input" placeholder="E-mail" required>
            <input type="text" class="contact_input" placeholder="Subject">
            <textarea class="contact_input contact_textarea" placeholder="Message" required></textarea>
            <br><br>
            <button type="submit" class="contact_button">Send Message</button>
          </form>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="col-lg-6 contact_col">
        <div class="contact_info">
          <div class="contact_title">Where to find us</div>
          <div class="contact_text">
            <p>In vitae nisi aliquam, scelerisque leo a, volutpat sem...</p>
          </div>
          <div class="contact_info_list">
            <img src="uploads/images/pexels-pixabay-38271.jpg" alt="" class="img-fluid">
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!--  JavaScript for form submission message -->
<script>
document.getElementById("contact_form").addEventListener("submit", function(e) {
  e.preventDefault(); // form page reload hone se rokta hai
  document.getElementById("success-message").style.display = "block";
  // Form ko reset bhi karna ho to:
  document.getElementById("contact_form").reset();
});
</script>

<br><br>
<?php include('footer.php'); ?>






