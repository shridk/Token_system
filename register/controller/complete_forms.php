<?php
include("../model/Model_forms.php");
$dbconnection = new Model();

$table_name= $_POST['table_name'];
$primary_field= $_POST['primary_field'];
$form_code= $_POST['form_code'];
$dbconnection->complete_forms($table_name,$primary_field,$form_code);

?>