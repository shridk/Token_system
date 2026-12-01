<?php
function dateconvert_for_notice($regis_date) 
{
if($regis_date=='')
{
return $regis_date;
}
else
{
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
return $regis_date;
}
}	
include('../model/Model.php');

$dept = $_GET['id1'];
$from_date = $_GET['id2'];
$to_date = $_GET['id3'];
$column_name = $_GET['id4'];
$cmb_subject = $_GET['id5'];
$status = $_GET['id6'];
$total =0;


if($status == 'Seen')
{
$sq_seen = mysql_query("select notice_id from seen_notice where emp_no='$_SESSION[emp_number]'");
while($r_seen = mysql_fetch_assoc($sq_seen))
{
$qry = "select * from notice_master where notice_id='$r_seen[notice_id]' and";

if($dept!='all')
{ $qry=$qry." department_id ='".$dept."'";}
else
{ $qry=$qry." 1 ";}

if($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager')
{
		if($column_name!='all')
		{ $qry=$qry." and (".$column_name." between '$from_date' and '$to_date')"; }
		else
		{ $qry=$qry." and 1 ";}
		}
else
{
		$qry=$qry." and (curdate() between start_date and end_date) and view_status='Enabled'";
}
if($cmb_subject!='all')
{ $qry=$qry." and subject  like '%".$cmb_subject."%'";}
else
{ $qry=$qry." and 1 ";}




$sq = mysql_query("$qry");

while($row = mysql_fetch_assoc($sq))
{
$total=$total+1;
if ($row['department_id']=='General Notice')
{	$department_name = 'General Notice';	}
else
{
	$sq3 = mysql_query("select dept_name from dept where dept_no='$row[department_id]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$department_name = $ro3['dept_name'];
}

$sq3 = mysql_query("select emp_name from emp where emp_no='$row[created_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$emp_name = $ro3['emp_name'];

echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['notice_id'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="80">'.$row['notice_id'].'</td>'.'<td width="100">'.$department_name.'</td>'.'<td width="70">'.dateconvert_for_notice($row['start_date']).'</td>'.'<td width="160">'.$emp_name.'</td>'.'<td>'.$row['subject'].'</td>'.'</tr>';
}
}
}
///////////////////////// End of Seen if /////////////////////////////////////////
else if($status == 'Unseen')
{

$qry = "select * from notice_master where";

if($dept!='all')
{ $qry=$qry." department_id ='".$dept."'";}
else
{ $qry=$qry." 1 ";}

if($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager')
{
		if($column_name!='all')
		{ $qry=$qry." and (".$column_name." between '$from_date' and '$to_date')"; }
		else
		{ $qry=$qry." and 1 ";}
		}
else
{
		$qry=$qry." and (curdate() between start_date and end_date) and view_status='Enabled'";
}
if($cmb_subject!='all')
{ $qry=$qry." and subject  like '%".$cmb_subject."%'";}
else
{ $qry=$qry." and 1 ";}





$sq = mysql_query("$qry");
$total =0;
while($row = mysql_fetch_assoc($sq))
{

$sq_seen = mysql_query("select * from seen_notice where notice_id='$row[notice_id]' and emp_no='$_SESSION[emp_number]'");

if(mysql_num_rows($sq_seen) == 0)
{
$total=$total+1;
if ($row['department_id']=='General Notice')
{	$department_name = 'General Notice';	}
else
{
	$sq3 = mysql_query("select dept_name from dept where dept_no='$row[department_id]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$department_name = $ro3['dept_name'];
}

$sq3 = mysql_query("select emp_name from emp where emp_no='$row[created_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$emp_name = $ro3['emp_name'];

echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['notice_id'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="80">'.$row['notice_id'].'</td>'.'<td width="100">'.$department_name.'</td>'.'<td width="70">'.dateconvert_for_notice($row['start_date']).'</td>'.'<td width="160">'.$emp_name.'</td>'.'<td>'.$row['subject'].'</td>'.'</tr>';
}
}
}
///////////////////////// End of UnSeen if /////////////////////////////////////////

else
{

$qry = "select * from notice_master where";

if($dept!='all')
{ $qry=$qry." department_id ='".$dept."'";}
else
{ $qry=$qry." 1 ";}

if($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager')
{
		if($column_name!='all')
		{ $qry=$qry." and (".$column_name." between '$from_date' and '$to_date')"; }
		else
		{ $qry=$qry." and 1 ";}
		}
else
{
		$qry=$qry." and (curdate() between start_date and end_date) and view_status='Enabled'";
}
if($cmb_subject!='all')
{ $qry=$qry." and subject  like '%".$cmb_subject."%'";}
else
{ $qry=$qry." and 1 ";}


if($status!='all')
{ $qry=$qry." and status='$status'";}
else
{ $qry=$qry." and 1 ";}


$sq = mysql_query("$qry");
$total =0;
while($row = mysql_fetch_assoc($sq))
{
$total=$total+1;
if ($row['department_id']=='General Notice')
{	$department_name = 'General Notice';	}
else
{
	$sq3 = mysql_query("select dept_name from dept where dept_no='$row[department_id]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$department_name = $ro3['dept_name'];
}

$sq3 = mysql_query("select emp_name from emp where emp_no='$row[created_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$emp_name = $ro3['emp_name'];

echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['notice_id'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="80">'.$row['notice_id'].'</td>'.'<td width="100">'.$department_name.'</td>'.'<td width="70">'.dateconvert_for_notice($row['start_date']).'</td>'.'<td width="160">'.$emp_name.'</td>'.'<td>'.$row['subject'].'</td>'.'</tr>';
}

}

echo '<tr><td colspan="10"><b>Total No. Of Records : '.$total.'</b></td></tr>';

?>
