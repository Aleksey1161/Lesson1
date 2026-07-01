<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>
</head>
<body>
    <h1>Регистрация пользователей</h1>

    <nav>
        <a href="index.php">Главная</a>
        <a href="addUser.php">Регистрация</a>
        <a href="login.php">Вход</a>
        <a href="showUsers.php">пользователи</a>
        <a href="profile.php">Check</a>
    </nav>

    <div class="card">
        <h2>страница Регистрации</h2>
    <p>Это страница PHP-приложения </p>

    <?php
        $fileName = "users.txt";
        $usersCount = 0;

        if(file_exists($fileName))
        {
            $users = file($fileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $usersCount = count($users);
        }
        echo "<p>Количество пользователей: $usersCount</p>"
                
    ?>

    <p>Используйте страницу Регистрации</p>
    
    </div>
</body>
</html>    