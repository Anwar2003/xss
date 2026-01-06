<?php
require_once 'security.php';

$host = "localhost";
$username = "root";
$password = "";
$database_name = "testdatabase";

$conn = new mysqli($host, $username, $password, $database_name);

if(isset($_POST["login"])){
    $email_form = $_POST["email"];
    $password_form = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email_form);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    if($result->num_rows >= 1){
        $hashed_password = $data["password"];
        $username = $data["username"];
        
        if(password_verify($password_form, $hashed_password)){
            echo "login data true";
            header("Location: home_page.php?username=" . urlencode($username));
            exit();
        }
    }
    else{
        echo "login data false";
    }
    
    $stmt->close();
}

$conn->close();
?>