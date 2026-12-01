<?php include("../model/Model.php");?>
<html><title>Courier Dashboard</title>
<body>

<?php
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

?>

<?php

$id = $_GET['id'];	
if($id=='all')
{

$diff =0;
$total=0;
$sq = mysql_query("select * from courier_details order by created_date desc");
while($row = mysql_fetch_assoc($sq))
{
$total = $total + 1;

$date1 = $row['created_date'];
$date2 = $row['dispatched_on'];

if($date2=='0000-00-00')
{
$date2= date('Y/m/d');
$date = $date2;
}
else
{
$date2 = $row['dispatched_on'];
}


$diff = strtotime($date2) - strtotime($date1);


//echo $diff;

$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from  courier_company_master where courier_company_code='$row[courier_company_code]'");
while($row2 = mysql_fetch_assoc($sq2))
{

if($diff >= 86400 && $row['status']!='Dispatched')
{
////////Red Color Not Dispatched///////////////////////////////
echo '<tr bgcolor="#FF8282" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$row['type'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.$row2['courier_company_name'].'</td>'.'<td width="80" style="text-align:right">'.$row['dispatch_to_person'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['created_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';
 }
 else
 {
 ////////////////////////Green Color Dispatched//////////////////////
 if($row['status'] == 'Created')
 {
 echo '<tr bgcolor="#AFFF8A" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$row['type'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.$row2['courier_company_name'].'</td>'.'<td width="80" style="text-align:right">'.$row['dispatch_to_person'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['created_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';
 } 

 else if($row['status']=='Dispatched')
 {
 echo '<tr bgcolor="#6afb5e" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$row['type'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.$row2['courier_company_name'].'</td>'.'<td width="80" style="text-align:right">'.$row['dispatch_to_person'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['created_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';
 
 }
 else
 {
    echo '<tr bgcolor="#fff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$row['type'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.$row2['courier_company_name'].'</td>'.'<td width="80" style="text-align:right">'.$row['dispatch_to_person'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['created_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';

 }
 }
}
}
}
echo '<tr><td colspan="8"><b> Total no. of Records:'.$total.'</b> </td></tr>';

}
else
{
//$sq = mysql_query("select * from courier_details where created_by_department='$id'");
//while($row = mysql_fetch_assoc($sq))
//{
//
//$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]'");
//while($row1 = mysql_fetch_assoc($sq1))
//{
//$sq2 = mysql_query("select * from  courier_company_master where courier_company_code='$row[courier_company_code]'");
//while($row2 = mysql_fetch_assoc($sq2))
//{
// echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="40">'.'<a value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$row['type'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.$row2['courier_company_name'].'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';
//}}
//}
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$diff =0;
$total=0;
$sq = mysql_query("select * from courier_details where created_by_department='$id' order by created_date desc");
while($row = mysql_fetch_assoc($sq))
{
$total = $total + 1;

$date1 = $row['created_date'];
$date2 = $row['dispatched_on'];

if($date2=='0000-00-00')
{
$date2= date('Y/m/d');
$date = $date2;
}
else
{
$date2 = $row['dispatched_on'];
}


$diff = strtotime($date2) - strtotime($date1);


//echo $diff;

$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from  courier_company_master where courier_company_code='$row[courier_company_code]'");
while($row2 = mysql_fetch_assoc($sq2))
{

if($diff >= 86400 && $row['status']!='Dispatched')
{
////////Red Color Not Dispatched///////////////////////////////
echo '<tr bgcolor="#FF8282" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$row['type'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.$row2['courier_company_name'].'</td>'.'<td width="80" style="text-align:right">'.$row['dispatch_to_person'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['created_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';
 }
 else
 {
 ////////////////////////Green Color Dispatched//////////////////////
 if($row['status'] == 'Created')
 {
 echo '<tr bgcolor="#AFFF8A" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$row['type'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.$row2['courier_company_name'].'</td>'.'<td width="80" style="text-align:right">'.$row['dispatch_to_person'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['created_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';
 } 

 else if($row['status']=='Dispatched')
 {
 echo '<tr bgcolor="#6afb5e" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$row['type'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.$row2['courier_company_name'].'</td>'.'<td width="80" style="text-align:right">'.$row['dispatch_to_person'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['created_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';
 
 }
 else
 {
    echo '<tr bgcolor="#fff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$row['type'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.$row2['courier_company_name'].'</td>'.'<td width="80" style="text-align:right">'.$row['dispatch_to_person'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['created_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';

 }
 }
}
}
}
echo '<tr><td colspan="8"><b> Total no. of Records:'.$total.'</b> </td></tr>';


}
?>
 
</body>
</html>