<?php
include("../model/Model.php");
$dbconnection = new Model();
$memo_code = $_POST['memo_code'];
$task_done_date= $_POST['task_done_date'];
$task_done_by= $_POST['task_done_by'];
$task_done_remarks= $_POST['task_done_remarks'];

$dbconnection->task_done_memo($memo_code,$task_done_date,$task_done_by,$task_done_remarks);

?>