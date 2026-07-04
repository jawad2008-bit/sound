<?php
include('header.php');
include('config.php');

if (isset($_POST['register'])) {
    $name     = mysqli_real_escape_string($connect, $_POST['name']);
    $email    = mysqli_real_escape_string($connect, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $contact  = mysqli_real_escape_string($connect, $_POST['contact']);
    $age      = intval($_POST['age']); 
    $city     = mysqli_real_escape_string($connect, $_POST['city']);
    $role     = mysqli_real_escape_string($connect, $_POST['role']);

    if ($age < 18) {
        echo "<script>alert('You must be at least 18 to register.'); window.location.href='register.php';</script>";
        exit();
    }

    if ($role === 'admin') {
        $checkAdmin = mysqli_query($connect, "SELECT COUNT(*) AS total FROM register WHERE role='admin'");
        $adminData = mysqli_fetch_assoc($checkAdmin);
        if ($adminData['total'] >= 1) {
            echo "<script>alert('Only one admin is allowed. Please register as a user.'); window.location.href='register.php';</script>";
            exit();
        }
    }

    $query = "INSERT INTO register (name, email, password, contact, age, city, role) 
              VALUES ('$name', '$email', '$password', '$contact', '$age', '$city', '$role')";

    if (mysqli_query($connect, $query)) {
        echo "<script>alert('Registration successful! Please login now.'); window.location.href='login.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: " . addslashes(mysqli_error($connect)) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #111;
    color: #fff;
}
.container {
    max-width: 500px;
    width: 90%;
    padding: 40px;
    background: linear-gradient(135deg, rgb(260, 107, 193), rgba(124, 61, 10, 1), rgba(211, 141, 36, 1));
    background-size: 300% 300%;
    animation: animateGradient 10s ease infinite;
    border-radius: 20px;
    box-shadow: 0 0 6px rgba(179, 154, 43, 0.84);
    margin: 80px auto;
}
@keyframes animateGradient {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}
h2 {
    text-align: center;
    margin-bottom: 25px;
}
label {
    font-weight: 500;
}
input[type="text"], input[type="email"], input[type="password"], input[type="number"], select {
    width: 100%;
    padding: 12px;
    margin: 10px 0 20px 0;
    background-color: rgba(196, 109, 11, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 8px;
    color: white;
}
input::placeholder {
    color: #ccc;
}
input:focus, select:focus {
    background-color: rgba(17, 1, 1, 0.86);
    outline: none;
    border-color: #fff;
    box-shadow: 0 0 8px rgba(247, 125, 55, 0.3);
}
button {
    width: 100%;
    padding: 12px;
    background-color: rgba(12, 10, 12, 1);
    border: none;
    border-radius: 8px;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: none;
}

</style>

</head>
<body>
<br><br><br><br><br>
<div class="container">
    <h2>USER REGISTRATION</h2>
    <form method="POST">
        <label for="name">Your Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>

        <label for="email">Your Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="">Select role</option>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>

        <label for="contact">Contact</label>
        <input type="text" id="contact" name="contact" placeholder="Enter your contact">

        <label for="age">Age</label>
        <input type="number" id="age" name="age" placeholder="Enter your age" required>

        <label for="city">City</label>
        <input type="text" id="city" name="city" placeholder="Enter your city">

        <button type="submit" name="register" id="registerBtn">REGISTER</button>
    </form>
</div>

</body>
</html>

<?php include('footer.php'); ?>
