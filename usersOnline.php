<?php

    session_start();

    require_once "functions.php";

    $message = "";
    $messageClass = "";

    $login = "";
    $password = "";


    if (isAuth())
    {
        $user = getCurrentUser();

        if ($user != null)
        {
            $message = "Сейчас на сайте "  .  $user ["name"] ;
        }
        else
        {
            $message = "Вы не вошли в систему";
            $messageClass = "error";
        }

    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online</title>
</head>
<body>
    <div class="container">
        <nav class="menu">
            <a href="index.php">Главная</a>
            <?php if (isAuth()): ?>
                <a href="addUser.php">Регистрация</a>
                <a href="cabinet.php">Вход</a>
                <a href="showUsers.php">Пользователи</a>
            <?php else: ?>
                <a href="addUser.php">Регистрация</a>
                <a href="login.php">Вход</a>
                <a href="showUsers.php">Пользователи</a>
            <?php endif; ?>
        </nav>
    
        <div class="card">
            <h2>OnlineCheck</h2>

            <?php 
                if ($message !== "") {
                    echo "<p class='$messageClass'>$message</p>";
                }
            ?>
            <p>
                <a href="cabinet.php">Перейти в личный кабинет</a>
            </p>
        </div>

    </div>
</body>
</html>