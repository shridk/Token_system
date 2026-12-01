<?php

include("../model/Model_forms.php");
$dbconnect = new Model();

$ita=$_POST['ita'];
$date=$_POST['date'];
$token_no=$_POST['token_no'];
$name_firm=$_POST['name_firm'];
$radio_constitution	=$_POST['radio_constitution'];
$name_authorised_signatory=$_POST['name_authorised_signatory'];
$address_of_business_place1=$_POST['address_of_business_place1'];
$address_of_business_place2=$_POST['address_of_business_place2'];
$address_of_business_place3=$_POST['address_of_business_place3'];
$address_of_business_place4=$_POST['address_of_business_place4'];
$city=$_POST['city'];
$state=$_POST['state'];
$pincode=$_POST['pincode'];
$rd_get_qutioniare_income_tax=$_POST['rd_get_qutioniare_income_tax'];
//$rd_prepare_answer_per_qutioniare=$_POST['rd_prepare_answer_per_qutioniare'];
$rd_copy_balace_sheet_profit_loss=$_POST['rd_copy_balace_sheet_profit_loss'];
//$rd_prepare_letter_authority=$_POST['rd_prepare_letter_authority'];
$rd_get_details_invesment=$_POST['rd_get_details_invesment'];
$get_details_invesment_text=$_POST['get_details_invesment_text'];
$rd_get_details_assets=$_POST['rd_get_details_assets'];
$get_details_assets_text=$_POST['get_details_assets_text'];

/*$rd_arrange_supporting_bill=$_POST['rd_arrange_supporting_bill'];
$arrange_supporting_bill_text=$_POST['arrange_supporting_bill_text'];*/


$estimated_charges=$_POST['estimated_charges'];
$rd_details_bank_accounts=$_POST['rd_details_bank_accounts'];
$rd_details_cash_details=$_POST['rd_details_cash_details'];
$rd_check_26_statement=$_POST['rd_check_26_statement'];
$check_26_statement_text=$_POST['check_26_statement_text'];

/*$rd_check_advance_tax=$_POST['rd_check_advance_tax'];
$check_advance_tax_text=$_POST['check_advance_tax_text'];*/

$any_other_information=$_POST['any_other_information'];
$bill_no=$_POST['bill_no'];
$bill_date=$_POST['bill_date'];
$amount=$_POST['amount'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];
$cust_code = $_POST['cust_code'];
$year=$_POST['year'];
$pan_number=$_POST['pan_number'];
$arrange_supporting_bill_text= $_POST['arrange_supporting_bill_text'];

$dbconnect->add_income_tax_assessment($ita,$date,$token_no,$name_firm,$radio_constitution,$name_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$rd_get_qutioniare_income_tax/*,$rd_prepare_answer_per_qutioniare*/,$rd_copy_balace_sheet_profit_loss/*,$rd_prepare_letter_authority*/,$rd_get_details_invesment,$get_details_invesment_text,$rd_get_details_assets,$get_details_assets_text/*,$rd_arrange_supporting_bill,$arrange_supporting_bill_text*/,$estimated_charges,$rd_details_bank_accounts,$rd_details_cash_details,$rd_check_26_statement,$check_26_statement_text/*,$rd_check_advance_tax,$check_advance_tax_text*/,$any_other_information,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by,$cust_code,$year,$pan_number,$arrange_supporting_bill_text);
?>