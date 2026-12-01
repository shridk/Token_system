<?php
include("../model/Model.php");
$dbconnection = new Model();
$pccdrr_no = $_POST['pccdrr_no'];
$date = $_POST['date'];
$created_by = $_POST['created_by'];
$kms_reading_at_begin = $_POST['kms_reading_at_begin'];
$ksm_reading_at_end_day = $_POST['ksm_reading_at_end_day'];
$difference_in_kms = $_POST['difference_in_kms'];
$rate_applicable = $_POST['rate_applicable'];
$total_travelling_amount = $_POST['total_travelling_amount'];
$date_of_event = $_POST['date_of_event'];
$bike_name = $_POST['bike_name'];
$bike_category = $_POST['bike_category'];
$total = $_POST['total'];
$total_petty_cash_expenses = $_POST['total_petty_cash_expenses'];
$opening_balance = $_POST['opening_balance'];
$disallowance_in_travellomg_amount = $_POST['disallowance_in_travellomg_amount'];
$disallowance_in_food_allowance = $_POST['disallowance_in_food_allowance'];
$disallowance_in_general_expenses = $_POST['disallowance_in_general_expenses'];
$total_disallowance = $_POST['total_disallowance'];
$total_sanctioned = $_POST['total_sanctioned'];
$reason_for_disallowances = $_POST['reason_for_disallowances'];
$total_other_receipts = $_POST['total_other_receipts'];
$total_balance_available = $_POST['total_balance_available'];
$closing_balance = $_POST['closing_balance'];
$link_from = $_POST['petty_cash_get_pass'];
$total_food_allownace = $_POST['total_food_allownace'];

$sir_no1 = $_POST['sir_no1'];
$client_supplier_vendor_name1 = $_POST['client_supplier_vendor_name1'];
$contact_number1 = $_POST['contact_number1'];
$purpose1 = $_POST['purpose1'];
$time1 = $_POST['time1'];
$area1 = $_POST['area1'];
$remark1 = $_POST['remark1'];
$kms_working1 = $_POST['kms_working1'];
//$link_form1 = $_POST['link_form1'];

$sir_no2 = $_POST['sir_no2'];
$client_supplier_vendor_name2 = $_POST['client_supplier_vendor_name2'];
$contact_number2 = $_POST['contact_number2'];
$purpose2 = $_POST['purpose2'];
$time2 = $_POST['time2'];
$area2 = $_POST['area2'];
$remark2 = $_POST['remark2'];
$kms_working2 = $_POST['kms_working2'];
$link_form2 = $_POST['link_form2'];

$sir_no_direct = $_POST['sir_no_direct'];
$client_name_petty_cash_direct = $_POST['client_name_petty_cash_direct'];
$contact_no_petty_cash_direct = $_POST['contact_no_petty_cash_direct'];
$purpose_direct = $_POST['purpose_direct'];
$time_direct = $_POST['time_direct'];
$area_direct = $_POST['area_direct'];
$remark_direct = $_POST['remark_direct'];
$kms_working_direct = $_POST['kms_working_direct'];


$sir_no_other_expenses = $_POST['sir_no_other_expenses'];
$other_expenses = $_POST['other_expenses'];
$other_expenses_amount = $_POST['other_expenses_amount'];
$remark_expenses_amount = $_POST['remark_expenses_amount'];

$sir_no_other_receipts = $_POST['sir_no_other_receipts'];
$receipts = $_POST['receipts'];
$amount = $_POST['amount'];

$sir_no_food_allowance = $_POST['sir_no_food_allowance'];
$particulares = $_POST['particulares'];
$food_allowance_amount = $_POST['food_allowance_amount'];
$remark_food_allowance = $_POST['remark_food_allowance'];

$dbconnection->add_petty_cash_cum_daily_recovery_register($pccdrr_no,$date,$created_by,$kms_reading_at_begin,$ksm_reading_at_end_day,$difference_in_kms,$rate_applicable,$total_travelling_amount,$date_of_event,$bike_name,$bike_category,$total,$total_petty_cash_expenses,$disallowance_in_travellomg_amount,$disallowance_in_food_allowance,$disallowance_in_general_expenses,$total_disallowance,$total_sanctioned,$reason_for_disallowances,$total_other_receipts,$total_balance_available,$closing_balance,$link_from,$total_food_allownace,$opening_balance,$sir_no1,$client_supplier_vendor_name1,$contact_number1,$purpose1,$time1,$area1,$remark1,$kms_working1,
$sir_no2,$client_supplier_vendor_name2,$contact_number2,$purpose2,$time2,$area2,$remark2,$kms_working2,$link_form2,$sir_no_direct,$client_name_petty_cash_direct,$contact_no_petty_cash_direct,$purpose_direct,$time_direct,$area_direct,$remark_direct,$kms_working_direct,

$sir_no_other_expenses,$other_expenses,$other_expenses_amount,$remark_expenses_amount,$sir_no_other_receipts,$receipts,$amount,
$sir_no_food_allowance,$particulares,$food_allowance_amount,$remark_food_allowance);

?>