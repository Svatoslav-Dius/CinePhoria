<?php
session_start();
if ($_SESSION['user']['role'] != 'admin') {
	header('Location: main.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="../assets/css/style.css">
	<title>Додавання книги | Онлайн-бібліотека</title>
</head>

<body>
	<?php include "menu.php"; ?>
	<div class="title">
		<div class="auth">
			<form id="addBookForm" method="post" action="../assets/cmd/newBook.php" enctype="multipart/form-data">
				<div>
					<h3>Додати електронну книгу</h3>
				</div>
				<?php
				if (!empty($_SESSION['addBookError'])) {
					echo '<div class="error">' . $_SESSION['addBookError'] . '</div>';
					unset($_SESSION['addBookError']);
				}
				?>
				<div class="input-group">
					<input type="text" class="input" name="name" maxlength="150" placeholder=" " required <?php if (!empty($_SESSION['addBook']['name']))
																												echo 'value=' . $_SESSION['addBook']['name']; ?>>
					<label class="placeholder">Назва</label>
					<input type="text" class="input" name="author" maxlength="45" placeholder=" " required <?php if (!empty($_SESSION['addBook']['author']))
																												echo 'value=' . $_SESSION['addBook']['author']; ?>>
					<label class="placeholder">Автор</label>
					<input type="number" class="input" name="year" placeholder=" " required <?php if (!empty($_SESSION['addBook']['year']))
																								echo 'value=' . $_SESSION['addBook']['year']; ?>>
					<label class="placeholder">Рік</label>
					<input type="text" class="input" name="ganre" maxlength="45" placeholder=" " required <?php if (!empty($_SESSION['addBook']['ganre']))
																												echo 'value=' . $_SESSION['addBook']['ganre']; ?>>
					<label class="placeholder">Жанр</label>
					<textarea class="input" name="description" placeholder=" " required><?php if (!empty($_SESSION['addBook']['description'])) echo $_SESSION['addBook']['description']; ?></textarea>
					<label class="placeholder">Опис</label>
					<input type="url" class="input" name="link" placeholder=" " required <?php if (!empty($_SESSION['addBook']['link']))
																								echo 'value=' . $_SESSION['addBook']['link']; ?>>
					<label class="placeholder">Посилання на Google Disk</label>
					<input type="file" class="input" name="photo" required>
					<label class="placeholder">Фото книги</label>
				</div>
				<br>
				<button type="submit">Додати</button>
			</form>
		</div>
	</div>
</body>

</html>