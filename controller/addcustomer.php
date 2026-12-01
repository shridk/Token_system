<?php
include("../model/Model.php");
$dbconnect = new Model();

$cust_code = $_POST['cust_code'];
$cust_name = $_POST['cust_name'];
$cust_group = $_POST['cust_group'];
$company = $_POST['company'];
$address_1 = $_POST['address_1'];
$address_2 = $_POST['address_2'];
$address_3 = $_POST['address_3'];
$address_4 = $_POST['address_4'];
$res_address_1 = $_POST['res_address_1'];
$res_address_2 = $_POST['res_address_2'];
$res_address_3 = $_POST['res_address_3'];
$res_address_4 = $_POST['res_address_4'];

$city = $_POST['city'];
$pin_code = $_POST['pin_code'];
$state = $_POST['state'];
$country= $_POST['country'];

$res_city = $_POST['res_city'];
$res_pin_code = $_POST['res_pin_code'];
$res_state = $_POST['res_state'];
$res_country= $_POST['res_country'];

$phone= $_POST['phone'];
$person_name= $_POST['person_name'];
$b_date= $_POST['b_date'];
$email = $_POST['email'];
$alternate_email = $_POST['alternate_email'];
$contact_no = $_POST['contact_no'];
$alt_contact_no= $_POST['alt_conntact_no'];
$category = $_POST['category'];
$work_category = $_POST['work_category'];
$pan = $_POST['pan'];
$tan_no = $_POST['tan_no'];
$service_tax_no= $_POST['service_tax_no'];
$din= $_POST['din'];
$digital_no= $_POST['digital_no'];
$upload_file= $_POST['upload_file'];
$status= $_POST['status'];
$regis_date= $_POST['regis_date'];
$dist_frm_office= $_POST['dist_frm_office'];

if($upload_file!='')
{
$file = $_SESSION['file'];
}
else
{
$file='';
}
$dbconnect->addcustomer($cust_code, $cust_name,$cust_group,$company, $address_1,  $address_2,  $address_3,  $address_4,$res_address_1,$res_address_2,$res_address_3,$res_address_4, $city, $pin_code, $state, $country,$res_city,$res_pin_code,$res_state,$res_country, $phone, $person_name, $b_date, $email, $alternate_email, $contact_no, $alt_contact_no, $category, $work_category, $pan, $tan_no, $service_tax_no, $din,$digital_no,$status,$file,$regis_date,$dist_frm_office);
//echo "Record inserted successfully";
?>