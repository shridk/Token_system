<?php
include("../model/Model.php");
$count = 1;
$sq = mysql_query("select cust_code from customer_master where customer_master.cust_group=''" );
while($res = mysql_fetch_assoc($sq))
{
	echo "insert into cust_group values('$count','G632','$res[cust_code]');<br>";
	$count ++;
}

?>
