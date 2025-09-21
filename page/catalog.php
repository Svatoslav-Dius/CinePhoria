<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ua">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../assets/css/style.css">
	<title>Каталог | Онлайн-бібліотека</title>
</head>

<body>
	<!-- підключення меню до сайту -->
	<?php include 'menu.php'; ?>
	<div class="allbooks">
		<h2>Каталог книг</h2>
		<div class="catalog">
			<?php
			require_once('../assets/config/connector.php');
			$query = mysqli_query($connect, 'SELECT * FROM `book`');
			$query = mysqli_fetch_all($query, 1);
			foreach ($query as $book) {
				echo '<a href="readBook.php?book=' . $book['id'] . '">
	            <div class="book" title="' . $book['name'] . '">
	                <img src="../assets/images/' . $book['photo'] . '" alt="' . $book['name'] . '">
	            </div></a>';
			}
			if ($_SESSION['user']['role'] == 'admin') {
				echo '<a href="addBook.php">
	            <div class="book" title="Додати нову книгу">
	            +
	            </div></a>';
			}
			?>
		</div>
	</div>
</body>

</html>