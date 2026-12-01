<?php
include("../model/Model.php");
$dbconnect = new Model();

$dept_no = $_POST['dept_no'];
$taskname = $_POST['task_name'];
$taskdesc =$_POST['task_desc'];
$scheduler =$_POST['scheduler'];

$dbconnect->addtasks($dept_no, $taskname, $taskdesc,$scheduler);


?>