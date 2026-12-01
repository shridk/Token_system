<?php
include("../model/Model_forms.php");
$dbconnection = new Model();

$emp_no= $_POST['emp_no'];
$date= $_POST['date'];
$remarks= $_POST['remarks'];
$tablename= $_POST['tablename'];
$primary_field= $_POST['primary_field'];
$primary_key= $_POST['primary_key'];

$dbconnection->generic_authorize($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key);

?>