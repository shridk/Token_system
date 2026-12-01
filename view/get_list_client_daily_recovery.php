<?php
include("../model/Model.php");
$q = strtolower($_GET["q"]);
if (!$q) return;

//$date_today = date('Y-m-d');
$outstanding_amount = 0;

$sql = "select cust_name,cust_code from customer_master where status<>'Inactive' AND (cust_name LIKE '%$q%' or cust_code LIKE '%$q%')";

// to find the client previous amunt outstanding
$rsd = mysql_query($sql);
while($rs = mysql_fetch_array($rsd)) {

$sq_outstanding_amount = mysql_query("select net_amount from commitment_of_daily_recovery_register_details where client_supplier_vendor_name = '$rs[cust_code]'");
	while($res_outstanding_amount = mysql_fetch_array($sq_outstanding_amount))
	{
	$outstanding_amount = $res_outstanding_amount['net_amount'];
	}
	$cid = $rs['cust_code'];
	$cname = $rs['cust_name'];
	//$outstanding_amount = $res_outstanding_amount['amount_outstanding'];
	
	
    echo "$cname|$cid|$outstanding_amount\n";
}
?>