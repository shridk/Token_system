<?php
include("../model/Model.php");
$dbconnect = new Model();

$drr_no = $_POST['drr_no'];	
$dbconnect->update_daily_recovery_register_status($drr_no);

?>