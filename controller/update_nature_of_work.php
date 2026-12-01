<?php
include("../model/Model.php");
$dbconnect = new Model();


$code = $_POST['code'];
$cust_code = $_POST['cust_code'];

$dbconnect->update_nature_of_work($cust_code, $code);

?>