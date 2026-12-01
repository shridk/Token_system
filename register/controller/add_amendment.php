<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$pa_no = $_POST['pa_no'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$name_partnership_firm = $_POST['name_partnership_firm'];
$req_name = $_POST['req_name'];

$address_firm1 = $_POST['address_firm1'];
$address_firm2 = $_POST['address_firm2'];
$address_firm3 = $_POST['address_firm3'];
$address_firm4 = $_POST['address_firm4'];
$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];

$req_partners = $_POST['req_partners'];
$req_profit_sharing_ration = $_POST['req_profit_sharing_ration'];
$req_loss_sharing_ration = $_POST['req_loss_sharing_ration'];

$req_captal = $_POST['req_captal'];
$req_intrest_caf = $_POST['req_intrest_caf'];
$req_other = $_POST['req_other'];
$date_amendment = $_POST['date_amendment'];

$details_amendment_partnership_deed = $_POST['details_amendment_partnership_deed'];
$stamp_paper_regi = $_POST['stamp_paper_regi'];
$original_partnership_deed = $_POST['original_partnership_deed'];
//$address_firm = $_POST['address_firm'];

$sharing_ratio_partner = $_POST['sharing_ratio_partner'];
$rdb_bank_account_oper = $_POST['rdb_bank_account_oper'];
$rdb_duration_of_partnership = $_POST['rdb_duration_of_partnership'];
$estimated_charges = $_POST['estimated_charges'];

$prepared_by = $_POST['prepared_by'];
$work_done_by = $_POST['work_done_by'];

$cust_code = $_POST['cust_code'];
$year=$_POST['year'];
$pan_number=$_POST['pan_number'];
$upload_file= $_POST['upload_file'];
if($upload_file!='')
{
$file = $_SESSION['file_form'];

}
else
{
$file='';
}

$after_ammendment_req_name = $_POST['after_ammendment_req_name'];
$after_ammendment_req_partners = $_POST['after_ammendment_req_partners'];
$name_of_partners = $_POST['name_of_partners'];
$req_profit_sharing_ration_after_ammendment = $_POST['req_profit_sharing_ration_after_ammendment'];
$req_loss_sharing_ration_after_ammendment = $_POST['req_loss_sharing_ration_after_ammendment'];
$req_captal_after_ammendment = $_POST['req_captal_after_ammendment'];
$req_intrest_caf_after_ammendment = $_POST['req_intrest_caf_after_ammendment'];
$chnages_in_object = $_POST['chnages_in_object'];
$chnages_in_object_after_ammendment = $_POST['chnages_in_object_after_ammendment'];
$additional_place_of_business = $_POST['additional_place_of_business'];
$joint_account = $_POST['joint_account'];


$dbconnect->add_amendment($pa_no,$date,$token_no,$name_partnership_firm,$req_name,$address_firm1,$address_firm2,$address_firm3,$address_firm4,$city,$state,$pincode,$req_partners,$req_profit_sharing_ration,$req_loss_sharing_ration,$req_captal,$req_intrest_caf,$req_other,$date_amendment,$details_amendment_partnership_deed,$stamp_paper_regi,$original_partnership_deed/*,$address_firm*/,$sharing_ratio_partner,$rdb_bank_account_oper,$rdb_duration_of_partnership,$estimated_charges,$prepared_by,$work_done_by,$cust_code,$year,$file,$pan_number,$after_ammendment_req_name,$after_ammendment_req_partners,$name_of_partners,$req_profit_sharing_ration_after_ammendment,$req_loss_sharing_ration_after_ammendment,$req_captal_after_ammendment,$req_intrest_caf_after_ammendment,$chnages_in_object,$chnages_in_object_after_ammendment,$additional_place_of_business,$joint_account);

?>
