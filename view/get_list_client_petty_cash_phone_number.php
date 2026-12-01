<?php
include("../model/Model.php");
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select cust_name,cust_code,phone_no from customer_master where status<>'Inactive' AND (cust_name LIKE '%$q%' or cust_code LIKE '%$q%')";
$rsd = mysql_query($sql);
while($rs = mysql_fetch_array($rsd)) 
{
	$cid = $rs['cust_code'];
	$cname = $rs['cust_name'];
	$client_phone_number = $rs['phone_no'];
    echo "$cname|$cid|$client_phone_number\n";
}
?>