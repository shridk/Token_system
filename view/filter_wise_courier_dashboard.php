<?php include("../model/Model.php");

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
$client  = $_GET['id1'];
$status = $_GET['id2'];
$dept = $_GET['id3'];
$company = $_GET['id4'];

$from_date = $_GET['id5'];
$to_date = $_GET['id6'];

$total = 0;


$query  = "select * from courier_details where";

if($client == 'all')
{
  $query = $query." 1";
}
else
{
  $query = $query." cust_code='$client'";
}


if($status == 'all')
{
  $query = $query." and 1";
}
else
{
  $query = $query." and status='$status'";
}


if($dept == 'all')
{
  $query = $query." and 1";
}
else
{
  $query = $query." and created_by_department='$dept'";
}

if($company == 'all')
{
  $query = $query." and 1";
}
else
{
  $query = $query." and courier_company_code='$company'";
}

if($from_date == 'all' && $to_date == 'all')
{
	 $query = $query." and 1";
}
else
{
	//$query=$query." and created_date between '".$from_date."' created_date '".$to_date."'";
	$query=$query." and created_date between '".$from_date."' and '".$to_date."'";
}







//echo "-".$query;
$sq = mysql_query($query);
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
?>

