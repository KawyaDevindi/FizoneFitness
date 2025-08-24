<?php
session_start();

// Only allow access if logged in
if (!isset($_SESSION['username'])) {
    echo "<script>
            alert('You must log in to register for a membership.');
            window.location.href = 'login.php'; 
          </script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $plan  = $_POST['plan'];

    // Connect to your database (replace with your details)
    $conn = new mysqli("localhost", "root", "", "fitzone_fitness");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO mycontactus (name, email, phone, plan) 
            VALUES ('$name', '$email', '$phone', '$plan')";

    if ($conn->query($sql) === TRUE) {
        // ✅ Alert and Redirect
        echo "
        <script>
            alert('Thank you for registering, $name!');
            window.location.href = 'membership.html';
        </script>
        ";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>

