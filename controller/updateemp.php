<?php
include("../model/Model.php");
$dbconnect = new Model();

$emp_no = $_POST['emp_no'];
$emp_name =$_POST['emp_name'];
$dept =$_POST['dept'];
$date_joining =$_POST['date_joining'];
$grade =$_POST['grade'];
$status =$_POST['status'];
$upload_file= $_POST['upload_file'];
echo $upload_file;
if($upload_file!='')
{

$file = $_SESSION['file'];
}
else
{
$file='';
}

//$file = $_SESSION['file'];

$qualification =$_POST['qualification'];
$salary =$_POST['salary'];
$type_of_employee =$_POST['type_of_employee'];
$company =$_POST['company'];
$address_of_emp1 =$_POST['address_of_emp1'];
$address_of_emp2 =$_POST['address_of_emp2'];
$address_of_emp3 =$_POST['address_of_emp3'];
$address_of_emp4 =$_POST['address_of_emp4'];
$city =$_POST['city'];
$state =$_POST['state'];
$pin_code =$_POST['pin_code'];
$mobile_number =$_POST['mobile_number'];
$residential_number =$_POST['residential_number'];


$dbconnect->updateemp($emp_no, $emp_name,$dept, $date_joining, $grade, $status,$file,$qualification,$salary,$type_of_employee,$company,$address_of_emp1,$address_of_emp2,$address_of_emp3,$address_of_emp4,$city,$state,$pin_code,$mobile_number,$residential_number);
//echo "Record inserted successfully";
?>