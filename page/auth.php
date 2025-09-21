<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ua">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Авторизація | Онлайн-Кінотеатр</title>
</head>

<body>
    <!-- підключення меню до сайту -->
    <?php include 'menu.php'; ?>
    <div class="title title-auth">
        <div class="auth" id="login">
            <h3>Вхід</h3>
            <form id="loginForm" method="post" action="../assets/cmd/signin.php">
                <?php
                if (!empty($_SESSION['loginError'])) {
                    echo '<div class="error">' . $_SESSION['loginError'] . '</div>';
                    unset($_SESSION['loginError']);
                }
                ?>
                <div class="input-group">
                    <input type="email" name="email" id="email" maxlength="45" class="input" placeholder=" " required>
                    <label class="placeholder">пошта</label>
                    <input type="password" name="password" id="password" class="input" placeholder=" " required>
                    <label class="placeholder">пароль</label>
                </div>
                <br>
                <div>
                    <button type="submit" class="btn btn-primary">Увійти</button>
                </div>
                <br>
                <a href="javascript: toRegister();">Не маєте аккаунту?</a>
            </form>
        </div>
        <div class="auth" id="register">
            <h3>Реєстрація</h3>
            <form id="regForm" method="post" action="../assets/cmd/signup.php">
                <?php
                if (!empty($_SESSION['registerError'])) {
                    echo '<div class="error">' . $_SESSION['registerError'] . '</div>';
                    unset($_SESSION['registerError']);
                }
                ?>
                <div class="input-group">
                    <input type="email" name="newEmail" id="newEmail" maxlength="45" class="input" placeholder=" " <?php if (!empty($_SESSION['reg']['email']))
                                                                                                                        echo 'value=' . $_SESSION['reg']['email']; ?>>
                    <label class="placeholder">пошта</label>
                    <input type="password" name="newPassword" id="newPassword" maxlength="45" class="input" placeholder=" " <?php if (!empty($_SESSION['reg']['psw']))
                                                                                                                                echo 'value=' . $_SESSION['reg']['psw']; ?>>
                    <label class="placeholder">пароль</label>
                    <input type="password" name="newRepPassword" id="newRepPassword" maxlength="45" class="input" placeholder=" " <?php if (!empty($_SESSION['reg']['rpsw']))
                                                                                                                                        echo 'value=' . $_SESSION['reg']['rpsw']; ?>>
                    <label class="placeholder">повтор паролю</label>
                </div>
                <h4>Оберіть тарифний план:</h4>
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
                <div class="regBtn">
                    <button id="regBtn" type="submit">Зареєструватися</button>
                </div>
                <a href="javascript: toLogin();">Вже зареєстровані?</a>
            </form>
        </div>
    </div>
</body>
<script type="text/javascript">
    const action = "<?php echo $_GET['action']; ?>";
    const login = document.getElementById('login');
    const reg = document.getElementById('register');
    if (action == "login") {
        toLogin();
    } else if (action == "register") {
        toRegister();
    }

    function toRegister() {
        reg.style.left = '50%';
        reg.style.transform = 'translate(-50%, 15px)';
        login.style.left = '2000px';
        login.style.transform = 'translate(0, 15px)';
    }

    function toLogin() {
        reg.style.left = '-2000px';
        reg.style.transform = 'translate(0, 15px)';
        login.style.left = '50%';
        login.style.transform = 'translate(-50%, 15px)';
    }
</script>

</html>