<?php 
include 'temp/headr.php';

if(!isset($_SESSION['id_user'])){

    if($_SESSION['id_role'] != 2){
        header('Location: index.php');
        exit;
    }
}

$sql_sapic = 'select * from sapic
join rooms on sapic.id_room = rooms.id_room
where id_user = "'.$_SESSION['id_user'].'"';
$sapic = $conect->query($sql_sapic);
?>
<main>
    <div class="d-flex justify-content-between flex-wrap align-items-center">
        <h1>Мои заказы</h1>
    </div>

    <table class="table">
  <thead>
    <tr>
      <th scope="col">Категория</th>
      <th scope="col">Дата заселения</th>
      <th scope="col">Дата выселения</th>
      <th scope="col">Статус</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $sapic->fetch_assoc()){?>
    <tr>
      <th scope="row"><?=$row['category']?></th>
      <th scope="row"><?=$row['date_satart']?></th>
      <th scope="row"><?=$row['date_end']?></th>
      <th scope="row"><?=$row['status']?></th>
    </tr>
    <?php }?>
  </tbody>
</table>
</main>
<?php 
include 'temp/footer.php';
?>