<?php
include("../model/Model.php");
$dbconnect = new Model();

$drr_no = $_POST['drr_no'];

$date = $_POST['date'];
$sir_no_drr = $_POST['sir_no_drr'];
//$client_supplier_vendor_name = $_POST['client_supplier_vendor_name'];
$purpose = $_POST['purpose'];	
$net_amount = $_POST['net_amount'];
$amount_recovered = $_POST['amount_recovered'];
$commetment_date = $_POST['commetment_date'];
$remark = $_POST['remark'];
$kms_working = $_POST['kms_working'];
$kms = $_POST['kms'];
$incentative_percent = $_POST['incentative_percent'];
$incentative = $_POST['incentative'];
		
$dbconnect->update_daily_recovery_register($drr_no,$date,$sir_no_drr,$purpose,$net_amount,$amount_recovered,$commetment_date, $remark,$kms_working,$kms,$incentative_percent,$incentative);

?>