<?php
require_once 'security.php';

$host = "localhost";
$username = "root";
$password = "";
$database_name = "testdatabase";

$conn = new mysqli($host, $username, $password, $database_name);

if(isset($_POST["add_comment"])){
    $comment = $_POST["comment"];

    $stmt = $conn->prepare("INSERT INTO comments (comment_text) VALUES (?)");
    $stmt->bind_param("s", $comment);
    $result = $stmt->execute();
    
    if($result == true){
        echo "insertion done";
    }
    
    $stmt->close();
}

$conn->close();
?>