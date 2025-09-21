<?php
session_start();
if ($_POST['options'] == $_SESSION['user']['tariff_id']) {
    $_SESSION['changeTariffError'] = 'Цей тарифний план вже встановлений.';
    header("Location: /page/profile.php");
} else {
    require_once('../config/connector.php');
    if ($_POST['options'] == 1) {
        $dateEnd = date("Y-m-d H:i:s", mktime(0, 0, 0, date("m")+1, date("d"), date("Y")));
    } else if ($_POST['options'] == 2) {
        $dateEnd = date("Y-m-d H:i:s", mktime(0, 0, 0, date("m")+6, date("d"), date("Y")));
    } else if ($_POST['options'] == 3) {
        $dateEnd = date("Y-m-d H:i:s", mktime(0, 0, 0, date("m")+12, date("d"), date("Y")));
    } 
    $query = mysqli_query($connect, 'UPDATE `user` SET `tariff_id` = "' . $_POST['options'] . '", `endTariff` = "'.$dateEnd.'"');
    if ($query) {
        $_SESSION['user']['tariff_id'] = $_POST['options'];
        $_SESSION['user']['endTariff'] = $dateEnd;
        $_SESSION['changeTariffError'] = 'Тарифний план успішно змінено. <br>Усі зміни вступили в дію!';
        header("Location: /page/profile.php");
    } else {
        $_SESSION['changeTariffError'] = 'Помилка під час зберігання тарифного плану.';
        header("Location: /page/profile.php");
    }
}
