<?php 
include 'temp/headr.php';

if (isset($_POST['reg'])) {
    $fio = $_POST['fio'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $login = $_POST['login'];
    $password = $_POST['password'];

    $sql = 'insert into users (fio, name, phone, email, login, password, id_role) values ("'.$fio.'", "'.$name.'", "'.$phone.'", "'.$email.'", "'.$login.'", "'.$password.'", 2)';
    $conect->query($sql);
    header('Location: login.php');
    exit;
}
?>
<main>
    <div class="d-flex justify-content-between flex-wrap align-items-center">
        <h1>Зарегистрироваться</h1>
    </div>

    <form class="my-2" method="post">
        <div class="my-2">
            <label for="username" class="form-label">Фамилия</label>
            <input type="text" name="fio" class="form-control" id="username" required>
        </div>
        <div class="my-2">
            <label for="username" class="form-label">Имя</label>
            <input type="text" name="name" class="form-control" id="username" required>
        </div>
        <div class="my-2">
            <label for="username" class="form-label">Телефон</label>
            <input type="text" name="phone" class="form-control" id="username" required>
        </div>
        <div class="my-2">
            <label for="username" class="form-label">Email</label>
            <input type="text" name="email" class="form-control" id="username" required>
        </div>
        <div class="my-2">
            <label for="username" class="form-label">Логин</label>
            <input type="text" name="login" class="form-control" id="username" required>
        </div>
        <div class="my-2">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>
        <div class="d-grid gap-2">
            <button name="reg" class="btn btn-primary">Зарегистрироваться</button>
        </div>
    </form>
</main>
<!--Контактная информация-->
<?php 
include 'temp/footer.php';
?>