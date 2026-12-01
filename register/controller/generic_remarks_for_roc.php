<?php
include("../model/Model_for_roc.php");
$dbconnection = new Model();

$emp_no= $_POST['emp_no'];
$date= $_POST['date'];
$remarks= $_POST['remarks'];
$tablename= $_POST['tablename'];
$primary_field= $_POST['primary_field'];
$primary_key= $_POST['primary_key'];
$roc_category= $_POST['roc_category'];
$add_or_update= $_POST['add_or_update'];

$dbconnection->generic_remarks_for_roc($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key,$roc_category, $add_or_update);

?>