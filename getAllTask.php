<?php

include("config.php");
$arr =[];

$que = $con->query("SELECT id, name FROM todo");
$tasks = $que->fetch_all(MYSQLI_ASSOC);

$que = $con->query("select todo_id, name from subtask");
$subtasks = $que->fetch_all(MYSQLI_ASSOC);

// echo json_encode($tasks);

// echo("main Task");
// print_r($tasks);
// echo("subTask");
// print_r($subtasks);


foreach ($tasks as $task) {
    
    $MainTask = array("Id"=>$task['id'],"Name"=>$task['name'],"SubTask"=>array()); 
    foreach ($subtasks as $subtask) {
        if ($task['id'] == $subtask['todo_id']) {
            
            array_push($MainTask['SubTask'], $subtask );
        }
    }
    array_push($arr, $MainTask);
}


echo json_encode($arr);
// print_r($MainTask);
// print_r($arr);

?>