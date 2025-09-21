<?php
session_start();
?>
<HTML>

<HEAD>
    <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset =
utf-8">
    <TITLE>
        CinePhoria | Онлайн-Кінотеатр
    </TITLE>
    <LINK rel="stylesheet" href="../assets/css/style.css" type="text/css">
    <LINK rel="preconnect" href="https://fonts.gstatic.com">
    <LINK href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Montserrat:wght@7@@;800;900@&display=swap" rel="stylesheet">
</HEAD>

<BODY>
    <!-- підключення меню до сайту -->
    <?php include 'menu.php'; ?>
    <div class="contact-us"> <!-- bb -->
        <nav class="line-menu">
            <h2 class="logo">Cine<span class="text-red">Phoria</span></h2>
            <ul>
                <li><a href="main.php">Головна</a></li>
                <li><a href="about-us.php">Про нас</a></li>
                <li><a href="catalogFilms.php">Каталог</a></li>
                <li><a href="contact-us.php">Зв'яжіться з нами</a></li>
                <?php
                if ($_SESSION['user']['login'] == null) {
                    echo '<li><a href="auth.php?action=login">Увійти</a></li>
                            <li><a href="auth.php?action=register" class="register">Зареєструватися</a></li>';
                }
                ?>
            </ul>
        </nav>
        <br><br><br><br><br><br><br><br><br>
        <div class="red">
            <div class="cu">
                <a>Зв'яжіться з нами!</a>
            </div>
            <div class="links">
                <div class="info">
                    Телефон: +380978000085<br>
                    Email: <a class="con" href="mailto:rakivan228@gmail.com">rakivan228@gmail.com</a><br>
                </div>
                <div class="icon">
                    <a href="https://www.instagram.com/netflix/"><img src="../assets/images/inst.svg" height="109px"></a>
                    <a href="#"><img src="../assets/images/tg.svg" height="109px"></a>
                    <a href="https://www.facebook.com/netflix/"><img src="../assets/images/fb.svg" height="109px"></a>
                </div>
            </div>
        </div>
    </div>

</BODY>

</HTML>