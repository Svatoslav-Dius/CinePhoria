<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ua">

<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>CinePhoria | Онлайн-Кінотеатр</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <!-- підключення меню до сайту -->
    <?php include 'menu.php'; ?>
    <!-- титульний блок з фоном бібліотеки -->
    <div class="title title-main">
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
        <!-- верхні клавіші авторизації -->
        <!-- <div class="top-buttons">
            
        </div> -->
        <!-- заголовок і кнопки на титулці -->
        <div class="header">
            <h1>онлайн-кінотеатр</h1>
            <h4>дивіться улюблені фільми онлайн у зручному форматі</h4>
            <a href="#silver"><button class="purchase">купити від 400₴</button></a>
            <!-- стрілочка скролу до контенту сайту -->
            <a href="#scrollTo"><img src="../assets/images/arrow-down_icon-icons.com_72377.png" alt=""></a>
        </div>
    </div>
    <!-- контент сайту -->
    <div class="content" id="scrollTo">
        <!-- переваги онлайн-бібліотеки -->
        <div class="advantages">
            <h2>що пропонує наш кінотеатр?</h2>
            <!-- секція переваг -->
            <div class="block">
                <!-- лівий блок секції -->
                <div class="left-side">
                    <h3>Комфортність перегляду</h3>
                    <p>
                        У нас зручний інтерфейс і доступні фільми у кількох форматах. Забезпечена висока якість відео та звуку для кращого враження від перегляду.
                    </p>
                </div>
                <!-- правий блок секції -->
                <div class="right-side">
                    <img src="../assets/images/audience.png" alt="" width="200">
                </div>
            </div>
            <!-- секція 2 -->
            <div class="block">
                <div class="left-side">
                    <img src="../assets/images/audience2.png" alt="" width="200">
                </div>
                <div class="right-side">
                    <h3>Доступність</h3>
                    <p>
                        У нас широкий асортимент фільмів з різних жанрів та країн. Також у нас Проводяться конкурси з подарунками або можливістю отримати безкоштовний доступ до певних фільмів.
                    </p>
                </div>
                <div class="phone right-side">
                    <img src="../assets/images/image_2023-01-18_22-44-03.png" alt="">
                </div>
            </div>
            <!-- секція 3 -->
            <div class="block">
                <div class="left-side">
                    <h3>Зручність</h3>
                    <p>
                        Онлайн-кінотеатр дає можливість доступу до фільмів з будь-якого місця, яке має підключення до Інтернету. Користувач може завантажувати кіно на пристрої, дивитись їх онлайн, шукати фільми за ключовими словами, а також користуватися додатковими функціями які надаються нашим сервісом.
                    </p>
                </div>
                <div class="right-side">
                    <img src="../assets/images/Camera and film roll cartoon.png">
                </div>
            </div>
        </div>
    </div>
    <!-- блок з картками покупок підписки -->
    <div class="subscription">
        <h1>оформлення підписки онлайн</h1>
        <p>
            Придбавши будь-який тариф підписки Ви отримаєте можливість дивитися будь-які фільми на нашому ресурсі зі всіма зручностями протягом часу, зазначеного у вибраному Вами тарифі.
        </p>
        <!-- контейнер-сітка -->
        <div class="grid-container">
            <!-- картка 1 -->
            <div class="block">
                <img src="../assets/images/movies_grey.png" alt="silver sub">
                <p><span class="price">400₴</span><span class="separator"> / </span><span class="duration">1 місяць</span></p>
                <a href="<?php if ($_SESSION['user']['login'] == null) {
                                echo 'auth.php?action=register';
                            } else echo 'profile.php'; ?>"><button class="purchase" id="silver">придбати</button></a>
            </div>
            <!-- картка 2 -->
            <div class="block">
                <img src="../assets/images/movies_orange.png" alt="gold sub">
                <p><span class="price">1920₴</span><span class="separator"> / </span><span class="duration">6 місяців</span></p>
                <a href="<?php if ($_SESSION['user']['login'] == null) {
                                echo 'auth.php?action=register';
                            } else echo 'profile.php'; ?>"><button class="purchase" id="gold">придбати</button></a>
                <label for="gold">
                    <div class="discount">-10%</div>
                </label>
            </div>
            <!-- картка 3 -->
            <div class="block">
                <img src="../assets/images/movies_purple.png" alt="emerald sub">
                <p><span class="price">3840₴</span><span class="separator"> / </span><span class="duration">12 місяців</span></p>
                <a href="<?php if ($_SESSION['user']['login'] == null) {
                                echo 'auth.php?action=register';
                            } else echo 'profile.php'; ?>"><button class="purchase" id="emerald">придбати</button></a>
                <label for="emerald">
                    <div class="discount">-20%</div>
                </label>
            </div>
        </div>
    </div>
</body>

</html>