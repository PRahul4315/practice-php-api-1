<?php

include("config.php");

$data = json_decode(file_get_contents("php://input"),true);

$name = $data['name'];

$subTask = $con->query("select name, 'subtask' as type from subtask where name='$name' union all select name, 'task' as type from todo where name='$name'");
$Task = $subTask->fetch_all(MYSQLI_ASSOC);
echo json_encode($Task);

// echo($subTask->num_rows);
// echo($task->num_rows);

// if( $task->num_rows>0 && $subTask->num_rows>0){

//     // echo("hello");

//     echo json_encode (array("Name"=>$name, "Task"=>"todo", "SubTask"=>"Subtask"));
// }
// elseif ($subTask->num_rows>0) {
//      echo json_encode(array("Name"=>$name, "Task"=>"Subtask"));
// }elseif ($task->num_rows>0) {
//      echo json_encode(array("Name"=>$name, "Task"=>"todo"));
// }

// print_r($count);

?>