<?php
include('config.php');
include('header.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';
require __DIR__ . '/fpdf/fpdf.php';

$message = '';

$event = isset($_GET['event']) ? urldecode($_GET['event']) : '';
$location = isset($_GET['location']) ? urldecode($_GET['location']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event = trim($_POST['event']);
    $location = trim($_POST['location']);
    $email = trim($_POST['email']);
    $date = date('Y-m-d');

    if (!empty($event) && !empty($location) && !empty($email)) {
        try {
            $stmt = $connect->prepare("INSERT INTO tickets (`event`, `location`, `email`, `booking_date`) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $event, $location, $email, $date);
            $stmt->execute();
            $stmt->close();

            $pdf = new FPDF();
            $pdf->AddPage();
            $pdf->SetFillColor(230, 240, 255);
            $pdf->Rect(0, 0, 210, 297, 'F');

            $pdf->SetFont('Arial', 'B', 20);
            $pdf->SetTextColor(0, 102, 204);
            $pdf->Cell(0, 20, '🎟️ Ticket Confirmation', 0, 1, 'C');
            $pdf->Ln(10);

            $pdf->SetFillColor(255, 255, 255);
            $pdf->SetTextColor(0);
            $pdf->SetDrawColor(0, 102, 204);
            $pdf->SetLineWidth(0.5);
            $pdf->Rect(20, 50, 170, 100, 'D');

            $pdf->SetFont('Arial', '', 14);
            $pdf->SetXY(30, 60);
            $pdf->Cell(0, 10, "Event: $event", 0, 1);
            $pdf->SetX(30);
            $pdf->Cell(0, 10, "Location: $location", 0, 1);
            $pdf->SetX(30);
            $pdf->Cell(0, 10, "Date: $date", 0, 1);
            $pdf->SetX(30);
            $pdf->Cell(0, 10, "Email: $email", 0, 1);

            $pdf->SetXY(0, 250);
            $pdf->SetFont('Arial', 'I', 10);
            $pdf->SetTextColor(128);
            $pdf->Cell(0, 10, 'Thank you for booking with us!', 0, 0, 'C');

            if (!is_dir(__DIR__ . "/tickets")) {
                mkdir(__DIR__ . "/tickets", 0777, true);
            }
            $pdfPath = __DIR__ . "/tickets/ticket_" . time() . ".pdf";
            $pdf->Output('F', $pdfPath);

            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'ahmedkhaan8234@gmail.com';
            $mail->Password   = 'geon wsme fiih lsqw';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('ahmedkhaan8234@gmail.com', 'Ahmed Khan');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "🎟️ Your Ticket is Booked!";
            $mail->Body = "
                <p>Hi 👋,</p>
                <p>Your ticket for <strong>$event</strong> at <strong>$location</strong> has been booked successfully! 🎶✨</p>
                <p>Please find your ticket attached as a PDF file.</p>
                <p>Thanks for choosing us! 🙏😊</p>
            ";

            $mail->addAttachment($pdfPath);

            $mail->send();

            $message = "✅ Ticket booked and PDF sent successfully!";
        } catch (Exception $e) {
            $message = "❌ Error: " . $e->getMessage();
        }
    } else {
        $message = "❌ Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Ticket</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: url('uploads/images/pexels-pixabay-159376.jpg') no-repeat center center fixed;
    background-size: cover;
    position: relative;
}
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    backdrop-filter: blur(4px);
    background-color: rgba(0,0,0,0.5);
    z-index: 0;
}
.ticket_form_container {
  position: relative;
  z-index: 1;
  max-width: 400px;
  margin: 100px auto;
  background: #1d1d1d;
  padding: 30px;
  border-radius: 20px;
  box-shadow: 0 0 20px rgba(0,0,0,0.4);
  text-align: center;
}
.ticket_title {
  color: #c9c9c9;
  margin-bottom: 20px;
}
.ticket_input {
  width: 100%;
  padding: 12px;
  margin-bottom: 15px;
  background: #333;
  border: none;
  color: #fff;
  border-radius: 5px;
  font-size: 14px;
}
.ticket_button {
  background: linear-gradient(to right, #fd3463, #e6b0e3);
  color: white;
  padding: 12px 25px;
  border: none;
  border-radius: 20px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s ease;
}
.ticket_button:hover {
  background: #96546f;
}
</style>
<script>
function confirmBooking() {
    return confirm("Are you sure you want to book this ticket?");
}
</script>
</head>
<body>
<br><br><br><br>
<div class="ticket_form_container">
  <h2 class="ticket_title">🎟️ Book Your Ticket</h2>
  <form method="POST" onsubmit="return confirmBooking();" class="ticket_form">
    <select name="event" required class="ticket_input">
      <option value="">--Select Event--</option>
      <option value="Electric Castle Festival" <?= ($event=='Electric Castle Festival')?'selected':'' ?>>Electric Castle Festival</option>
      <option value="Ultra Music Festival" <?= ($event=='Ultra Music Festival')?'selected':'' ?>>Ultra Music Festival</option>
      <option value="Untold Festival" <?= ($event=='Untold Festival')?'selected':'' ?>>Untold Festival</option>
      <option value="Sun Kissed Festival" <?= ($event=='Sun Kissed Festival')?'selected':'' ?>>Sun Kissed Festival</option>
      <option value="Vikings Festival" <?= ($event=='Vikings Festival')?'selected':'' ?>>Vikings Festival</option>
    </select>

    <select name="location" required class="ticket_input">
      <option value="">--Select Location--</option>
      <option value="Cluj, Romania" <?= ($location=='Cluj, Romania')?'selected':'' ?>>Cluj, Romania</option>
      <option value="Miami, USA" <?= ($location=='Miami, USA')?'selected':'' ?>>Miami, USA</option>
      <option value="Paris, France" <?= ($location=='Paris, France')?'selected':'' ?>>Paris, France</option>
      <option value="Oslo, Norway" <?= ($location=='Oslo, Norway')?'selected':'' ?>>Oslo, Norway</option>
    </select>

    <input type="email" name="email" placeholder="Enter your email" required class="ticket_input">

    <button type="submit" class="ticket_button">Book Ticket</button>
  </form>
</div>

<?php include('footer.php'); ?>

<?php if (!empty($message)): ?>
<script>
alert("<?= addslashes($message) ?>");
</script>
<?php endif; ?>

</body>
</html>
