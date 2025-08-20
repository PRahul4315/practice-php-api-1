<?php

include("config.php");

$id = isset($_GET['id'])?$_GET['id']:die();

$que = $con->query("select * from subtask where todo_id ='$id'");

$result = $que->fetch_all(MYSQLI_ASSOC);

if($que->num_rows > 0){
    foreach ($result as &$key) {
        unset($key['todo_id']);
        unset($key['created_on']);
    }
    echo json_encode($result);
}

?>