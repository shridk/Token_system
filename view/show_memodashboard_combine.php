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

	function get_time_ago($time_stamp, $time_stamp1)
  {
    $time_difference = $time_stamp1 - $time_stamp;
	
	
	
    if ($time_difference >= 60 * 60 * 24 * 365.242199)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	
        //return get_time_ago_string($time_stamp, 60 * 60 * 24 * 365.242199, 'year');
    }
    elseif ($time_difference >= 60 * 60 * 24 * 30.4368499)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 30.4368499, 'month');
    }
    elseif ($time_difference >= 60 * 60 * 24 * 7)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 7, 'week');
    }
    elseif ($time_difference >= 60 * 60 * 24)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24, 'day');
    }
    elseif ($time_difference >= 60 * 60)
    {
	 	$time_difference = $time_difference / 60;
		return $time_difference;
	

	  // return get_time_ago_string($time_stamp, 60, 'minute');
    }
    else
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60, 'minute');
    }
}?>
<?php
include('../model/Model.php');


$issued_to=$_GET['id1'];
$status=$_GET['id2'];
$priority=$_GET['id3'];
$department=$_GET['id4'];
$created_by=$_GET['id5'];
$client=$_GET['id6'];
$from_date=$_GET['id7'];
$to_date=$_GET['id8'];
$subject=$_GET['id9'];
$cc_to=$_GET['id10'];

$qry="select * from memo_details where";

if($issued_to!='All')
{ $qry=$qry." issued_to='".$issued_to."'";}
else
{ $qry=$qry." 1 ";}

if($status!='All')
{ 
	if($status=='Rejected')
	{	$qry=$qry." and rejection_flag='".$status."'";	}
	else
	{	$qry=$qry." and status='".$status."'";	}
}
else
{ $qry=$qry." and 1 ";}

if($priority!='All')
{ $qry=$qry." and priority='".$priority."'";}
else
{ $qry=$qry." and 1 ";}

if($department!='All')
{ $qry=$qry." and created_by_department='".$department."'";}
else
{ $qry=$qry." and 1 ";}

if($created_by!='All')
{ $qry=$qry." and created_by='".$created_by."'";}
else
{ $qry=$qry." and 1 ";}

if($client!='All')
{ $qry=$qry." and client_code='".$client."'";}
else
{ $qry=$qry." and 1 ";}

if($cc_to!='All')
{ 
$qry=$qry."and (cc_1='".$cc_to."' or cc_2='".$cc_to."' or cc_3='".$cc_to."')";
}
else
{ $qry=$qry." and 1 ";}


if($subject!='All')
{ $qry=$qry." and subject='".$subject."'";}
else
{ $qry=$qry." and 1 ";}

$qry=$qry."and issued_date between '".$from_date."' and '".$to_date."'";

if ($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='Admin')
{}
else
{$qry=$qry."and (created_by='$_SESSION[emp_number]' or issued_to='$_SESSION[emp_number]' or (cc_1='$_SESSION[emp_number]' or cc_2='$_SESSION[emp_number]' or cc_3='$_SESSION[emp_number]'))";}

$qry=$qry." order by `in_time` DESC";
//echo "query=".$qry;
$sq = mysql_query("$qry");
$total =0;
while($row = mysql_fetch_assoc($sq))
{
$total=$total+1;
$sq3 = mysql_query("select emp_name from emp where emp_no='$row[created_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$created_by = $ro3['emp_name'];
$sq3 = mysql_query("select emp_name from emp where emp_no='$row[issued_to]'");
$ro3 = mysql_fetch_assoc($sq3);	
$issued_to = $ro3['emp_name'];
$sq3 = mysql_query("select dept_name from dept where dept_no='$row[created_by_department]'");
$ro3 = mysql_fetch_assoc($sq3);	
$dept_name = $ro3['dept_name'];
$timediff = ($row['seen_time']-$row['in_time'])/60;

if ($row['rejection_flag']=='Rejected')		//for rejected memoes
{
	$bgcolor='#CCCCFF';
}
else						//for not rejected memoes
{
	if($timediff > 40)
		$bgcolor='#FF8888';
	else if($timediff>30)
		$bgcolor='#FF9900';
	else if($timediff>10)
		$bgcolor='#FFFF77';
	else if($timediff>0)
		$bgcolor='#66FF99';
	else
		$bgcolor='#FFFFFF';	
}
	
//@@@	
echo '<tr bgcolor="'.$bgcolor.'" onclick="toggle(this)">'.'<td width="50">'.'<a href="#bottom" onmouseover="" value='.$row['memo_code'].' onclick="showUser(this)">'.'Details'.'</a>';
echo '<td width="70">'.$row['memo_code'].'</td><td width="50">'.$row['priority'].'</td><td width="150">'.$issued_to.'</td><td width="70">'.dateconvert($row['issued_date']).'</td><td width="150">'.$created_by.'</td><td width="110">'.$dept_name.'</td><td width="65">'.$row['status'].'</td><td>'.$row['subject'].'</td></tr>';
}
echo '<tr><td colspan="9"><b>Total No. Of Records : '.$total.'</b></td></tr>';


?>
