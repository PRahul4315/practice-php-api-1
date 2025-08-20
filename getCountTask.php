<?php

include("config.php");

$que = $con->query("select id, name from todo");

$count =0;
$arr=[];

$mainTask = $que->fetch_all(MYSQLI_ASSOC);
// echo("Main Task");
// print_r($mainTask);

$que = $con->query("select todo_id, name from subtask");

$subtask = $que->fetch_all(MYSQLI_ASSOC);
// echo("Sub Task");
// print_r($subtask);


foreach ($mainTask as $task) {
    $NewTask = array("TaskId"=>$task['id'], "TaskName" =>$task['name'], "TotalSubTask"=>$count );
    foreach ($subtask as $sub) {
        if ($sub['todo_id'] == $task['id']) {
            $count++;
        }
    }
    $NewTask['TotalSubTask'] = $count++;
    array_push($arr, $NewTask);
    $count=0;
}

echo json_encode($arr);

?>