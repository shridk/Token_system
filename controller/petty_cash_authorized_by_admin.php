<?php
include("../model/Model.php");
$dbconnection = new Model();

$emp_no= $_POST['emp_no'];
$date= $_POST['date'];
$remarks= $_POST['remarks'];
$tablename= $_POST['tablename'];
$primary_field= $_POST['primary_field'];
$primary_key= $_POST['primary_key'];
$dbconnection->petty_cash_authorized_by_admin($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key);
?>