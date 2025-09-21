<?php
session_start();
if (empty($_SESSION['user'])) {
    header("Location: main.php");
}
unset($_SESSION['changePsw'], $_SESSION['addFilm'], $_SESSION['sign'], $_SESSION['reg']);
?>
<!DOCTYPE html>
<html>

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
    <div class="title title-profile">
        <div class="auth profile">
            <form action="../assets/cmd/changePassword.php" method="post">
                <h4>Змінити пароль:</h4>
                <?php
                if (!empty($_SESSION['changePasswordError'])) {
                    echo '<div class="error">' . $_SESSION['changePasswordError'] . '</div>';
                    unset($_SESSION['changePasswordError']);
                }
                ?>
                <div class="input-group">
                    <input type="password" class="input" placeholder=" " name="oldPassword" <?php if (!empty($_SESSION['changePsw']['oldPassword']))
                                                                                                echo 'value=' . $_SESSION['changePsw']['oldPassword']; ?>>
                    <label class="placeholder">Старий пароль</label>
                    <input type="password" class="input" placeholder=" " name="newPassword" <?php if (!empty($_SESSION['changePsw']['newPassword']))
                                                                                                echo 'value=' . $_SESSION['changePsw']['newPassword']; ?>>
                    <label class="placeholder">Новий пароль</label>
                    <input type="password" class="input" placeholder=" " name="newRepPassword" <?php if (!empty($_SESSION['changePsw']['newRepPassword']))
                                                                                                    echo 'value=' . $_SESSION['changePsw']['newRepPassword']; ?>>
                    <label class="placeholder">Повтор паролю</label>
                </div>
                <br>
                <button type="submit" class="btn btn-primary">Змінити пароль</button>
            </form>
            <form action="../assets/cmd/changeTariff.php" method="post">
                <h4>Змінити тарифний план:</h4>
                <?php
                if (!empty($_SESSION['changeTariffError'])) {
                    echo '<div class="error">' . $_SESSION['changeTariffError'] . '</div>';
                    unset($_SESSION['changeTariffError']);
                } else {
                    echo '<div class="error">Зверніть увагу! Щоб оплата за тариф здійснилась повністю, після зміни тарифу він вступає в дію після нажаття кнопки "Змінити тариф".</div>';
                }
                ?>
                <br>
                <div class="tariffs">
                    <input type="radio" class="tariff-check" name="options" id="option1" value="1">
                    <label for="option1">
                        <div class="block">
                            <div>silver</div>
                            <p><span class="price">400₴</span><span class="separator"> / </span><span class="duration">1 місяць</span></p>
                        </div>
                    </label>
                    <input type="radio" class="tariff-check" name="options" id="option2" value="2">
                    <label for="option2">
                        <div class="block">
                            <div>gold</div>
                            <p><span class="price">1920₴</span><span class="separator"> / </span><span class="duration">6 місяців</span></p>
                        </div>
                    </label>
                    <input type="radio" class="tariff-check" name="options" id="option3" value="3">
                    <label for="option3">
                        <div class="block">
                            <div>emerald</div>
                            <p><span class="price">3840₴</span><span class="separator"> / </span><span class="duration">12 місяців</span></p>
                        </div>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary">Змінити тариф</button>
            </form>
        </div>
    </div>
</body>

</html>