<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aura_script";

// Database Connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed"]));
}

// Data Receive karna
$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $fname = $data['firstName'];
    $lname = $data['lastName'];
    $email = $data['email'];
    $address = $data['address'];
    $city = $data['city'];
    $zip = $data['zip'];
    $product = $data['productName'];
    $price = $data['price'];

    $sql = "INSERT INTO orders (first_name, last_name, email, address, city, zip, product_name, price) 
            VALUES ('$fname', '$lname', '$email', '$address', '$city', '$zip', '$product', '$price')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Order Saved"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
}

$conn->close();
?>
