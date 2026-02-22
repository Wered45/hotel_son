<?php 
include 'temp/headr.php';

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page']: 1;
$offset = ($page - 1) * $limit;


if (isset($_GET['category'])) {
    $category = $_GET['category'];
    $count_sql = 'select count(*) as total from rooms where category = "'.$category.'"';
    $sql_room = 'select * from rooms where category = "'.$category.'" limit '.$offset.', '.$limit;    
}else{
    $count_sql = 'select count(*) as total from rooms';
    $sql_room = 'select * from rooms  limit '.$offset.', '.$limit;
}

$count_result = $conect->query($count_sql);
$total_rows = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows/$limit);
$rooms = $conect->query($sql_room);

$category_param = isset($_GET['category']) ? '&category='.$_GET['category'] : '';

?>
<!--описание номеров-->
<main>
    <div class="d-flex justify-content-between flex-wrap">
        <h1>Каталог номеров</h1>
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                Категории
            </button>
            
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="?category=Стандартный">Стандартный</a></li>
                <li><a class="dropdown-item" href="?category=Студия">Студия</a></li>
                <li><a class="dropdown-item" href="?category=Люкс">Люкс</a></li>
            </ul>
            <button class="btn btn-primary my-1 btn-click-filter">Применить</button>
            <button class="btn btn-danger my-1 btn-clear" >Сбросить фильтр</button>
        </div>
    </div>
    <div class="d-flex justify-content-around flex-wrap align-items-center">
        <?php while ($row = $rooms->fetch_assoc()) {?>
        <div class="card">
            <img src="<?=$row['img']?>" class="card-img-top" alt="Стандарт">
            <div class="card-body">
                <h3>Категория: <?=$row['category']?></h3>
                <h5>Цена: <?=$row['price']?> ₽ / чел</h5>
                <h5>Характеристики:</h5>
                <ul class="list-group">
                    <?php 
                        $chars = explode(',', $row['specifications']); 
                        foreach($chars as $char){
                    ?>
                    <li class="list-group-item"><?=$char?></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="d-grid gap-2">
                
                <a href="order.php?id_room=<?=$row['id_room']?>" class="btn btn-success">Забронировать</a>
            </div>
        </div>
        <?php }?>
    </div>
    <?php if($total_pages > 1) { ?>
    <nav aria-label="Page navigation example m-auto">
        <ul class="pagination justify-content-center">
            <li class="page-item <?=($page <= 1) ? 'disabled': '' ?>">
                <a class="page-link" href="?page=<?= ($page-1).$category_param ?>" <?= ($page <= 1) ? 'tabindex="-1" aria-disabled="true"': '' ?>>Предыдущая</a>
            </li>

            <?php for($i=1;$i<=$total_pages;$i++){
                if($i==1 || $i==$total_pages || ($i >= $page-2 && $i <= $page + 2)){
                    ?>
                        <li class="page-item <?= ($i==$page) ? 'active': '' ?>">
                            <a class="page-link" href="?page=<?= $i.$category_param ?>"><?= $i ?></a>
                        </li>
                    <?php 
                }else if($i == $page - 3 || $i == $page + 3){
                    ?>
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                    <?php 
                }
            }
            ?>


            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= ($page+1).$category_param ?>" <?= ($page >= $total_pages) ? 'tabindex="-1" aria-disabled="true"': '' ?>>Следующая</a>
            </li>
        </ul>
        </nav>
        <div class="text-center text-muted">
            Показано <?= min($limit, $rooms->num_rows) ?> из <?= $total_rows ?> номеров
        </div>

        <?php } ?>

</main>
<!--Контактная информация-->

<?php 
include 'temp/footer.php';
?>