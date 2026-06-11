<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$msg = "";

if ($_POST) {
    $text = $_POST["text"];
    mysqli_query($conn, "INSERT INTO reviews(user_id,text) VALUES('$user_id','$text')");
    $msg = "Отзыв добавлен";
}

$apps = mysqli_query($conn, "SELECT * FROM applications WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заявки</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h1>Мои заявки</h1>
    <p><?php echo $_SESSION["fio"]; ?></p>
    <p><?php echo $msg; ?></p>

    <a href="new_request.php">Новая заявка</a>
    <a href="logout.php">Выйти</a>

    <table>
        <tr>
            <th>Курс</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($apps)) { ?>
            <tr>
                <td><?php echo $row["course"]; ?></td>
                <td><?php echo $row["start_date"]; ?></td>
                <td><?php echo $row["payment"]; ?></td>
                <td><?php echo $row["status"]; ?></td>
            </tr>
        <?php } ?>
    </table>

    <h2>Отзыв</h2>
    <form method="post">
        <textarea name="text" required></textarea>
        <button>Отправить отзыв</button>
    </form>
</div>
</body>
</html>
