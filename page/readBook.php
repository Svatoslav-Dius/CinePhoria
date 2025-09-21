<?php
session_start();

if (empty($_GET['book']) || empty($_SESSION['user'])) {
    header("Location: /page/main.php");
}
$bookId = $_GET['book'];

require_once('../assets/config/connector.php');
$query = mysqli_query($connect, 'SELECT `book`.`name`, `book`.`author`, `book`.`photo`, `book`.`year`, 
        `book`.`description`, `book`.`link`, `ganre`.`name` AS "ganre" FROM `book` INNER JOIN `ganre` ON `book`.`ganre_id` = `ganre`.`id` AND `book`.`id` = "' . $bookId . '"');
$query = mysqli_fetch_all($query, 1);
?>
<!DOCTYPE html>
<html lang="ua">

<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title><?php echo $query[0]['name']; ?></title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .menu {
            background-color: #131313;
            color: #f0f0f0;
        }

        .elements p,
        .bottom span,
        .bottom p {
            color: #6e6e6e !important;
            transition: .3s;
        }

        .elements p:hover,
        .bottom span:hover,
        .bottom p:hover {
            color: #9c9c9c !important;
        }
    </style>
</head>

<body>
    <!-- підключення меню до сайту -->
    <?php include 'menu.php'; ?>
    <div class="bg-gray">
        <button id="hideMenu" onclick="hideMenu();" title="Приховати меню">приховати меню</button>
        <?php
        /*echo '<img src="../assets/image/' . $query[0]['photo'] . '" alt="' . $query[0]['name'] . '"> ';
        echo '<h3>' . $query[0]['name'] . '</h3>';
        echo '<h5>' . $query[0]['ganre'] . '</h5>';
        echo '<h5>' . $query[0]['author'] . '</h5>';
        echo '<h5>Рік: ' . $query[0]['year'] . '</h5>';*/
        echo '<iframe class="bookframe" src="' . $query[0]['link'] . '" allow="autoplay"></iframe>';
        ?>
    </div>
</body>
<script type="text/javascript">
    const menuElem = document.getElementById("menu");

    function hideMenu() {
        if (menuElem.hidden === true) {
            menuElem.hidden = false;
        } else {
            menuElem.hidden = true;
        }
    }
</script>

</html>