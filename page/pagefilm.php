<?php
session_start();

if (empty($_GET['film']) || empty($_SESSION['user'])) {
    header("Location: /page/main.php");
}
$filmId = $_GET['film'];

require_once('../assets/config/connector.php');
$query = mysqli_query($connect, 'SELECT `film`.`name`, `film`.`year`, `film`.`country`, `film`.`language`, `film`.`starring`, 
        `film`.`director`, `film`.`scenario`, `film`.`rolling`, `film`.`duration`, `film`.`cover`, `film`.`trailer`, `film`.`age_restrictions`, `film`.`description`, `film`.`photo1`, `film`.`photo2`, `film`.`photo3`, `film`.`photo4`, `ganre`.`name` AS "ganre" FROM `film` INNER JOIN `ganre` ON `film`.`ganre_id` = `ganre`.`id` AND `film`.`id` = "' . $filmId . '"');
$query = mysqli_fetch_all($query, 1);
?>
<!DOCTYPE html>
<html lang="ua">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title><?php echo $query[0]['name']; ?> | CinePhoria</title>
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
    <div class="page-film">
        <div class="preview-description">
            <div class="preview">
                <?php echo '<img src="../assets/films/previews/' . $query[0]['cover'] . '" alt="Preview">';
                ?>
            </div>
            <div class="description">
                <?php echo $query[0]['description']; ?>
            </div>
        </div>
        <div class="info-film-trailer">
            <div class="info-film">
                <?php echo '
                <span>Рік<br></span>' .
                    $query[0]['year'] . '<br>
                <span>Країна<br></span>' .
                    $query[0]['country'] . '<br>
                <span>Мова<br></span>' .
                    $query[0]['language'] . '<br>
                <span>Жанр<br></span>' .
                    $query[0]['ganre'] . '<br>
                <span>У головних ролях<br></span>' .
                    $query[0]['starring'] . '<br>
                <span>Режисер<br></span>' .
                    $query[0]['director'] . '<br>
                <span>Сценарій<br></span>' .
                    $query[0]['scenario'] . '<br>
                <span>Прокат<br></span>' .
                    $query[0]['rolling'] . '<br>
                <span>Тривалість<br></span>' .
                    $query[0]['duration'] . '<br>
                <span>Вікові обмеження<br></span>' .
                    $query[0]['age_restrictions'] . '<br>' ?>
            </div>
            <div class="trailer">
                <video controls width="885"> <!-- height="500" -->
                    <?php
                    echo '<source src="../assets/films/video/' . $query[0]['trailer'] . '" type="video/mp4">Ваш браузер не підтримує відео'
                    ?>
                </video>
            </div>
        </div>

        <?php if ($query[0]['photo4']) {
            echo '<div class="film-images-4"><img src="../assets/films/photos/' . $query[0]['photo1'] . '" width="20%" class="film-image">
            <img src="../assets/films/photos/' . $query[0]['photo2'] . '" width="20%" class="film-image">
            <img src="../assets/films/photos/' . $query[0]['photo3'] . '" width="20%" class="film-image">
            <img src="../assets/films/photos/' . $query[0]['photo4'] . '" width="20%" class="film-image"></div>';
        } else {
            echo '<div class="film-images-3"><img src="../assets/films/photos/' . $query[0]['photo1'] . '" width="20%" class="film-image">
            <img src="../assets/films/photos/' . $query[0]['photo2'] . '" width="20%" class="film-image">
            <img src="../assets/films/photos/' . $query[0]['photo3'] . '" width="20%" class="film-image"></div>';
        }
        ?>




        <!-- <div class="preview-description">
            <div class="preview">
                <img src="../assets/previews/Asteroid-city_vend3.jpg">
            </div>
            <div class="description">
                Події розгортаються у 1955 році у вигаданому американському містечку. Колись давно неподалік впав астороїд. Ця подія неабияк надихає місцевих жителів уважно вдивлятися у зоряне небо. Щороку у містечку збираються любителі астрономії та майбутні дослідники космосу. Під час однієї з таких зустрічей відбулася подія, яка може суттєво змінити плин історії.
                <br>
                Комедія та мелодрама «Астероїд-Сіті» – це нова робота режисера та сценариста Веса Андерсона («Острів собак», «Готель «Гранд Будапешт»»). Андерсон знімає у неповторному та впізнаваному стилі. За свої фільми він був неодноразово номінований на здобуття премій усіх провідних кінофестивалів світу. Свій новий проект Андерсон знімав у Іспанії. Для участі режисер та сценарист запросив багато зірок світового рівня. По завершенні зйомок стало відомо, що Білл Мюррей не зміг долучитися до процесу, оскільки захворів на COVID-19 саме на момент зйомок. Затверджені графіки змінювати через нього не стали. Прем'єра фільму відбулася у травні 2023 року на 76-му Канському кінофестивалі.
            </div>
        </div>
        <div class="info-film-trailer">
            <div class="info-film">
                <span>Рік<br></span>
                2023<br>
                <span>Країна<br></span>
                США<br>
                <span>Мова<br></span>
                українська (дубльований)<br>
                <span>Жанр<br></span>
                комедійно-драматична історія<br>
                <span>У головних ролях<br></span>
                Том Генкс, Скарлетт Йоганссон, Едрієн Броуді, Віллем Дефо, Марґо Роббі, Едвард Нортон<br>
                <span>Режисер<br></span>
                Вес Андерсон<br>
                <span>Сценарій<br></span>
                Вес Андерсон, Роман Коппола<br>
                <span>Прокат<br></span>
                З 22 червня 2023 до 05 липня 2023<br>
                <span>Тривалість<br></span>
                107 хв.<br>
                <span>Вікові обмеження<br></span>
                16+<br>
            </div>
            <div class="trailer">
                <video controls height="500">
                    <source src="../assets/video/Астероїд-Сіті. Офіційний трейлер.mp4" type="video/mp4">Ваш браузер не підтримує відео
                </video>
            </div>
        </div>
        <div class="film-images">
            <img src="../assets/film-images/8a84178b4504223d.jpg" width="20%" class="film-image">
            <img src="../assets/film-images/16fcd4054431d8db.jpg" width="20%" class="film-image">
            <img src="../assets/film-images/b6d7aacf1a05221d.jpg" width="20%" class="film-image">
            <img src="../assets/film-images/ba2047c6aa4e645c.jpg" width="20%" class="film-image">
        </div> -->
    </div>
</body>

</html>