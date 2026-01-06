<?php
require_once 'security.php';

$username = $_GET["username"];
$host = "localhost";
$username_db = "root";
$password = "";
$database_name = "testdatabase";

$conn = new mysqli($host, $username_db, $password, $database_name);

$sql_select = "SELECT * FROM comments";
$result = $conn->query($sql_select);
$data = $result->fetch_all();
foreach($data as $key => $value){
    foreach($value as $key => $comment_data){
        echo safe_output($comment_data)."<br>";
    }
}

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hello <?php echo $username; ?> in home page</h1>
    <form action="add_comment_logic.php" method="post">
        <textarea name="comment">

        </textarea>
        <input type="submit" name="add_comment" value="add comment">


    </form>
</body>
</html>