<?php
include("../model/Model.php");
$dbconnect = new Model();

$sr_no = $_POST['sr_no'];
$group_no =$_POST['group_no'];
$cust_name =$_POST['cust_name'];

$dbconnect->addcust($sr_no, $group_no,$cust_name);
//echo "Record inserted successfully";
?>