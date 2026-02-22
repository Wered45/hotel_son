<?php 
include 'temp/headr.php';

$valid_name = 'is-invalid';
$valid_fio = 'is-invalid';
$valid_phone = 'is-invalid';
$valid_email = 'is-invalid';
$valid_date_start = 'is-invalid';
$valid_date_end = 'is-invalid';
$valid_date_p = 'is-invalid';
$overlap_error = '';
$error = 0;

if (isset($_POST['orders'])) {
    $name = $_POST['name'];
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $date_start = $_POST['date_start'];
    $date_end = $_POST['date_end'];

    if (preg_match('/^[А-Яа-я\s\.\-]+$/u', $name)) {
        $valid_name = 'is-valid';  
    }
    if (preg_match('/^[А-Яа-я\s\.\-]+$/u', $fio)) {
        $valid_fio = 'is-valid';  
    }
    if (preg_match('/^\+7\([0-9]{3}\)[0-9]{3}-[0-9]{2}-[0-9]{2}+$/',$phone)) {
        $valid_phone = 'is-valid';
    }
    if (preg_match('/^[a-zA-Z0-9\.\-]+@[a-z\.]+[a-z]+$/',$email)) {
        $valid_email = 'is-valid';
    }
    if (isset($date_start) && isset($date_end)) {
       
        $time_start = strtotime($date_start);
        $time_end = strtotime($date_end);
        $current_time = time();
        if($time_start >= $current_time){
            $valid_date_start = 'is-valid';
        }else{
            $valid_date_start = 'is-invalid';
        }

        if($time_end > $time_start){
            $valid_date_end = 'is-valid';
        }else{
            $valid_date_end = 'is-invalid';
        }


        $sql_date = 'select * from sapic where id_room = "'.$_GET['id_room'].'"';
        $date = $conect->query($sql_date);
        $date_array = [];
        while($row=$date->fetch_assoc()){
            $date_array[] = [$row['date_satart'],$row['date_end']];
        }
        
        foreach($date_array as $index=>$d){
            $d_start_time = strtotime($d[0]);
            $d_end_time = strtotime($d[1]);
             if (($time_start >= $d_start_time && $time_start < $d_end_time) ||
                ($time_end > $d_start_time && $time_end <= $d_end_time) || 
                ($time_start <= $d_start_time && $time_end >= $d_end_time)) {
                $valid_date_p = 'is-invalid';
                $overlap_error = "Даты с $date_start по $date_end пересекаются с существующей бронью с {$d[0]} по {$d[1]}";
                $error = 1;
                break;
            }
        }
    }



    if($valid_name == 'is-valid' &&
     $valid_fio == 'is-valid' &&
      $valid_phone == 'is-valid' &&
       $valid_email == 'is-valid' &&
        $valid_date_start == 'is-valid' && 
        $valid_date_end == 'is-valid' &&
        $error == 0 && 
         $overlap_error == ''){

        if (isset($_SESSION['id_user'])) {
            $sql_insert = 'insert into sapic (date_satart, date_end, name, fio, phone, email, id_room, status, id_user) values ("'.$date_start.'", "'.$date_end.'", "'.$fio.'", "'.$name.'", "'.$phone.'", "'.$email.'", "'.$_GET['id_room'].'", "Новый", "'.$_SESSION['id_user'].'")';    
        }else{
            $sql_insert = 'insert into sapic (date_satart, date_end, name, fio, phone, email, id_room, status) values ("'.$date_start.'", "'.$date_end.'", "'.$fio.'", "'.$name.'", "'.$phone.'", "'.$email.'", "'.$_GET['id_room'].'", "Новый")';
        }
        $conect->query($sql_insert);
        header('Location: client_sapic.php');
        exit;
    }

}
?>
<!--Форма бронирования-->
<main>
    <?php if($valid_date_p == 'is-invalid' && $overlap_error != ''){
        echo '<div class="alert alert-danger">'.$overlap_error.'</div>';
    }
    ?>
    <div class="d-flex justify-content-between flex-wrap align-items-center">
        <h1>Бронирование номера</h1>
    </div>

    <form class="row g-3 needs-validation my-2" novalidate method="post">
        <div class="col-md-4">
            <label for="validationCustom01" class="form-label">Имя</label>
            <input type="text" name="name" class="form-control <?= $valid_name?>" id="validationCustom01" required>
            <div class="invalid-feedback">
                Пожалуйста, введите имя
            </div>
        </div>
        <div class="col-md-4">
            <label for="validationCustom02" class="form-label">Фамилия</label>
            <input type="text" name="fio" class="form-control <?= $valid_fio?>" id="validationCustom02" required>
            <div class="invalid-feedback">
                Пожалуйста, введите фамилию
            </div>
        </div>
        <div class="col-md-4">
            <label for="validationCustomPhone" class="form-label">Телефон</label>
            <input type="text" name="phone" class="form-control <?= $valid_phone?>" id="validationCustomPhone"
                   aria-describedby="inputGroupPrepend" required>
            <div class="invalid-feedback">
                Пожалуйста, введите номер телефона
            </div>
        </div>
        <div class="col-md-6">
            <label for="validationCustom03" class="form-label">Почта</label>
            <input type="text" name="email" class="form-control <?= $valid_email?>" id="validationCustom03" required>
            <div class="invalid-feedback">
                Пожалуйста, введите email
            </div>
        </div>
        <div class="col-md-3">
            <label for="validationCustom04" class="form-label">Дата заезда</label>
            <input type="date" name="date_start" class="form-control <?= $valid_date_start?>" id="validationCustom04" required>
            <div class="invalid-feedback">
                Пожалуйста, введите дату заезда
            </div>
        </div>
        <div class="col-md-3">
            <label for="validationCustom05" class="form-label">Дата выезда</label>
            <input type="date" name="date_end" class="form-control <?= $valid_date_end?>" id="validationCustom05" required>
            <div class="invalid-feedback">
                Пожалуйста, введите дату выезда
            </div>
        </div>
        <div class="d-grid gap-2">
            <button name="orders" class="btn btn-primary">Отправить заявку</button>
        </div>
    </form>
</main>
<?php 
include 'temp/footer.php';
?>