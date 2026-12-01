<?php
include("../model/Model.php");
$dbconnect = new Model();

$dept_no = $_POST['dept_no'];
$dept_name =$_POST['dept_name'];
$hod =$_POST['hod'];
//echo "hod".$hod;

$dbconnect->adddept($dept_no, $dept_name, $hod);
//echo "Record inserted successfully";
?>