<?php
include("../model/Model.php");
$dbconnect = new Model();

$drr_no = $_POST['drr_no'];

$date = $_POST['date'];
$assigned_to = $_POST['assigned_to'];

$sir_no_drr = $_POST['sir_no_drr'];
$client_supplier_vendor_code = $_POST['client_supplier_vendor_code'];
$purpose = $_POST['purpose'];	
$amount_outstanding = $_POST['amount_outstanding'];
$amount_recovered = $_POST['amount_recovered'];
$commetment_date = $_POST['commetment_date'];
$remark = $_POST['remark'];
$kms_working = $_POST['kms_working'];
$kms = $_POST['kms'];
$incentative_percent = $_POST['incentative_percent'];
$incentative = $_POST['incentative'];
//echo $commetment_date;		
$dbconnect->add_daily_recovery_register($drr_no,$date,$assigned_to,$sir_no_drr,$client_supplier_vendor_code,$purpose,$amount_outstanding,$amount_recovered,$commetment_date, $remark,$kms_working,$kms,$incentative_percent,$incentative);

?>