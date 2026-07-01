<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
</head>
<body>
        <div>
        <?php
        $fileName= "users.txt";
        if (!file_exists(($fileName)))
        {
            echo "<p>Файл не найден</p>";
        }
        else
        {
            $users = file($fileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            if (count($users) === 0)
            {
                echo "<p>Пользователей пока нет</p>";
            }
            else
            {
                echo "<table border='1'>";
                    echo "<tr>";
                        echo "<th>Логин</th>";
                        echo "<th>Пароль</th>";
                        echo "<th>Email</th>";
                        echo "<th>Name</th>";
                        echo "<th>City</th>";
                        echo "<th>Age</th>";
                    echo "</tr>";

                    foreach ($users as $user)
                    {
                        $parts = explode(":", $user);

                        echo "<tr>";
                            echo "<td>$parts[0]</td>";
                            echo "<td class='hash'>$parts[1]</td>";
                            echo "<td>$parts[2]</td>";
                            echo "<td>$parts[3]</td>";
                            echo "<td>$parts[4]</td>";
                            echo "<td>$parts[5]</td>";                            
                        echo "</tr>";                   
                    }       

                echo "</table>";
            }
        }


    function checkUser($login, $password)
    {
        $fileName = "users.txt";

        if(!file_exists($fileName))
        {
            return false;
        }

        $users = file($fileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach($users as $user)
        {
            $parts = explode(":", $user);

            if(count($parts) <6)
            {
                continue;
            }

            $storedLogin = $parts[0];
            $storedPasswordHash = $parts[1];

            if($storedLogin === $login && password_verify($password, $storedPasswordHash))
            {
                return true;
            }
        }
        return false;
    }
    $message = "";
    $password = "";

    $login ="";
    $password="";

    if ($_SERVER["REQUEST_METHOD"] === "POST")
    {
        $login = trim($_POST["login"]);
        $password = trim($_POST["password"]);

        if ($login === "" || $password = "")
        {
            $message ="Введите логин и пароль";
            $messageClass = "error";
        }
        elseif (checkUser($login, $password))
        {
            $message ="Добро пожаловать";
            $messageClass = "success";
        }
        else
        {
            $message ="Логин и пароль";
            $messageClass = "error";
        }
    }


    ?>
    </div>


</body>
</html>