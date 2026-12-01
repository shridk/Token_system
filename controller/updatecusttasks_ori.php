<?php
include("../model/Model.php");
$dbconnect = new Model();

$cust_code = $_POST['cust_code'];
$taskid = $_POST['taskid'];
$tasktype = $_POST['tasktype'];

$dbconnect->updatecusttasks($cust_code, $taskid, $tasktype);


?>