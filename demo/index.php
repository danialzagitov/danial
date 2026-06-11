<?php
session_start();
require_once "db.php";

$msg = "";

if ($_POST) {
    $login = $_POST["login"];
    $password = $_POST["password"];

    if ($login == "Admin" && $password == "KorokNET") {
        $_SESSION["admin"] = 1;
        header("Location: admin.php");
        exit;
    }

    $res = mysqli_query($conn, "SELECT * FROM users WHERE login='$login' AND password='$password'");
    $user = mysqli_fetch_assoc($res);

    if ($user) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["fio"] = $user["fio"];
        header("Location: requests.php");
        exit;
    } else {
        $msg = "Неверный логин или пароль";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h1>Вход</h1>
    <p><?php echo $msg; ?></p>

    <form method="post">
        <input name="login" placeholder="Логин" required>
        <input name="password" type="password" placeholder="Пароль" required>
        <button>Войти</button>
    </form>

    <a href="register.php">Еще не зарегистрированы? Регистрация</a>
</div>
</body>
</html>
