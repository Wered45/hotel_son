<?php 
include 'temp/headr.php';
if(!isset($_SESSION['id_user'])){

    if($_SESSION['id_role'] != 1){
        header('Location: index.php');
        exit;
    }
}

if (isset($_POST['update'])) {
    $id_sapic = $_POST['id_sapic'];

    $sql_update = 'update sapic set status = "Одобреный" where id_sapic = "'.$id_sapic.'"';
    $conect->query($sql_update);
    header('Location: admin.php');
    exit;
}

if (isset($_POST['delete'])) {
    $id_sapic = $_POST['id_sapic'];

    $sql_delet = 'delete from sapic where id_sapic = "'.$id_sapic.'"';
    $conect->query($sql_delet);
    header('Location: admin.php');
    exit;
}

$sql_sapic = 'select * from sapic
join users on sapic.id_user = users.id_user';
$sapic = $conect->query($sql_sapic);


?>
<main>
    <div class="d-flex justify-content-between flex-wrap align-items-center">
        <h1>Панель администратора</h1>
    </div>
    <div class="d-flex justify-content-around flex-wrap align-items-center">
    <?php while($row = $sapic->fetch_assoc()){?>    
    <div class="card">
            <div class="card-body">
                <h5>Фамилия: <?=$row['name']?></h5>
                <h5>Имя: <?=$row['fio']?></h5>
                <h5>Телефон: <?=$row['phone']?></h5>
                <ul class="list-group">
                    <li class="list-group-item">Дата заезда: <?=$row['date_satart']?></li>
                    <li class="list-group-item">Дата выезда: <?=$row['date_end']?></li>
                </ul>
            </div>
            <div class="d-grid gap-2">
                <?php if ($row['status'] != "Одобреный") {?>
                <form method="post" class="w-100 m-0 p-0">
                <input type="hidden" name="id_sapic" value="<?=$row['id_sapic']?>">
                <button type="submit" name="update" class="btn btn-success w-100">Одобрить</button>
                </form>
                <?php }?>
                <form method="post" class="w-100 m-0 p-0">
                <input type="hidden" name="id_sapic" value="<?=$row['id_sapic']?>">
                <button type="submit"  name="delete" class="btn btn-danger w-100">Удалить</button>
                </form>
            </div>
        </div>
        <?php }?>
    </div>

</main>
<?php 
include 'temp/footer.php';
?>