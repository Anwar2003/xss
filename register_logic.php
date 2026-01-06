<?php
require_once 'security.php';

$host = "localhost";
$username = "root";
$password = "";
$database_name = "testdatabase";

$conn = new mysqli($host, $username, $password, $database_name);

if(isset($_POST["register"])){
    $username_form = $_POST["username"];
    $email_form = $_POST["email"];
    $password_form = $_POST["password"];

    $hashed_password = password_hash($password_form, PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username_form, $email_form, $hashed_password);
    $result = $stmt->execute();
    
    if($result == true){
        echo "insertion done";
    }
    
    $stmt->close();
}

$conn->close();
?>