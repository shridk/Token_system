<?php
include("../model/Model.php");
$dbconnection = new Model();

$pccdrr_no = $_POST['pccdrr_no'];

$dbconnection->complete_petty_cash_form($pccdrr_no);

?>