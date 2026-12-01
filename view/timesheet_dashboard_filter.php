<?php
include('../model/Model.php');


$status=$_GET['id1'];
$from_date=$_GET['id2'];
$to_date=$_GET['id3'];
$department=$_GET['id4'];
$emp_no=$_GET['id5'];
$frm_time=$_GET['id6'];
$t_time=$_GET['id7'];
$client=$_GET['id8'];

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
}

$total_minutes = 0;
$total_hours = 0;

$qry="select * from daily_timesheet_entry where";

if($status!='All')
{ $qry=$qry." status='".$status."'";}
else
{ $qry=$qry." 1 ";}


if($department!='All')
{ $qry=$qry." and dept_no='".$department."'";}
else
{ $qry=$qry." and 1 ";}

if($emp_no!='All')
{ $qry=$qry." and emp_id='".$emp_no."'";}
else
{ $qry=$qry." and 1 ";}

$qry=$qry." and date between '".$from_date."' and '".$to_date."'";

//echo "query".$qry;

$sq = mysql_query("$qry");

$total =0;
$from_time = '';
$to_time = '';
while($row1 = mysql_fetch_assoc($sq))
{

$sq_emp = mysql_query("select * from emp where emp_no='$row1[emp_id]'");
while($r_emp = mysql_fetch_assoc($sq_emp))
{
  $emp_name = $r_emp['emp_name'];
}


date_default_timezone_set('Asia/Calcutta');


if($frm_time != '')
{
$from_time = strtotime($row1['date'].' '.$frm_time);
}
if($t_time != '')
{
$to_time = strtotime($row1['date'].' '.$t_time);
}


$q1 = "select * from daily_timesheet_entry_lines where timesheet_id='$row1[timesheet_id]'";
if($client == 'all')
{
  $q1 = $q1." and 1";
}
else
{
  $q1 = $q1." and client_id='$client'";
}


if($from_time != '')
{
//$sq2 = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$row1[timesheet_id]' AND start_time between '".$from_time."' and '".$to_time."'");
$q1 = " AND start_time between '".$from_time."' and '".$to_time."'";
}


$sq2 = mysql_query($q1);

while($row2 = mysql_fetch_assoc($sq2))
{
if($row2['end_time'] == '')
{
  $endtime = time();
}
else
{
  $endtime = $row2['end_time'];
}



$sq3 = mysql_query("select * from customer_master where cust_code='$row2[client_id]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$sq4 = mysql_query("select * from dept where dept_no='$row2[dept_id]'");
while($row4 = mysql_fetch_assoc($sq4))
{
$sq5 = mysql_query("select * from tasks where task_id='$row2[task_id]'");
while($row5 = mysql_fetch_assoc($sq5))
{


$timediff = get_time_ago($row2['start_time'], $endtime);

if($timediff < 60)
{
 $total_minutes = $total_minutes + intval($timediff);
 $timediff = intval($timediff)." Minutes";
}
else
{
//$timediff = $timediff / 60;
//$timediff = intval($timediff)." Hours";
  $timediffhr = $timediff / 60;
  $timediff = intval($timediffhr)." Hrs"; 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
  $total_hours = $total_hours + $timediff;
  if($t != 0)
  {
    $total_minutes = $total_minutes + $t;
    $timediff = $timediff." ".$t." Min";
  }
}

//$timediffseconds = $outtime - $row2['start_time'];

$start_time = date('h:i a', $row2['start_time']);
$end_time = date('h:i a', $endtime);
//'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id']."@".$row2['timesheet_line_no'].' onclick="showUser(this)">'.'Details'.'</a>'
 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="105">'.$emp_name.'</td>'.'<td>'.$row1['date'].'</td>'.'<td width="160">'.$row3['cust_name'].'</td>'.'<td width="100">'.$row4['dept_name'].'</td>'.'<td width="110">'.$row5['task_name'].'</td>'.'<td style="text-align:right">'.$start_time.'</td>'.'<td style="text-align:right">'.$end_time.'</td>'.'<td>'.$timediff.'</td>'.'<td width="40">'.$row2['year'].'</td>'.'<td width="40">'.$row2['period'].'</td>'.'<td width="40">'.$row2['remark'].'</td>'.'<td>'.$row2['status'].'</td>'.'</tr>';
}

}
}
}
 
}  
//echo '<tr><td colspan="13"><b>Total No. Of Records : '.$total.'</b></td></tr>';

if($total_minutes > 60)
{
  $hr = $total_minutes/60;
  $total_hours = $total_hours + intval($hr);
  $total_minutes = $total_minutes - (intval($hr)*60);
}
?>
<tr><td colspan="12"><b>Total Time Worked: </b><?php echo $total_hours." Hrs ".$total_minutes." Min "; ?></td></tr>
<?php

?>

