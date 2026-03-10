<?php

$servername = "localhost"; 
$username = "root";
$password = ""; 
$dbname = "orders_db"; 


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $deliveryPickup = $_POST['deliveryPickup'];
    $address = isset($_POST['address']) ? $_POST['address'] : null;
    $specialInstructions = isset($_POST['specialInstructions']) ? $_POST['specialInstructions'] : null;

    
    $sql = "INSERT INTO orders (name, email, phone, delivery_pickup, address, special_instructions)
            VALUES (?, ?, ?, ?, ?, ?)";

    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssssss", $name, $email, $phone, $deliveryPickup, $address, $specialInstructions);

      
        if ($stmt->execute()) {
            echo "Order submitted successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}


$conn->close();
?>
