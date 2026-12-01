<?php include("../model/Model.php");?>
<html>
<body>


<?php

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
								
$id1 = $_GET['id1'];
$id2 = $_GET['id2'];
$id3 = $_GET['id3'];
$id4 = $_GET['id4'];	

date_default_timezone_set('Asia/Calcutta');
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if($id1 == 'all' && $id2 == 'all')
{
//echo "id1=all id2=all";

$sq1 = mysql_query("select * from daily_timesheet_entry where date between '".$id3."' and '".$id4."'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from  daily_timesheet_entry_lines where timesheet_id='$row1[timesheet_id]'");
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
  if($t != 0)
  {
    $timediff = $timediff." ".$t." Min";

  }
}

//$timediffseconds = $outtime - $row2['start_time'];

$start_time = date('h:i a', $row2['start_time']);
$end_time = date('h:i a', $endtime);

 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id']."@".$row2['timesheet_line_no'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="150">'.$row3['cust_name'].'</td>'.'<td width="75">'.$row4['dept_name'].'</td>'.'<td width="100">'.$row5['task_name'].'</td>'.'<td width="40" style="text-align:right">'.$start_time.'</td>'.'<td width="50" style="text-align:right">'.$end_time.'</td>'.'<td width="50">'.$timediff.'</td>'.'<td width="90">'.$row2['status'].'</td>'.'</tr>';
}
}
}
}
}
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id1 == 'all' && $id2 != 'all')
{
//echo "id =all id2!=all";

	
$sq1 = mysql_query("select * from daily_timesheet_entry where status='$id2' AND date between '".$id3."' and '".$id4."'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from  daily_timesheet_entry_lines where timesheet_id='$row1[timesheet_id]'");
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
  if($t != 0)
  {
    $timediff = $timediff." ".$t." Min";

  }
}

//$timediffseconds = $outtime - $row2['start_time'];

$start_time = date('h:i a', $row2['start_time']);
$end_time = date('h:i a', $endtime);

 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="150">'.$row3['cust_name'].'</td>'.'<td width="75">'.$row4['dept_name'].'</td>'.'<td width="100">'.$row5['task_name'].'</td>'.'<td width="40" style="text-align:right">'.$start_time.'</td>'.'<td width="50" style="text-align:right">'.$end_time.'</td>'.'<td width="50">'.$timediff.'</td>'.'<td width="90">'.$row2['status'].'</td>'.'</tr>';
}

}
}
}
}
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id1 != 'all' && $id2 == 'all')
{
//echo "id!=all id=all";
								

$sq1 = mysql_query("select * from daily_timesheet_entry where emp_id='$id1' AND date between '".$id3."' and '".$id4."'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from  daily_timesheet_entry_lines where timesheet_id='$row1[timesheet_id]'");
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
  if($t != 0)
  {
    $timediff = $timediff." ".$t." Min";

  }
}

//$timediffseconds = $outtime - $row2['start_time'];

$start_time = date('h:i a', $row2['start_time']);
$end_time = date('h:i a', $endtime);

 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="150">'.$row3['cust_name'].'</td>'.'<td width="75">'.$row4['dept_name'].'</td>'.'<td width="100">'.$row5['task_name'].'</td>'.'<td width="40" style="text-align:right">'.$start_time.'</td>'.'<td width="50" style="text-align:right">'.$end_time.'</td>'.'<td width="50">'.$timediff.'</td>'.'<td width="90">'.$row2['status'].'</td>'.'</tr>';
}
}
}
}
}

}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id1 != 'all' && $id2 != 'all')
{
//echo "id1!=all id2!=all";
							
$sq1 = mysql_query("select * from daily_timesheet_entry where emp_id='$id1' AND status='$id2' AND date between '".$id3."' and '".$id4."'");
while($row1 = mysql_fetch_assoc($sq1))
{

$sq2 = mysql_query("select * from  daily_timesheet_entry_lines where timesheet_id='$row1[timesheet_id]'");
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
  if($t != 0)
  {
    $timediff = $timediff." ".$t." Min";

  }
}

//$timediffseconds = $outtime - $row2['start_time'];

$start_time = date('h:i a', $row2['start_time']);
$end_time = date('h:i a', $endtime);

 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="150">'.$row3['cust_name'].'</td>'.'<td width="75">'.$row4['dept_name'].'</td>'.'<td width="100">'.$row5['task_name'].'</td>'.'<td width="40" style="text-align:right">'.$start_time.'</td>'.'<td width="50" style="text-align:right">'.$end_time.'</td>'.'<td width="50">'.$timediff.'</td>'.'<td width="90">'.$row2['status'].'</td>'.'</tr>';
}
}
}
}
}


}
?>
</body>
</html>