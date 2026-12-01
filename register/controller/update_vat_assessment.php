<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$va_no=$_POST['va_no'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_of_the_firm=$_POST['name_of_the_firm'];
$rd_constitution=$_POST['rd_constitution'];
$name_of_authorized_signatory=$_POST['name_of_authorized_signatory'];


$address_of_business_place1 = $_POST['address_of_business_place1'];
$address_of_business_place2 = $_POST['address_of_business_place2'];
$address_of_business_place3 = $_POST['address_of_business_place3'];
$address_of_business_place4 = $_POST['address_of_business_place4'];
$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];
$period1 = $_POST['period1'];
$period2 = $_POST['period2'];

//$prepare_statement_sales=$_POST['prepare_statement_sales'];
//$prepare_statement_purchases=$_POST['prepare_statement_purchases'];
$compute_vat_cst=$_POST['compute_vat_cst'];
$compute_vat_cst_amount=$_POST['compute_vat_cst_amount'];
//$rd_arrange_sales_purchases_bill_datewise=$_POST['rd_arrange_sales_purchases_bill_datewise'];
//$put_flag_tag_oms_purchases_sales=$_POST['put_flag_tag_oms_purchases_sales'];
$put_flag_tag_asset_purchases_sales=$_POST['put_flag_tag_asset_purchases_sales'];
$estimated_charges=$_POST['estimated_charges'];
$rd_are_there_any_extra_ordinary_acti=$_POST['rd_are_there_any_extra_ordinary_acti'];
$are_there_any_extra_ordinary_acti_text=$_POST['are_there_any_extra_ordinary_acti_text'];
$rd_is_there_any_asset_sales=$_POST['rd_is_there_any_asset_sales'];
$is_there_any_asset_sales_text=$_POST['is_there_any_asset_sales_text'];
$rd_whether_any_deposit=$_POST['rd_whether_any_deposit'];
$rd_letter_authority_form709=$_POST['rd_letter_authority_form709'];
$rd_profession_tax_paid_challan=$_POST['rd_profession_tax_paid_challan'];
$rd_copy_balace_sheet=$_POST['rd_copy_balace_sheet'];
$any_other_information=$_POST['any_other_information'];
$bill_no=$_POST['bill_no'];
$bill_date=$_POST['bill_date'];
$amount=$_POST['amount'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];


$challan_of_rs_2500=$_POST['challan_of_rs_2500'];
$pan_no=$_POST['pan_no'];
$financial_year=$_POST['financial_year'];
$cust_code=$_POST['cust_code'];

$c_form=$_POST['c_form'];
$h_form=$_POST['h_form'];
$export_sales_bils=$_POST['export_sales_bils'];
$vat_applicable=$_POST['vat_applicable'];
$vat_audit_report_submidtted=$_POST['vat_audit_report_submidtted'];
$signed_vat_audit_report=$_POST['signed_vat_audit_report'];
$vat_cst_returns_revised=$_POST['vat_cst_returns_revised'];
$j1_j2_returns_revised=$_POST['j1_j2_returns_revised'];
$vat_challans_include_tds_certificates=$_POST['vat_challans_include_tds_certificates'];
$purchase_order=$_POST['purchase_order'];
$cancelled_cheque=$_POST['cancelled_cheque'];
$suppliers_ledger_account=$_POST['suppliers_ledger_account'];
$payment_pending_from_client=$_POST['payment_pending_from_client'];
$labour_bills=$_POST['labour_bills'];
$scrap_sale=$_POST['scrap_sale'];
$scrap_sale_bill=$_POST['scrap_sale_bill'];
$tds_on_scrap_sale=$_POST['tds_on_scrap_sale'];

$balance_amount=$_POST['balance_amount'];
$scrap_amount=$_POST['scrap_amount'];
$tds_scrap_amount=$_POST['tds_scrap_amount'];



$dbconnect->update_vat_assessment($va_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$period1,$period2,$compute_vat_cst,$compute_vat_cst_amount,$put_flag_tag_asset_purchases_sales,$estimated_charges,$rd_are_there_any_extra_ordinary_acti,$are_there_any_extra_ordinary_acti_text,$rd_is_there_any_asset_sales,$is_there_any_asset_sales_text,$rd_whether_any_deposit,$rd_letter_authority_form709,$rd_profession_tax_paid_challan,$rd_copy_balace_sheet,$any_other_information,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by,$challan_of_rs_2500,$pan_no,$financial_year,$cust_code,$c_form,$h_form,$export_sales_bils,$vat_applicable,$vat_audit_report_submidtted,$signed_vat_audit_report,$vat_cst_returns_revised,$j1_j2_returns_revised,$vat_challans_include_tds_certificates,$purchase_order,$cancelled_cheque,$suppliers_ledger_account,$payment_pending_from_client,$labour_bills,$scrap_sale,$scrap_sale_bill,$tds_on_scrap_sale,$balance_amount,$scrap_amount,$tds_scrap_amount);

?>