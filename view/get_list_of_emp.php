<?php
include("../model/Model.php");
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select emp_name as emp_name, emp_no as emp_no from emp where (emp_name LIKE '%$q%' or emp_no LIKE '%$q%')";
$rsd = mysql_query($sql);
while($rs = mysql_fetch_array($rsd)) {
	$cid = $rs['emp_no'];
	$cname = $rs['emp_name'];
	echo "$cname|$cid\n";

}
?>