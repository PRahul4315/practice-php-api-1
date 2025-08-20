<?php

include("config.php");

$que = $con->query("select q.id, q.name, q.TotalCount, q.pending from (select t.id, t.name, count(s.todo_id) as TotalCount, sum(case when s.status = 1 then 0 else 1 end) as pending, sum(s.status) as done from todo as t join subtask as s on t.id = s.todo_id group by t.id) q");

$task = $que->fetch_all(MYSQLI_ASSOC);

$arr =[];




// foreach ($task as $value) {
    
//     $myArray = array("Id"=>$value['id'], "Name"=>$value['name']);
//     $id = $value['id'];

//     $que = $con->query("select (select count(status) from subtask where todo_id ='$id' and status=0) as Pending, (select count(status) from subtask where todo_id ='$id' and status=1) as completed, (select count(status) from subtask where todo_id ='$id') as total");
//     $subtask = $que->fetch_all(MYSQLI_ASSOC);

    // print_r($subtask);

    // foreach ($subtask as $sub) {

        // $myArray['Status'] = $sub;

    // }

    // array_push($arr, $myArray);

// }

echo json_encode($task);

?>