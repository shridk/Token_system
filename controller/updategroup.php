<?php
include("../model/Model.php");
$dbconnect = new Model();

$group_no = $_POST['group_no'];
$group_name =$_POST['group_name'];
$description =$_POST['description'];

$dbconnect->updategroup($group_no, $group_name,$description);
//echo "Record inserted successfully";
?>