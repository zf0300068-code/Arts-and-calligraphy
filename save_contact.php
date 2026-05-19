<?php
$conn = new mysqli("localhost", "root", "", "aura_script");

if ($conn->connect_error) {
    die("Connection failed");
}

// Data lena
$name = $_POST['name'];
$email = $_POST['email'];
$service = $_POST['service'];
$message = $_POST['message'];

// Secure query (BEST PRACTICE)
$stmt = $conn->prepare("INSERT INTO contacts (name, email, service, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $service, $message);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
$conn->close();
?>