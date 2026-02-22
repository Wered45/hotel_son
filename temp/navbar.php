<nav class="navbar navbar-expand-lg d-flex flex-wrap justify-content-center py-3 header-main mt-3">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none" href="#">Светлые Сны</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      <?php if (!isset($_SESSION['id_user'])) {?>  
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Главная</a>
        </li>
        <?php }?>
        <?php
        if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 1) {
          echo '<li class="nav-item">
          <a class="nav-link active" aria-current="page" href="admin.php">Заявки клиентов</a>
        </li>';
        }
        if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 2) {
          echo '<li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Главная</a>
        </li>';
          echo '<li class="nav-item">
          <a class="nav-link active" aria-current="page" href="client_sapic.php">Мои заказы</a>
        </li>';
        }
        ?>
      </ul>
        <ul class="nav">
          <li class="nav-item"><a href="#" class="nav-link">Приезжайте как гости, уезжайте как друзья!</a></li>
        </ul>
        <?php
        if (isset($_SESSION['id_user'])) {
          echo '<div>
        <a class="btn btn-outline-success" href="logout.php" type="submit">Выйти</a>
</div>';
        }else{
          echo '<div>
        <a class="btn btn-outline-success" href="login.php" type="submit">Войти</a>
</div>';
        }
        ?>
    </div>
  </div>
</nav>