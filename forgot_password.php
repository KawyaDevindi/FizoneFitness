<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "fitzone_fitness";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($username === "" || $new_password === "" || $confirm_password === "") {
        $message = "All fields are required.";
    } elseif ($new_password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        $sql = "UPDATE signup SET password = ? WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $new_password, $username);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $message = "Password reset successfully!";
                $success = true;
            } else {
                $message = "Username not found.";
            }
        } else {
            $message = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FitZone.lk</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/css/bootstrap.min.css" />

    <!-- AOS Library -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    <!-- Link to the services.css file -->
    <link rel="stylesheet" type="text/css" href="aboutus.css">

    <!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    
    .forgot-container {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    max-width: 400px;
    width: 100%;
    color: black;       
    text-align: left; }
    </style>

</head>
<body>
      <!-- Navigation Bar -->
      <nav class="navbar navbar-expand-lg bg-black navbar-dark sticky-top">
        <div class="container">
            <!-- Logo and Website Name -->
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="logo.jpg" alt="logo" width="150px" height="150px" class="me-5">
                <span class="fw-bold display-6">FitZone Fitness </span>
            </a>
            
            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
    
            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-2">
                  <a class="nav-link active fw-bold" href="home.html" onclick="setActive(this)">Home</a>
                </li>
                <li class="nav-item mx-2">
                  <a class="nav-link active fw-bold" href="aboutus.html" onclick="setActive(this)">About Us</a>
                </li>
                <li class="nav-item mx-2">
                  <a class="nav-link active fw-bold" href="services.html" onclick="setActive(this)">Services</a>
                </li>
                <li class="nav-item mx-2">
                  <a class="nav-link active fw-bold" href="membership.html" onclick="setActive(this)">Membership</a>
                </li>
                <li class="nav-item mx-2">
                  <a class="nav-link active fw-bold" href="contactus.html" onclick="setActive(this)">Contact Us</a>
                </li>
                <li class="nav-item mx-2">
                  <a class="nav-link active fw-bold" href="others.html" onclick="setActive(this)">Others</a>
                </li>
              </ul>
            </div>
            
        </div>
    </nav>
    
    <!-- Bootstrap JS (for Navbar Toggle on Mobile) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <center><div class="forgot-container">
    <h4 class="mb-3 text-center">Reset Your Password</h4>
    <?php if ($message): ?>
        <div class="alert <?php echo $success ? 'alert-success' : 'alert-danger'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    <form method="POST" onsubmit="return validateForm();">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" class="form-control" name="new_password" id="new_password" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
        </div>

        <button type="submit" class="btn btn-warning w-100">Reset Password</button>
    </form>
    <div class="mt-3 text-center">
        <a href="login.php">Back to Login</a>
    </div>
</div></center><br><br><br>

<script>
    function validateForm() {
        const newPassword = document.getElementById("new_password").value;
        const confirmPassword = document.getElementById("confirm_password").value;

        if (newPassword.length < 6) {
            alert("Password must be at least 6 characters.");
            return false;
        }

        if (newPassword !== confirmPassword) {
            alert("Passwords do not match.");
            return false;
        }

        return true;
    }
</script>

    <footer class="text-white pt-5 pb-3" style="background: url('bac.jpg') no-repeat center center / cover;">  
        <div class="container">
          <div class="row">
      
            <!-- Logo and Tagline -->
            <div class="col-md-3 mb-4">
              <h1 class="display-1 fw-bold"><font style="font-style: italic;">FZ</font></h1>
              <h5><font style="font-weight: bolder; font-family: Georgia, 'Times New Roman', Times, serif;"></font>FitZone Fitness Center</h5>
              <p class="fst-italic">Stay fit, Stay Healthy Your Target Here!</p>
            </div>
      
            <!-- Quick Links -->
            <div class="col-md-3 mb-4">
              <h5 class="fw-bold">Quick links</h5>
              <ul class="list-unstyled">
                <li><a href="home.html" class="text-white text-decoration-none">› Home</a></li>
                <li><a href="aboutus.html" class="text-white text-decoration-none">› About Us</a></li>
                <li><a href="services.html" class="text-white text-decoration-none">› Services</a></li>
                <li><a href="membership.html" class="text-white text-decoration-none">› Membership</a></li>
                <li><a href="contactus.html" class="text-white text-decoration-none">› Contact Us</a></li>
                <li><a href="others.html" class="text-white text-decoration-none">› Others</a></li>
              </ul>
            </div>
      
             <!-- Contact Info -->
             <div class="col-md-3 mb-4">
              <h5 class="fw-bold">Information</h5>
              <p>📞 077 675 8776</p>
              <p>📍 Kurunegala, Sri Lanka</p>
              <p>📧 Info@fitzone.lk</p>
              <p>🕒 Monday to Sunday 6am–9.30pm</p>
            </div>
    
            <!-- Social Media -->
          <div class="col-md-3 mb-4">
            <h5 class="fw-bold">Social Media</h5>
            <a href="https://web.facebook.com/" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.instagram.com/" class="btn btn-outline-light btn-sm rounded-circle"><i class="fab fa-instagram"></i></a>
          </div>
    
      
          </div>
      
          <!-- Copyright -->
          <div class="text-center mt-4 border-top pt-3 small">
            Copyright © 2025 FitZoneFitnessCenter | All Rights Reserved
        </div>
      </footer>
    
      <script>
        AOS.init({
          duration: 1000, // Animation duration in ms
          once: true // Only animate once when scrolling down
        });
      </script>
</body>
</html>

