<?php
session_start();
session_destroy();
header("Location: ../../page/main.php");
?>