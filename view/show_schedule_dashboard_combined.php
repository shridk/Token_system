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

$status=$_GET['id1'];
$from_date=$_GET['id2'];
$to_date=$_GET['id3'];
$column_name=$_GET['id4'];
$cmb_year=$_GET['id5'];
$qry = "select * from schedule_master where";

if($status!='all')
{ $qry=$qry." status ='".$status."'";}
else
{ $qry=$qry." 1 ";}

if($column_name!='all')
{ $qry=$qry." and (".$column_name." between '$from_date' and '$to_date')"; }
else
{ $qry=$qry." and 1 ";}

if($cmb_year!='all')
{ $qry=$qry." and year ='".$cmb_year."'";}
else
{ $qry=$qry." and 1 ";}

$sq = mysql_query("$qry");
$total =0;
while($row = mysql_fetch_assoc($sq))
{
$total=$total+1;

$sq3 = mysql_query("select task_name from tasks where task_id='$row[work]'");
$ro3 = mysql_fetch_assoc($sq3);	
$work = $ro3['task_name'];

echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['schedule_id'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="80">'.$row['schedule_id'].'</td>'.'<td width="100">'.$row['name'].'</td>'.'<td width="70">'.dateconvert($row['date_and_time_to_execute']).'</td>'.'<td width="42">'.$row['year'].'</td>'.'<td width="65">'.dateconvert($row['from_due_date']).'</td>'.'<td width="65">'.dateconvert($row['to_due_date']).'</td>'.'<td width="65">'.$row['status'].'</td>'.'<td width="70">'.dateconvert($row['last_run_on']).'</td>'.'<td>'.$work.'</td>'.'</tr>';

}
echo '<tr><td colspan="10"><b>Total No. Of Records : '.$total.'</b></td></tr>';

?>
