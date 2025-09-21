<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ua">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Каталог | Онлайн-Кінотеатр</title>
</head>

<body>
    <!-- підключення меню до сайту -->
    <?php include 'menu.php'; ?>
    <nav class="line-menu black-line-menu">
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
    <div class="allbooks">
        <h2>Каталог фільмів</h2>
        <div class="catalog">
            <?php
            require_once('../assets/config/connector.php');
            $query = mysqli_query($connect, 'SELECT * FROM `film`');
            $query = mysqli_fetch_all($query, 1);
            foreach ($query as $film) {
                echo '<a href="pagefilm.php?film=' . $film['id'] . '">
	            <div class="book" title="' . $film['name'] . '">
	                <img src="../assets/films/previews/' . $film['cover'] . '" alt="' . $film['name'] . '">
	            </div></a>';
            }
            if ($_SESSION['user']['role'] == 'admin') {
                echo '<a href="addFilm.php">
	            <div class="book new-film" title="Додати новий фільм">
	            +
	            </div></a>';
            }
            ?>
        </div>
    </div>
</body>

</html>