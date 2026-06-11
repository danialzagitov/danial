<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: index.php");
    exit;
}

if ($_POST) {
    $id = $_POST["id"];
    $status = $_POST["status"];
    mysqli_query($conn, "UPDATE applications SET status='$status' WHERE id='$id'");
}

$apps = mysqli_query($conn, "SELECT applications.*, users.fio
FROM applications, users
WHERE applications.user_id = users.id");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Администратор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h1>Администратор</h1>
    <a href="logout.php">Выйти</a>

    <table>
        <tr>
            <th>ФИО</th>
            <th>Курс</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Изменить</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($apps)) { ?>
            <tr>
                <td><?php echo $row["fio"]; ?></td>
                <td><?php echo $row["course"]; ?></td>
                <td><?php echo $row["start_date"]; ?></td>
                <td><?php echo $row["payment"]; ?></td>
                <td><?php echo $row["status"]; ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                        <select name="status">
                            <option>Новая</option>
                            <option>Идет обучение</option>
                            <option>Обучение завершено</option>
                        </select>
                        <button>Сменить</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
