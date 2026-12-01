<?php

include('../model/Model.php');

function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
$date='';
if($regis_date=='00-00-0000')
{
 $date;
}
else{
return $regis_date;
}
}

$coustmer=$_GET['id1'];
$status=$_GET['id2'];
$assigned=$_GET['id3'];
$recived=$_GET['id4'];

$courier_company=$_GET['id5'];
$dept=$_GET['id6'];
$from_date=$_GET['id7'];
$to_date=$_GET['id8'];

$queary = "select * from courier_inword where";

if($coustmer!='All')
{ $queary=$queary." cust_code='".$coustmer."'";}
else
{ $queary=$queary." 1 ";}

if($status!='All')
{ $queary=$queary." and status='".$status."'";	}
else
{$queary=$queary." and 1 ";}

if($assigned!='All')
{  $queary=$queary." and assigned_to='".$assigned."'";}
else
{ $queary=$queary." and 1 ";}

if($recived!='All')
{ $queary=$queary." and recieved_by='".$recived."'";}
else
{ $queary=$queary." and 1 ";}




if($from_date == 'all' && $to_date == 'all')
{
	 $queary = $queary." and 1";
}
else
{
	//$query=$query." and created_date between '".$from_date."' created_date '".$to_date."'";
	$queary=$queary." and recieved_date between '".$from_date."' and '".$to_date."'";
}


$queary =$queary." order by in_time desc";

$sq = mysql_query("$queary");
$total =0;
while($row = mysql_fetch_assoc($sq))
{
$total=$total+1;
$sq1 = mysql_query("select cust_name from customer_master where cust_code='$row[cust_code]'");
$row1 = mysql_fetch_assoc($sq1);
$cust_name=$row1['cust_name'];

$sq2 = mysql_query("select courier_company_name from  courier_company_master where courier_company_code='$row[courier_company_code]'");
$row2 = mysql_fetch_assoc($sq2);
$courier_company_name=$row2['courier_company_name'];

$sq4 = mysql_query("select emp_name from emp where emp_no='$row[assigned_to]'");
$ro4 = mysql_fetch_assoc($sq4);
$assigned_by = $ro4['emp_name'];

$sq3 = mysql_query("select emp_name from emp where emp_no='$row[recieved_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$recived_by = $ro3['emp_name'];

echo '<tr  onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$assigned_by.'</td>'.'<td width="180">'.$cust_name.'</td>'.'<td width="80" style="text-align:right">'.$courier_company_name.'</td>'.'<td width="80" style="text-align:right">'.$recived_by.'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['recieved_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';

}
echo '<tr><td colspan="8"><b>Total No. Of Records : '.$total.'</b></td></tr>';

?>
