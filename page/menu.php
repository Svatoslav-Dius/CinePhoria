<!-- бокове меню сайту -->
<nav class="menu" id="menu">
	<img src="../assets/images/menu.png" alt="menubtn">
	<span class="header">меню</span>
	<!-- елементи, які будуть приховані до відкриття меню -->
	<div class="elements">
		<a href="main.php">
			<p>головна</p>
		</a>
		<a href="catalogFilms.php">
			<p>каталог</p>
		</a>
		<a href="main.php#silver">
			<p>оформити підписку</p>
		</a>
		<div class="bottom">
			<?php
			if ($_SESSION['user']['login'] != null) {
				if ($_SESSION['user']['role'] == 'admin') {
					echo '<h3>ADM: <span style="color: coral">' . $_SESSION['user']['login'] . '</span></h3>
							<p>підписка: <span>активна до ' . $_SESSION['user']['endTariff'] . '</span></p>
							<button onclick="location.href = `../assets/cmd/logOut.php`;">вийти</button>
							<button onclick="location.href = `profile.php`;">змінити пароль/тариф</button>';
				} else {
					echo '<h3>' . $_SESSION['user']['login'] . '</h3>
							<p>підписка: <span>активна до ' . $_SESSION['user']['endTariff'] . '</span></p>
							<button onclick="location.href = `../assets/cmd/logOut.php`;">вийти</button>
							<button onclick="location.href = `profile.php`;">змінити пароль/тариф</button>';
				}
			}
			?>
		</div>
	</div>
</nav>