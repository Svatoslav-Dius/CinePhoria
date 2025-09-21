<?php
session_start();
if ($_SESSION['user']['role'] != 'admin') {
    header('Location: main.php');
}
?>
<!DOCTYPE html>
<html lang="ua">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <title>Додавання фільму | Онлайн-кінотеатр</title>
</head>

<body>
    <?php include "menu.php"; ?>
    <div class="title title-addFilm">
        <div class="auth addFilm">
            <form id="addFilmForm" method="post" action="../assets/cmd/newFilm.php" enctype="multipart/form-data">
                <div>
                    <h3>Додати новий фільм</h3>
                </div>
                <?php
                if (!empty($_SESSION['addFilmError'])) {
                    echo '<div class="error">' . $_SESSION['addFilmError'] . '</div>';
                    unset($_SESSION['addFilmError']);
                }
                ?>
                <div class="input-group">
                    <input type="text" class="input" name="name" maxlength="45" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['name']))
                                                                                                                echo 'value=' . $_SESSION['addFilm']['name']; ?>>
                    <label class="placeholder">Назва</label>

                    <input type="number" class="input" name="year" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['year']))
                                                                                                echo 'value=' . $_SESSION['addFilm']['year']; ?>>
                    <label class="placeholder">Рік</label>

                    <input type="text" class="input" name="country" maxlength="100" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['country']))
                                                                                                                    echo 'value=' . $_SESSION['addFilm']['country']; ?>>
                    <label class="placeholder">Країна</label>

                    <input type="text" class="input" name="language" maxlength="50" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['language']))
                                                                                                                    echo 'value=' . $_SESSION['addFilm']['language']; ?>>
                    <label class="placeholder">Мова</label>

                    <input type="text" class="input" name="ganre" maxlength="100" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['ganre']))
                                                                                                                echo 'value=' . $_SESSION['addFilm']['ganre']; ?>>
                    <label class="placeholder">Жанр</label>

                    <input type="text" class="input" name="starring" maxlength="500" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['starring']))
                                                                                                                    echo 'value=' . $_SESSION['addFilm']['starring']; ?>>
                    <label class="placeholder">У головних ролях</label>

                    <input type="text" class="input" name="director" maxlength="45" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['director']))
                                                                                                                    echo 'value=' . $_SESSION['addFilm']['director']; ?>>
                    <label class="placeholder">Режисер</label>

                    <input type="text" class="input" name="scenario" maxlength="250" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['scenario']))
                                                                                                                    echo 'value=' . $_SESSION['addFilm']['scenario']; ?>>
                    <label class="placeholder">Сценарій</label>

                    <input type="text" class="input" name="rolling" maxlength="250" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['rolling']))
                                                                                                                    echo 'value=' . $_SESSION['addFilm']['rolling']; ?>>
                    <label class="placeholder">Прокат</label>

                    <input type="text" class="input" name="duration" maxlength="20" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['duration']))
                                                                                                                    echo 'value=' . $_SESSION['addFilm']['duration']; ?>>
                    <label class="placeholder">Тривалість</label>

                    <input type="text" class="input" name="age_restrictions" maxlength="25" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['age_restrictions']))
                                                                                                                            echo 'value=' . $_SESSION['addFilm']['age_restrictions']; ?>>
                    <label class="placeholder">Вікові обмеження</label>

                    <textarea class="input" name="description" placeholder=" " required><?php if (!empty($_SESSION['addFilm']['description'])) echo $_SESSION['addFilm']['description']; ?></textarea>
                    <label class="placeholder">Опис</label>

                    <input type="file" class="input" name="cover" required>
                    <label class="placeholder">Заставка фільму</label>

                    <input type="file" class="input" name="trailer" required>
                    <label class="placeholder">Трейлер фільму</label>

                    <input type="file" class="input" name="photo1" required>
                    <label class="placeholder">1 фото фільму</label>
                    <input type="file" class="input" name="photo2" required>
                    <label class="placeholder">2 фото фільму</label>
                    <input type="file" class="input" name="photo3" required>
                    <label class="placeholder">3 фото фільму</label>
                    <input type="file" class="input" name="photo4" required>
                    <label class="placeholder">4 фото фільму</label>

                    <!-- <input type="url" class="input" name="link" placeholder=" " required <?php if (!empty($_SESSION['addFilm']['link']))
                                                                                                    echo 'value=' . $_SESSION['addFilm']['link']; ?>>
                    <label class="placeholder">Посилання на Google Disk</label> -->
                </div>
                <br>
                <button type="submit">Додати</button>
            </form>
        </div>
    </div>
</body>

</html>