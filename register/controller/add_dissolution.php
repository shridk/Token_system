<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$pd_no = $_POST['pd_no'];
$date = $_POST['date'];
$token_no = $_POST['token_no'];
$name_partnership_firm = $_POST['name_partnership_firm'];
$date_diss = $_POST['date_diss'];
$reasion_diss = $_POST['reasion_diss'];
$detail_of_diss = $_POST['detail_of_diss'];
$rdb_firm_regi = $_POST['rdb_firm_regi'];
$obtain_ori_partnership_deed = $_POST['obtain_ori_partnership_deed'];
$address_firm1 = $_POST['address_firm1'];
$address_firm2 = $_POST['address_firm2'];
$address_firm3 = $_POST['address_firm3'];
$address_firm4 = $_POST['address_firm4'];
$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];

$pro_sharing_ratio = $_POST['pro_sharing_ratio'];
$signed_all_partners = $_POST['signed_all_partners'];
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

$sr_no1 = $_POST['sr_no1'];
$name_of_assets1 = $_POST['name_of_assets1'];
$book_value1 = $_POST['book_value1'];
$market_value1 = $_POST['market_value1'];
$mode_of_distribution1 = $_POST['mode_of_distribution1'];
$sr_no2 = $_POST['sr_no2'];
$name_of_liabilities = $_POST['name_of_liabilities'];
$book_value2 = $_POST['book_value2'];
$market_value2 = $_POST['market_value2'];
$mode_of_distribution2 = $_POST['mode_of_distribution2'];

$dbconnect->add_dissolution($pd_no,$date,$token_no,$name_partnership_firm,$date_diss,$reasion_diss,$detail_of_diss,$rdb_firm_regi,$obtain_ori_partnership_deed,$address_firm1,$address_firm2,$address_firm3,$address_firm4,$city,$state,$pincode,$pro_sharing_ratio,$signed_all_partners,$estimated_charges,$prepared_by,$work_done_by,$cust_code,$year,$file,$pan_number,$sr_no1,$name_of_assets1,$book_value1,$market_value1,$mode_of_distribution1,$sr_no2,$name_of_liabilities,$book_value2,$market_value2,$mode_of_distribution2);

?>
