<?php
if (!$_SESSION) session_start();
date_default_timezone_set("Europe/Kiev");
$connect = mysqli_connect('localhost:3307', 'root', '', 'CinePhoria');
$salt = "randomstrspesialforthissitefrombestpeople2_dog";
// print_r($connect);
