<?php
session_start();
$_SESSION['addFilm'] = [
    'name' => $_POST['name'],
    'year' => $_POST['year'],
    'country' => $_POST['country'],
    'language' => $_POST['language'],
    'ganre' => $_POST['ganre'],
    'starring' => $_POST['starring'],
    'director' => $_POST['director'],
    'scenario' => $_POST['scenario'],
    'rolling' => $_POST['rolling'],
    'duration' => $_POST['duration'],
    'age_restrictions' => $_POST['age_restrictions'],
    'description' => $_POST['description']
];
if (
    empty($_POST['name']) ||
    empty($_POST['year']) || empty($_POST['ganre']) ||
    empty($_POST['description']) ||
    $_POST['name'] == ' ' ||
    $_POST['year'] == ' ' || $_POST['ganre'] == ' ' ||
    $_POST['description'] == ' '
) {
    $_SESSION['addFilmError'] = 'Заповніть поля.';
    header("Location: /page/addFilm.php");
} else {
    $cover = $_FILES['cover']['name'];
    $dir = '../films/previews/' . $_FILES['cover']['name'];

    $trailer = $_FILES['trailer']['name'];
    $dirtrailer = '../films/video/' . $_FILES['trailer']['name'];

    $photo1 = $_FILES['photo1']['name'];
    $dir1 = '../films/photos/' . $_FILES['photo1']['name'];
    $photo2 = $_FILES['photo2']['name'];
    $dir2 = '../films/photos/' . $_FILES['photo2']['name'];
    $photo3 = $_FILES['photo3']['name'];
    $dir3 = '../films/photos/' . $_FILES['photo3']['name'];
    $photo4 = $_FILES['photo4']['name'];
    $dir4 = '../films/photos/' . $_FILES['photo4']['name'];

    if (!move_uploaded_file($_FILES['cover']['tmp_name'], $dir)) {
        $_SESSION['addFilmError'] = 'Помилка під час зберіганя заставки.';
        header("Location: /page/addFilm.php");
    } else if (!move_uploaded_file($_FILES['trailer']['tmp_name'], $dirtrailer)) {
        $_SESSION['addFilmError'] = 'Помилка під час зберіганя трейлера.';
        header("Location: /page/addFilm.php");
    } else if (!move_uploaded_file($_FILES['photo1']['tmp_name'], $dir1)) {
        $_SESSION['addFilmError'] = 'Помилка під час зберіганя 1 фото.';
        header("Location: /page/addFilm.php");
    } else if (!move_uploaded_file($_FILES['photo2']['tmp_name'], $dir2)) {
        $_SESSION['addFilmError'] = 'Помилка під час зберіганя 2 фото.';
        header("Location: /page/addFilm.php");
    } else if (!move_uploaded_file($_FILES['photo3']['tmp_name'], $dir3)) {
        $_SESSION['addFilmError'] = 'Помилка під час зберіганя 3 фото.';
        header("Location: /page/addFilm.php");
    } else if (!move_uploaded_file($_FILES['photo4']['tmp_name'], $dir4)) {
        $_SESSION['addFilmError'] = 'Помилка під час зберіганя 4 фото.';
        header("Location: /page/addFilm.php");
    } else {
        require_once('../config/connector.php');
        $query = mysqli_query($connect, 'SELECT * FROM `ganre` WHERE `name` = "' . $_POST['ganre'] . '"');
        $ganreId = 0;
        if (mysqli_num_rows($query) > 0) {
            $query = mysqli_fetch_all($query, 1);
            $ganreId = $query[0]['id'];
        } else {
            $query = mysqli_query($connect, 'INSERT INTO `ganre` (`name`) VALUES ("' . $_POST['ganre'] . '")');
            $ganreId = mysqli_insert_id($connect);
        }
        $query = mysqli_query($connect, 'INSERT INTO `CinePhoria`.`film` (`name`, `year`, `country`, `language`, `ganre_id`, `starring`, `director`, `scenario`, `rolling`, `duration`, `cover`, `trailer`, `age_restrictions`, `description`, `photo1`, `photo2`, `photo3`, `photo4`) VALUES ("' . $_POST['name'] . '", "' . $_POST['year'] . '", "' . $_POST['country'] . '", "' . $_POST['language'] . '", "' . $ganreId . '", "' . $_POST['starring'] . '", "' . $_POST['director'] . '", "' . $_POST['scenario'] . '", "' . $_POST['rolling'] . '", "' . $_POST['duration'] . '", "' . $_FILES['cover']['name'] . '", "' . $_FILES['trailer']['name'] . '", "' . $_POST['age_restrictions'] . '", "' . $_POST['description'] . '", "' . $_FILES['photo1']['name'] . '", "' . $_FILES['photo2']['name'] . '", "' . $_FILES['photo3']['name'] . '", "' . $_FILES['photo4']['name'] . '")');
        if ($query) {
            $_SESSION['addFilmError'] = 'Успішно збережено.';
            header("Location: /page/addFilm.php");
            unset($_SESSION['addFilm']);
            // exit;
        } else {
            $_SESSION['addFilmError'] = 'Помилка під час збереження.';
        }
    }
}
// print_r($_SESSION);
// print_r($_POST);
// $_SESSION['addBookError'] = 'error'
