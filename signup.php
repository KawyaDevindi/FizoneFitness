<?php
/* ----------  DATABASE CONNECTION ---------- */
$host = "localhost";
$user = "root";          // XAMPP/WAMP default user
$pass = "";              // XAMPP/WAMP default password
$db   = "fitzone_fitness";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

/* ----------  HANDLE FORM POST ---------- */
$feedback = "";    // message we’ll show inside the page

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* 1. Read and trim user input */
    $first_name     = trim($_POST['first_name'] ?? "");
    $last_name      = trim($_POST['last_name'] ?? "");
    $email          = trim($_POST['email'] ?? "");
    $username       = trim($_POST['username'] ?? "");
    $password       = trim($_POST['password'] ?? "");
    $confirm        = trim($_POST['confirm_password'] ?? "");

    /* 2. Basic server‑side validation */
    if ($username === "" || $password === "" || $first_name === "" || $last_name === "" || $email === "") {
      $feedback = "All fields are required.";
    } elseif ($password !== $confirm) {
        $feedback = "Passwords do not match.";
    } else {
       /* 3. Directly use the password without hashing */
    $hash = $password; // ⚠️ Plain text storage (only for educational/demo purposes)

    $sql = "INSERT INTO signup (first_name, last_name, email, username, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $first_name, $last_name, $email, $username, $hash);


    if ($stmt->execute()) {
      // success – start session and set session variable
      session_start();
      $_SESSION['username'] = $username;
  
      echo "<script>
              alert('Signup successful. You can now log in!');
              window.location.href = 'home.html';
            </script>";
      exit;
  }else {
            // duplicate username or other DB error
            $feedback = "Signup failed: " . 
                        ($stmt->errno === 1062 ? "Username already exists." : $stmt->error);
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
  body {background:#f8f9fa;}
  .card {max-width:420px;margin:60px auto;}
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

    <div class="card shadow-sm">
      <div class="card-body">
          <h3 class="card-title text-center mb-4">FitZone Signup</h3>
  
          <!-- feedback from PHP -->
          <?php if ($feedback !== ""): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($feedback) ?></div>
          <?php endif; ?>
  
          <form method="POST" id="signupForm" novalidate>
              <div class="mb-3">
                   <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
              </div>

              <div class="mb-3">
                   <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
              </div>

              <div class="mb-3">
                  <input type="email" name="email" class="form-control" placeholder="Email" required>
              </div>

              <div class="mb-3">
                  <input type="text" name="username" class="form-control"placeholder="Username" required>
              </div>
  
              <div class="mb-3">
                  <input type="password" name="password" id="password" class="form-control" minlength="6" pattern=".{6,}" placeholder="Password" required>
              </div>
  
              <div class="mb-3">
                  <input type="password" name="confirm_password" id="confirmPassword" class="form-control" minlength="6" pattern=".{6,}" placeholder="Confirm Password" required>
                  <div class="invalid-feedback">
                      Passwords do not match
                  </div>
              </div>
  
              <button type="submit" class="btn btn-warning w-100">Sign Up</button>
              <p class="text-center mt-3 mb-0">
                  Already registered? <a href="login.php">Log in</a>
              </p>
          </form>
      </div>
  </div>
  
  <!-- Bootstrap JS bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
  /* ---------- Client‑side match check ---------- */
  document.getElementById('signupForm').addEventListener('submit', function (e) {
      const pw  = document.getElementById('password');
      const cpw = document.getElementById('confirmPassword');
  
      if (pw.value !== cpw.value) {
          cpw.classList.add('is-invalid');
          e.preventDefault();            // stop form submission
      }
  });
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