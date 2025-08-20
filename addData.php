<?php

include("config.php");

$data = json_decode(file_get_contents("php://input"),true);

$id = $data['id'];
$name = $data['name'];

$que = $con->query("insert into subtask(todo_id,name,created_on)values('$id','$name',NOW())");

if ($que) {
    echo "Data Saved successfully";
}else{
    echo "Data saved failed";
}

?>