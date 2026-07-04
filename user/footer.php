<footer class="footer">
<div class="footer_container d-flex flex-xl-row flex-column align-items-start justify-content-start">
	<div class="newsletter_container">
		<div class="newsletter_title"><h2>Subscribe for a cookie.</h2></div>
		<form action="" method="POST" id="newsletter_form" class="newsletter_form">
			<input type="email" name="email" id="footerInput" placeholder="Your E-mail" required>
			<input type="hidden" name="action" value="subscribe">
			<button class="newsletter_button" type="submit">Subscribe</button>
		</form>
	</div>

	<div class="footer_lists d-flex flex-sm-row flex-column align-items-start justify-content-start ml-xl-auto">
		<div class="footer_list">
			<div class="footer_list_title">Useful Links</div>
			<ul>
				<li><a href="index.html">Home</a></li>
				<li><a href="about.html">About us</a></li>
				<li><a href="#">Music</a></li>
				<li><a href="blog.html">News</a></li>
			</ul>
		</div>
	</div>
</div>

<div class="copyright_bar">
	<span>
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | Made by <a href="#" target="_blank">2408G4</a>
</span>
</div>
</footer>
</div>

<style>
#footerInput {
	color: white;
	background: #222;
	border: 1px solid #444;
	padding: 10px;
	width: 250px;
	border-radius: 4px;
}

#footerInput::placeholder {
	color: #ccc;
}

.newsletter_form {
	display: flex;
	gap: 5px;
}

.newsletter_button {
	all: unset;
	cursor: pointer;
	color: white;
	background: #e74c3c;
	padding: 10px 15px;
	border-radius: 4px;
	text-align: center;
}
</style>

<script src="js/jquery-3.2.1.min.js"></script>
<script src="styles/bootstrap-4.1.2/popper.js"></script>
<script src="styles/bootstrap-4.1.2/bootstrap.min.js"></script>
<script src="plugins/greensock/TweenMax.min.js"></script>
<script src="plugins/greensock/TimelineMax.min.js"></script>
<script src="plugins/scrollmagic/ScrollMagic.min.js"></script>
<script src="plugins/greensock/animation.gsap.min.js"></script>
<script src="plugins/greensock/ScrollToPlugin.min.js"></script>
<script src="plugins/OwlCarousel2-2.2.1/owl.carousel.js"></script>
<script src="plugins/easing/easing.js"></script>
<script src="plugins/progressbar/progressbar.min.js"></script>
<script src="plugins/parallax-js-master/parallax.min.js"></script>
<script src="plugins/jPlayer/jquery.jplayer.min.js"></script>
<script src="plugins/jPlayer/jplayer.playlist.min.js"></script>
<script src="js/custom.js"></script>

</body>
</html>

<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ✅ only run if subscription form is submitted
if (!empty($_POST['action']) && $_POST['action'] === 'subscribe' && !empty($_POST['email'])) {
	$subscriberEmail = $_POST['email'];

	require __DIR__ . '/PHPMailer-master/src/Exception.php';
	require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
	require __DIR__ . '/PHPMailer-master/src/SMTP.php';

	$mail = new PHPMailer(true);

	try {
		$mail->isSMTP();                                     
		$mail->Host       = 'smtp.gmail.com';                
		$mail->SMTPAuth   = true;                            
		$mail->Username   = 'ahmedkhaan8234@gmail.com';      
		$mail->Password   = 'geon wsme fiih lsqw';           
		$mail->SMTPSecure = 'tls';                           
		$mail->Port       = 587;

		$mail->setFrom('ahmedkhaan8234@gmail.com', 'Ahmed Khan');
		$mail->addAddress($subscriberEmail);

		$mail->isHTML(true);
		$mail->Subject = 'Thanks for subscribing!';
		$mail->Body    = "
			Here’s your virtual cookie! 🍪 <br>
			Dear subscriber,<br>
			Thank you for subscribing for a cookie! 🍪<br>
			We’re thrilled to have you here — stay tuned for sweet updates, news, and more virtual cookies delivered right to your inbox!<br>
			— Your friendly Cookie Team 🥳
		";

		$mail->send();
		echo "<script>alert('Thank you for subscribing! Email sent successfully.');</script>";
	} catch (Exception $e) {
		echo "<script>alert('Error sending subscription email: {$mail->ErrorInfo}');</script>";
	}
}
?>
