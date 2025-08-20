<?php

include("config.php");

// $que = $con->query("select todo.name, count(subtask.todo_id) as Count from todo left join subtask on todo.id = subtask.todo_id group by subtask.todo_id having Count >0 ");

// $que = $con->query("select todo.name, ifnull(group_concat(subtask.name), 'not available') as subject from todo left join subtask on todo.id = subtask.todo_id group by subtask.todo_id ");

$que = $con->query("select group_concat(todo_id) as todo_id from subtask where name ='chapter2'");
$result = $que->fetch_assoc();
$id = $result['todo_id'];

// $que= $con->query("select todo.name, ifnull(group_concat(subtask.name), 'not available') as subject from todo left join subtask on todo.id = subtask.todo_id where find_in_set(todo.id, '$id') group by subtask.todo_id");


$que= $con->query("select todo.name, ifnull(group_concat(subtask.name), 'not available') as subject from todo left join subtask on todo.id = subtask.todo_id where todo.id in ($id) group by subtask.todo_id");

$data = $que->fetch_all(MYSQLI_ASSOC);
 
// print_r($data);

echo json_encode($data);

?>