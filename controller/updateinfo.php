<?php
include("../model/Model.php");
$dbconnect = new Model();

$code = $_POST['code'];
$name = $_POST['name'];
$address1 = $_POST['address1'];
$address2 = $_POST['address2'];
$address3 = $_POST['address3'];
$address4 = $_POST['address4'];
$city = $_POST['city'];
$pin_code = $_POST['pin_code'];
$state = $_POST['state'];
$country= $_POST['country'];
$phone_number= $_POST['phone_number'];
$landline= $_POST['landline'];
$email= $_POST['email'];
$alternate_email = $_POST['alternate_email'];
$person_name= $_POST['person_name'];
$contact_no = $_POST['contact_no'];
$vendor_caterory = $_POST['vendor_caterory'];
$status = $_POST['status'];

$dbconnect->updateinfo($code, $name, $address1,  $address2,  $address3, $address4, $city, $pin_code, $state, $country, $phone_number, $landline, $email, $alternate_email,$person_name,$contact_no,$vendor_caterory,$status);
//echo "Record inserted successfully";
?>