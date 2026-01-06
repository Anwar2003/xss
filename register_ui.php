<?php require_once 'security.php'; ?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
        <form action="register_logic.php" method="post">
            <label>username</label>
            <input type="text" name="username">
            <br>
            <label>email</label>
            <input type="email" name="email">
            <br>
            <br>
            <label>password</label>
            <input type="password" name="password">
            <br>
            <input type="submit" name="register" value="register">
        </form>
    </center>
</body>
</html>