<?php

include("config.php");

$id = isset($_GET['id'])?$_GET['id']:die();

$data = json_decode(file_get_contents("php://input"),true);

$name = $data['name'];

// print_r($data);

$que = $con->query("select count(todo_id) as counting_Data from subtask where todo_id ='$id'");

$result = $que->fetch_assoc();

// $count = $result['counting_Data'];

if($result['counting_Data'] < 5 ){
    $que = $con->query("insert into subtask(todo_id,name)values('$id','$name')");

    if ($que) {
        echo("Data added successfully");
    }

}else {
    echo("Task with same id cant be inserted more than 5 ");
}

?>