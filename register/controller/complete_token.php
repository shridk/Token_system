<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$token_no = $_POST['token_no'];
//$complete_status = $_POST['complete_status'];
$dbconnect->complete_token($token_no);

?>
