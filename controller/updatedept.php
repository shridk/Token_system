<?php
include("../model/Model.php");
$dbconnect = new Model();

$dept_no = $_POST['dept_no'];
$dept_name =$_POST['dept_name'];
$hod =$_POST['hod'];

$dbconnect->updatedept($dept_no, $dept_name, $hod);
//echo "Record inserted successfully";
?>