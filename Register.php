<?php
$firstName = $_POST['firstName'];
$secondName = $_POST['secondName'];
$email = $_POST['email'];
$phoneNo = $_POST['number'];
$password = $_POST['password'];

$conn = new mysqli('localhost', 'root', '', 'register');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}else{
    $stmt = $conn->prepare("INSERT INTO users (firstName, secondName, email, phoneNo, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $firstName, $secondName, $email, $phoneNo, $password);
    $stmt->execute();
    echo "Registration successful!";
    $stmt->close();
    $conn->close();
}

?>