<?php
session_start();
$_SESSION['addBook'] = [
    'name' => $_POST['name'],
    'author' => $_POST['author'],
    'year' => $_POST['year'],
    'ganre' => $_POST['ganre'],
    'description' => $_POST['description'],
    'link' => $_POST['link']
];
if (
    empty($_POST['name']) || empty($_POST['author']) ||
    empty($_POST['year']) || empty($_POST['ganre']) ||
    empty($_POST['description']) || empty($_POST['link']) ||
    $_POST['name'] == ' ' || $_POST['author'] == ' ' ||
    $_POST['year'] == ' ' || $_POST['ganre'] == ' ' ||
    $_POST['description'] == ' ' || $_POST['link'] == ' '
) {
    $_SESSION['addBookError'] = 'Заповніть поля.';
    header("Location: /page/addBook.php");
} else {
    $photo = $_FILES['photo']['name'];
    $dir = '../images/'.$_FILES['photo']['name'];
    if(!move_uploaded_file($_FILES['photo']['tmp_name'], $dir)) {
        $_SESSION['addBookError'] = 'Помилка під час зберіганя фото.';
        header("Location: /page/addBook.php");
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
        $query = mysqli_query($connect, 'INSERT INTO `library`.`book` (`name`, `year`, `link`, `description`, `ganre_id`, `author`, `photo`) VALUES ("' . $_POST['name'] . '",
     "' . $_POST['year'] . '", "' . $_POST['link'] . '", "' . $_POST['description'] . '", "' . $ganreId . '", "' . $_POST['author'] . '", "' . $_FILES['photo']['name'] . '")');
        if ($query) {
            $_SESSION['addBookError'] = 'Успішно збережено.';
            header("Location: /page/addBook.php");
            unset($_SESSION['addBook']);
        } else {
            $_SESSION['addBookError'] = 'Помилка під час збереження.';
        }
    }
}
print_r($_SESSION);
// print_r($_POST);
// $_SESSION['addBookError'] = 'error'
