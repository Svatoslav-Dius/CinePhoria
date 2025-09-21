<?php
session_start();
$_SESSION['changePsw'] = [
    'oldPassword' => $_POST['oldPassword'],
    'newPassword' => $_POST['newPassword'],
    'newRepPassword' => $_POST['newRepPassword']
];
if (
    empty($_POST['oldPassword']) || empty($_POST['newPassword']) ||
    empty($_POST['newRepPassword']) ||
    $_POST['oldPassword'] == ' ' || $_POST['newPassword'] == ' ' ||
    $_POST['newRepPassword'] == ' '
) {
    $_SESSION['changePasswordError'] = 'Заповніть поля.';
    header("Location: /page/profile.php");
} else {
    require_once('../config/connector.php');
    $oldPsw = md5($salt.$_POST['oldPassword']);
    $newPsw = md5($salt.$_POST['newPassword']);
    $repPsw = md5($salt.$_POST['newRepPassword']);
    if ($oldPsw == $_SESSION['user']['password']) {
        if ($newPsw == $repPsw) {
            $query = mysqli_query($connect, 'UPDATE `user` SET `password` = "'.$newPsw.'" WHERE `login` = "'.$_SESSION['user']['login'].'"');
            if ($query) {
                $_SESSION['user']['password'] = $newPsw;
                unset($_SESSION['changePsw']);
                $_SESSION['changePasswordError'] = 'Успішно змінено.';
                header("Location: /page/profile.php");
            } else {
                $_SESSION['changePasswordError'] = 'Помилка під час зберігання нового пароля.';
                header("Location: /page/profile.php");
            }
        } else {
            $_SESSION['changePasswordError'] = 'Паролі не співпадають.';
            header("Location: /page/profile.php");
        }
    } else {
        $_SESSION['changePasswordError'] = 'Старий пароль не правильний.';
        header("Location: /page/profile.php");
    }
}
