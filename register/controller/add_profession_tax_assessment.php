<?php
include("../model/Model_forms.php");
$dbconnect = new Model();

$pta_no=$_POST['pta_no'];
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

$pan_no = $_POST['pan_no'];
$professional_tax_paid_total_amount = $_POST['professional_tax_paid_total_amount'];
$difference_in_amount = $_POST['difference_in_amount'];
$year_of_latest_assessment = $_POST['year_of_latest_assessment'];

$period1 = $_POST['period1'];
$period2 = $_POST['period2'];

$rd_stat_salaries_paid_monthwise=$_POST['rd_stat_salaries_paid_monthwise'];
$rd_stat_salaries_employee=$_POST['rd_stat_salaries_employee'];
$number_of_employee=$_POST['number_of_employee'];
$rd_statement_prof_tax_paid_monthwise=$_POST['rd_statement_prof_tax_paid_monthwise'];
$rd_arrange_challan_prof_tax_paid_monthwise=$_POST['rd_arrange_challan_prof_tax_paid_monthwise'];
$rd_copy_balance_sheet_profit_loss_account=$_POST['rd_copy_balance_sheet_profit_loss_account'];
$rd_copy_prof_tax_regi_certificate=$_POST['rd_copy_prof_tax_regi_certificate'];
$rd_copy_challan_prof_tax_paid=$_POST['rd_copy_challan_prof_tax_paid'];
$estimated_charges=$_POST['estimated_charges'];
$rd_letter_authority_form709=$_POST['rd_letter_authority_form709'];
$any_other_information=$_POST['any_other_information'];
$bill_no=$_POST['bill_no'];
$bill_date=$_POST['bill_date'];
$amount=$_POST['amount'];
$prepared_by=$_POST['prepared_by'];
$work_done_by=$_POST['work_done_by'];

$cust_code = $_POST['cust_code'];
$year=$_POST['year'];
$upload_file= $_POST['upload_file'];
if($upload_file!='')
{
$file = $_SESSION['file_form'];

}
else
{
$file='';
}

$dbconnect->add_profession_tax_assessment($pta_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$professional_tax_paid_total_amount,$difference_in_amount,$year_of_latest_assessment,$period1,$period2,$rd_stat_salaries_paid_monthwise,$rd_stat_salaries_employee,$number_of_employee,$rd_statement_prof_tax_paid_monthwise,$rd_arrange_challan_prof_tax_paid_monthwise,$rd_copy_balance_sheet_profit_loss_account,$rd_copy_prof_tax_regi_certificate,$rd_copy_challan_prof_tax_paid,$estimated_charges,$rd_letter_authority_form709,$any_other_information,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by,$cust_code,$year,$file);

?>