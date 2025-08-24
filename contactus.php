<?php
$conn = mysqli_connect("localhost", "root", "", "fitzone_fitness");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phoneno = $_POST["phoneno"];
    $subject = $_POST["subject"];
    $message = $_POST["message"];

    $stmt = $conn->prepare("INSERT INTO contactprocess (name, email, phoneno, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phoneno, $subject, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Thank you for contacting us, $name!'); window.location.href='contactus.html';</script>";
    } else {
        echo "<script>alert('Failed to submit the form. Please try again.'); window.history.back();</script>";
    }

    $stmt->close();
}

$conn->close();
?>

