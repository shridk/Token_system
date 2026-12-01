<?php
include("../model/Model_for_roc.php");
$dbconnection = new Model();

$table_name= $_POST['table_name'];
$primary_field= $_POST['primary_field'];
$form_code= $_POST['form_code'];
$dbconnection->complete_forms_for_roc($table_name,$primary_field,$form_code);

?>