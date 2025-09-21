<?php
session_start();
?>
<HTML>

<HEAD>
    <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset = utf-8">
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
    <div class="about-us"> <!-- bb -->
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
        <br><br><br><br><br><br><br><br>
        <div class="red">
            <a class="story">
                <p>Одного прекрасного дня в нашому місті з'явилася група людей, яка мріяла про створення особливого місця для кіносеансів. Вони бачили, як важливо мати кінотеатр, де глядачі зможуть насолоджуватися високоякісними фільмами та занурюватися в захопливий світ кіно.

                    Ця команда відданих програмістів розпочала створення проекту, який нагадував віддалений кінотеатр.

                    Кожен учасник команди працював над власною областю відповідальності. Одні стежили за архітектурою та дизайном, створюючи комфортну та захоплюючу атмосферу для глядачів, інші створювали зручну систему реєстрації.
                    Вони добре попрацювали і створили прекрасний проект для людей які хочуть відпочити разом подивившись у ввечері смішну комедію.</p>
                <p>
                    Також, напевно, вам цікаво чому наш кінотеатр називається "CinePhoria".
                    Назва "CinePhoria" поєднує два елементи - "Cine" і "Phoria".

                    "Cine" походить від слова "cinema" (кінотеатр) і асоціюється зі світом фільмів, кіно та кінематографією. Це створює зв'язок з фільмами та кінематографічною індустрією.

                    "Phoria" походить від грецького слова "phoria", що означає "радість" або "захоплення". Це слово відображає емоційну реакцію та задоволення, які можуть виникати у людей, коли вони дивляться фільми.

                    Таким чином, назва "CinePhoria" виражає поєднання кінематографії та радості, захоплення від фільмів. Вона створює враження про кінотеатр, який пяропонує широкий вибір фільмів та принесе вам задоволення від перегляду ваших улюблених кіношедеврів.
                </p>
            </a>
            <!-- <img class="documental" src="documentalphoto.png" height="420px"> -->
        </div>
    </div>

</BODY>

</HTML>