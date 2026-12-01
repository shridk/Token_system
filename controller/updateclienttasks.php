<?php
include("../model/Model.php");
$dbconnect = new Model();

$token_no = $_POST['token_no'];
$taskid = $_POST['taskid'];


$dbconnect->updateclienttasks($token_no, $taskid);
?>