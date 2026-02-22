<?php 
include 'temp/headr.php';

if (isset($_POST['auto'])) {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $sql = 'select * from users where login = "'.$login.'" and password = "'.$password.'"';
    $user = $conect->query($sql)->fetch_assoc();
    

    if ($user) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['id_role'] = $user['id_role'];

        if ($user['id_role'] == 1) {
            header('Location: admin.php');
            exit;
        }else{
            echo 'Роль ваша не админ!';
        }

        if ($user['id_role'] == 2) {
            header('Location: index.php');
            exit;
        }else{
            echo 'Роль ваша не клиент!';
        }
    }else{
        echo 'Не правильный логин или пароль!';
    }
}
?>
<!--Форма авторизации-->
<main>
    <div class="d-flex justify-content-between flex-wrap align-items-center">
        <h1>Вход</h1>
    </div>
    <p class="text-center">Если вы не рарегистрированы то <a href="reg.php">нажмите сюда!</a></p>
    <form class="my-2" method="post">
        <div class="my-2">
            <label for="username" class="form-label">Логин</label>
            <input type="text" name="login" class="form-control" id="username" required>
        </div>
        <div class="my-2">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>
        <div class="d-grid gap-2">
            <button name="auto" class="btn btn-primary">Войти</button>
        </div>
    </form>
</main>
<!--Контактная информация-->
<?php 
include 'temp/footer.php';
?>