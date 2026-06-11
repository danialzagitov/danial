<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$msg = "";

if ($_POST) {
    $user_id = $_SESSION["user_id"];
    $course = $_POST["course"];
    $date = $_POST["date"];
    $payment = $_POST["payment"];

    mysqli_query($conn, "INSERT INTO applications(user_id,course,start_date,payment,status)
    VALUES('$user_id','$course','$date','$payment','Новая')");

    $msg = "Заявка отправлена";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая заявка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h1>Новая заявка</h1>
    <p><?php echo $msg; ?></p>

    <form method="post">
        <input name="course" placeholder="Название курса" required>
        <input name="date" placeholder="Дата начала" required>
        <select name="payment">
            <option>Наличными</option>
            <option>Переводом по номеру телефона</option>
        </select>
        <button>Отправить</button>
    </form>

    <a href="requests.php">Назад</a>
</div>
</body>
</html>
