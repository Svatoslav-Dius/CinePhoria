<?php
session_start();
$_SESSION['reg'] = [
    'email' => $_POST['newEmail'],
    'psw' => $_POST['newPassword'],
    'rpsw' => $_POST['newRepPassword']
];
if (empty($_POST['newEmail']) || empty($_POST['newPassword']) || empty($_POST['newRepPassword']) || $_POST['newEmail'] == ' ' || $_POST['newPassword'] == ' ' || $_POST['newRepPassword'] == ' ') {
    $_SESSION['registerError'] = 'Заповніть поля.';
    header("Location: /page/auth.php?action=register");
} else {
    if (empty($_POST['options'])) {
        $_SESSION['registerError'] = 'Виберіть тариф.';
        header("Location: /page/auth.php?action=register");
    } else if ($_POST['newPassword'] != $_POST['newRepPassword']) {
        $_SESSION['registerError'] = 'Паролі не співпадають.';
        header("Location: /page/auth.php?action=register");
    } else {
        require_once('../config/connector.php');
        $password = $_POST['newPassword'];
        $md5 = md5($salt . $password);
        if ($_POST['options'] == 1) {
            $dateEnd = date("Y-m-d H:i:s", mktime(0, 0, 0, date("m") + 1, date("d"), date("Y")));
        } else if ($_POST['options'] == 2) {
            $dateEnd = date("Y-m-d H:i:s", mktime(0, 0, 0, date("m") + 6, date("d"), date("Y")));
        } else if ($_POST['options'] == 3) {
            $dateEnd = date("Y-m-d H:i:s", mktime(0, 0, 0, date("m") + 12, date("d"), date("Y")));
        }
        try {
            $query = mysqli_query($connect, 'INSERT INTO `CinePhoria`.`user` (`login`, `password`, `tariff_id`, `endTariff`) 
            VALUES ("' . $_POST['newEmail'] . '", "' . $md5 . '", "' . $_POST['options'] . '", "' . $dateEnd . '")');
            if ($query) {
                header("Location: /page/auth.php?action=login");
                unset($_SESSION['reg']);
            } else {
                $_SESSION['registerError'] = 'Такий акаунт вже зареєстровано.';
                header("Location: /page/auth.php?action=register");
            }
        } catch (\Throwable $th) {
            $_SESSION['registerError'] = 'Такий акаунт вже зареєстровано.';
            header("Location: /page/auth.php?action=register");
        }
    }
}
// print_r($_POST);
// $_SESSION['registerError'] = 'error'
