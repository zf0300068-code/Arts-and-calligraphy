<?php

header("Content-Type: application/json");

include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$fullName = $data['fullName'];
$email = $data['email'];
$password = $data['password'];

$check = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) > 0){

    echo json_encode([
        "status" => "exists"
    ]);

} else {

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $insert = "INSERT INTO users(full_name,email,password)
               VALUES('$fullName','$email','$hashedPassword')";

    if(mysqli_query($conn, $insert)){

        echo json_encode([
            "status" => "success"
        ]);

    } else {

        echo json_encode([
            "status" => "error"
        ]);

    }
}

?>