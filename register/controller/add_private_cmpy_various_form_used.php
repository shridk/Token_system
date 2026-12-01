
<?php
include("../model/Model_for_roc.php");

$dbconnect = new Model();

$fcroc_no = $_POST['fcroc_no'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$name_of_the_company = $_POST['name_of_the_company'];
$change_address_form18_1 = $_POST['change_address_form18_1'];
$change_address_form18_2 = $_POST['change_address_form18_2'];
$change_address_form18_3 = $_POST['change_address_form18_3'];
$change_address_form18_4 = $_POST['change_address_form18_4'];
$city = $_POST['city'];
$pin_code = $_POST['pin_code'];
$state = $_POST['state'];


$rd_din1 = $_POST['rd_din1'];
$sir_no_din1 = $_POST['sir_no_din1'];
$name_of_directors_din1 = $_POST['name_of_directors_din1'];


$rd_din4 = $_POST['rd_din4'];
$sir_no_din4 = $_POST['sir_no_din4'];
$name_of_directors_din4 = $_POST['name_of_directors_din4'];

$rdb_income_tax_pan = $_POST['rdb_income_tax_pan'];
$income_tax_pan_text = $_POST['income_tax_pan_text'];

$rdb_permanent_residential_address = $_POST['rdb_permanent_residential_address'];
$permanent_residential_address_text = $_POST['permanent_residential_address_text'];
//$rd_creation_of_charge_form8 = $_POST['rd_creation_of_charge_form8'];
$rdb_present_residential_address = $_POST['rdb_present_residential_address'];
$present_residential_address_text = $_POST['present_residential_address_text'];
$rd_change_name_of_existing_company = $_POST['rd_change_name_of_existing_company'];

$sir_no_change_name_of_existing_company = $_POST['sir_no_change_name_of_existing_company'];
$proposed_name_of_the_company = $_POST['proposed_name_of_the_company'];
$state_the_significance = $_POST['state_the_significance'];
$reasons_for_the_change_the_name = $_POST['reasons_for_the_change_the_name'];

$company_to_be_included_in_its_moa = $_POST['company_to_be_included_in_its_moa'];
$rd_form_1_b = $_POST['rd_form_1_b'];

$rd_recived_name_approval_letter = $_POST['rd_recived_name_approval_letter'];
$form_23_srn_number = $_POST['form_23_srn_number'];
$rd_form_18 = $_POST['rd_form_18'];
$new_address = $_POST['new_address'];

$rdb_owned_by_company = $_POST['rdb_owned_by_company'];
$rdb_owned_by_director = $_POST['rdb_owned_by_director'];
$rdb_taken_on_lease_by_company = $_POST['rdb_taken_on_lease_by_company'];
$rdb_owned_by_any_other_entity = $_POST['rdb_owned_by_any_other_entity'];
$rdb_director_appointment = $_POST['rdb_director_appointment'];

$sir_no_director_appointment = $_POST['sir_no_director_appointment'];
$name_of_director_appointment = $_POST['name_of_director_appointment'];
$din_number_appointment=$_POST['din_number_appointment'];
$rdb_director_cessation=$_POST['rdb_director_cessation'];


$sir_no_cessation = $_POST['sir_no_cessation'];
$director_cessation = $_POST['director_cessation'];
$din_number_cessation = $_POST['din_number_cessation'];
$rd_form_23 = $_POST['rd_form_23'];

$rdb_alterration_in_object_clause = $_POST['rdb_alterration_in_object_clause'];
$rdb_change_of_name = $_POST['rdb_change_of_name'];
$rdb_increase_in_authorised_capital_or_no_of_members = $_POST['rdb_increase_in_authorised_capital_or_no_of_members'];
$rdb_other = $_POST['rdb_other'];
$other_form_23_text = $_POST['other_form_23_text'];

$rd_form_2_return_allotment = $_POST['rd_form_2_return_allotment'];
$sir_no_form2_return_allotment = $_POST['sir_no_form2_return_allotment'];
$name_of_director_form2_return_allotment = $_POST['name_of_director_form2_return_allotment'];
$number_of_shares_allotted = $_POST['number_of_shares_allotted'];
$nominal_amount_per_share = $_POST['nominal_amount_per_share'];

$rd_authorized_capital_form5 = $_POST['rd_authorized_capital_form5'];
$existing_authorized_capital = $_POST['existing_authorized_capital'];
$rdb_increase_authorised_capital = $_POST['rdb_increase_authorised_capital'];
$increase_authorised_capital = $_POST['increase_authorised_capital'];
$rdb_reduce_authorised_capital = $_POST['rdb_reduce_authorised_capital'];
$reduce_authorised_capital = $_POST['reduce_authorised_capital'];

$rdb_form8 = $_POST['rdb_form8'];
$rd_creation_of_charge = $_POST['rd_creation_of_charge'];
$rdb_modification_charge = $_POST['rdb_modification_charge'];
$type_of_charge_on = $_POST['type_of_charge_on'];
$particulars_of_the_charge_holder = $_POST['particulars_of_the_charge_holder'];
$amount_secured_by_the_charge = $_POST['amount_secured_by_the_charge'];
$rate_of_interest = $_POST['rate_of_interest'];
$terms_of_payment = $_POST['terms_of_payment'];
$rdb_form_17_for_satisfaction = $_POST['rdb_form_17_for_satisfaction'];
$charge_creation_identification_no = $_POST['charge_creation_identification_no'];
$date_of_satisfaction_charge_in_full = $_POST['date_of_satisfaction_charge_in_full'];
$final_amount_secured = $_POST['final_amount_secured'];
$rdb_appointment_of_auditors_form_23_b = $_POST['rdb_appointment_of_auditors_form_23_b'];
$rdb_appointment_letter_recived = $_POST['rdb_appointment_letter_recived'];
$auditor_name = $_POST['auditor_name'];
$rdb_company_closer = $_POST['rdb_company_closer'];
$rdb_two_year_balance_sheet_recived = $_POST['rdb_two_year_balance_sheet_recived'];
$rdb_recived_annexure_a_b_c = $_POST['rdb_recived_annexure_a_b_c'];
$estimated_charges = $_POST['estimated_charges'];
$pan_number = $_POST['pan_number'];
$cust_code = $_POST['cust_code'];
$year = $_POST['year'];
$roc_category = $_POST['roc_category'];

$dbconnect->add_private_cmpy_various_form_used($fcroc_no,$date,$token_no,$name_of_the_company,$change_address_form18_1,$change_address_form18_2,$change_address_form18_3,$change_address_form18_4,$city,$pin_code,$state,$rd_din1,$sir_no_din1,$name_of_directors_din1,$rd_din4,$sir_no_din4,$name_of_directors_din4,$rdb_income_tax_pan,$income_tax_pan_text,$rdb_permanent_residential_address,$permanent_residential_address_text/*,$rd_creation_of_charge_form8*/,$rdb_present_residential_address,$present_residential_address_text,$rd_change_name_of_existing_company,$sir_no_change_name_of_existing_company,$proposed_name_of_the_company,$state_the_significance,$reasons_for_the_change_the_name,$company_to_be_included_in_its_moa,$rd_form_1_b,$rd_recived_name_approval_letter,$form_23_srn_number,$rd_form_18,$new_address,$rdb_owned_by_company,$rdb_owned_by_director,$rdb_taken_on_lease_by_company,$rdb_owned_by_any_other_entity,$rdb_director_appointment,$sir_no_director_appointment,$name_of_director_appointment,$din_number_appointment,$rdb_director_cessation,$sir_no_cessation,$director_cessation,$din_number_cessation,$rd_form_23,$rdb_alterration_in_object_clause,$rdb_change_of_name,$rdb_increase_in_authorised_capital_or_no_of_members,$rdb_other,$other_form_23_text,$rd_form_2_return_allotment,$sir_no_form2_return_allotment,$name_of_director_form2_return_allotment,$number_of_shares_allotted,
$nominal_amount_per_share,$rd_authorized_capital_form5,$existing_authorized_capital,$rdb_increase_authorised_capital,$increase_authorised_capital,$rdb_reduce_authorised_capital,$reduce_authorised_capital,$rdb_form8,$rd_creation_of_charge,$rdb_modification_charge,$type_of_charge_on,$particulars_of_the_charge_holder,$amount_secured_by_the_charge,$rate_of_interest,$terms_of_payment,$rdb_form_17_for_satisfaction,$charge_creation_identification_no,$date_of_satisfaction_charge_in_full,
$final_amount_secured,$rdb_appointment_of_auditors_form_23_b,$rdb_appointment_letter_recived,$auditor_name,$rdb_company_closer,$rdb_two_year_balance_sheet_recived,
$rdb_recived_annexure_a_b_c,$estimated_charges,$pan_number,$cust_code,$year,$roc_category);

?>
