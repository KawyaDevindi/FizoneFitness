<?php
$conn = mysqli_connect("localhost", "root", "", "fitzone_fitness");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = $_POST['fullName'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $cardName = $_POST['cardName'];
    $cardNumber = $_POST['cardNumber'];

    // Insert data
    $sql = "INSERT INTO payments (full_name, address, email, cardholder_name, card_number)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $fullName, $address, $email, $cardName, $cardNumber);

    if ($stmt->execute()) {
        echo "<script>alert('Payment succesfully'); window.location.href='others.html';</script>";
    } else {
        echo "<script>alert('Failed to save the details. Please try again.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>