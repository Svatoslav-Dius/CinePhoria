<?php
session_start();
$_SESSION['sign'] = [
    'email' => $_POST['email'],
    'psw' => $_POST['password']
];
if (empty($_POST['email']) || empty($_POST['password']) || $_POST['email'] == ' ' || $_POST['password'] == ' ') {
    $_SESSION['loginError'] = 'Заповніть поля.';
    header("Location: /page/auth.php?action=login");
} else {
    require_once('../config/connector.php');
        $password = $_POST['password'];
        $md5 = md5($salt.$password);
        $query = mysqli_query($connect, 'SELECT * FROM `user` WHERE `login` = "' . $_POST['email'] . '" AND `password` = "' . $md5 . '"');
   if (mysqli_num_rows($query) <= 0){
        $_SESSION['loginError'] = 'Введено неправильні дані. Спробуйте ще раз';
        header("Location: /page/auth.php?action=login");
    } else {
        $query = mysqli_fetch_all($query, 1);
        $_SESSION['user'] = [
            'login' => $query[0]['login'],
            'password' => $query[0]['password'],
            'role' => $query[0]['role'],
            'tariff_id' => $query[0]['tariff_id'],
            'endTariff' => $query[0]['endTariff']
        ];
        header("Location: /page/main.php");
        unset($_SESSION['sign']);
    }
}
// print_r($_POST);
// $_SESSION['registerError'] = 'error'
