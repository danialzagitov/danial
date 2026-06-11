<?php
require_once "db.php";

$msg = "";

if ($_POST) {
    $login = $_POST["login"];
    $password = $_POST["password"];
    $fio = $_POST["fio"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE login='$login'");

    if (mysqli_num_rows($res) > 0) {
        $msg = "Такой логин уже есть";
    } else {
        mysqli_query($conn, "INSERT INTO users(login,password,fio,phone,email)
        VALUES('$login','$password','$fio','$phone','$email')");

        $msg = "Пользователь создан";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h1>Регистрация</h1>
    <p><?php echo $msg; ?></p>

    <form method="post">
        <input name="login" placeholder="Логин" required>
        <input name="password" type="password" placeholder="Пароль" required>
        <input name="fio" placeholder="ФИО" required>
        <input name="phone" placeholder="Телефон" required>
        <input name="email" type="email" placeholder="Email" required>
        <button>Создать пользователя</button>
    </form>

    <a href="index.php">Уже зарегистрированы? Войти</a>
</div>
</body>
</html>
