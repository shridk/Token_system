<?php
include('../model/Model.php');


if(isset($_GET['id1']))
{
$status=$_GET['id1'];
$_SESSION['status'] = $status;
}

if(isset($_GET['id2']))
{
$department=$_GET['id2'];
$_SESSION['department'] = $department;
}

if(isset($_GET['id3']))
{
$client=$_GET['id3'];
$_SESSION['client'] = $client;
}

if(isset($_GET['id4']))
{
$type_ct=$_GET['id4'];
$_SESSION['type_ct'] = $type_ct;
}

if(isset($_GET['id5']))
{
$from_date=$_GET['id5'];
$_SESSION['from_date'] = $from_date;
}

if(isset($_GET['id6']))
{
$to_date=$_GET['id6'];
$_SESSION['to_date'] = $to_date;
}

if(isset($_GET['id7']))
{
$attended_by=$_GET['id7'];
$_SESSION['attended_by'] = $attended_by;
}

if(isset($_GET['id8']))
{
$from_time=$_GET['id8'];
$_SESSION['from_time'] = $from_time;
}

if(isset($_GET['id9']))
{
$to_time=$_GET['id9'];
$_SESSION['to_time'] = $to_time;
}


$status = $_SESSION['status'];
$department = $_SESSION['department'];
$client = $_SESSION['client'];
$type_ct = $_SESSION['type_ct'];
$from_date = $_SESSION['from_date'];
$to_date = $_SESSION['to_date'];
$attended_by = $_SESSION['attended_by'];
$from_time = $_SESSION['from_time'];
$to_time = $_SESSION['to_time'];

/*
$status=$_GET['id1'];
$department=$_GET['id2'];
$client=$_GET['id3'];
$type_ct=$_GET['id4'];
$from_date=$_GET['id5'];
$to_date=$_GET['id6'];
$attended_by=$_GET['id7'];
*/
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

$qry="select * from client_info where";

/*if($status!='All')
{ $qry=$qry." status='".$status."'";}
else
{ $qry=$qry." 1 ";}
*/
if($status!='All')
{
	if ($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
	{	$qry=$qry." generic_status='".$status."'";	}
	else
	{	$qry=$qry." status='".$status."'";		}
}
else
{
	$qry=$qry." 1 ";
}



if($department!='All')
{ $qry=$qry." and department='".$department."'";}
else
{ $qry=$qry." and 1 ";}

if($client!='All')
{ $qry=$qry." and client_name='".$client."'";}
else
{ $qry=$qry." and 1 ";}

if($type_ct!='All')
{ $qry=$qry." and client_type='".$type_ct."'";}
else
{ $qry=$qry." and 1 ";}

if ($from_time!='' && $to_time!='')
{
    if($type_ct == 'Outside Visit')
	{
	    date_default_timezone_set('Europe/Dublin');
	}
	else
	{
		date_default_timezone_set('Asia/Calcutta');
	}

	$converted_from_time = strtotime($from_date.' '.$from_time);
	$converted_to_time = strtotime($to_date.' '.$to_time);
	if ($converted_from_time<=$converted_to_time)
	{	$qry=$qry." and (in_time>='".$converted_from_time."' and in_time<='".$converted_to_time."')";	}
	else
	{ echo "<tr><td colspan='13'><h2><font color='#FF0000'><center>Please select proper from and to time!!!</center></font></h2></td></tr>"; exit(0); }
}


if($attended_by!='All')
{ $qry=$qry." and attended_by='".$attended_by."'";}
else
{ $qry=$qry." and 1 ";}

$qry=$qry." and date between '".$from_date."' and '".$to_date."'";

//echo "query".$qry;

$sq = mysql_query("$qry order by in_time desc");

$total =0;
$assigned_to = '';

while($row = mysql_fetch_assoc($sq))
{



$sq3 = mysql_query("select emp_name from emp where emp_no='$row[assigned_to]'");
$ro3 = mysql_fetch_assoc($sq3);	

$assigned_to = $ro3['emp_name'];

$outtime = $row['out_time'];
		
  if($row['status'] != 'Complete' && $row['client_type'] != 'Outside Visit')
		{
		   $outtime = strtotime('now');
		}
		else if($row['client_type'] == 'Outside Visit' && $row['out_time'] == '')
		{
		   $outtime = strtotime('now');
		}
		date_default_timezone_set('Asia/Calcutta');

	    if($row['client_type'] != 'Outside Visit')
		{
   			date_default_timezone_set('Asia/Calcutta');
			$intime = date('h:i a', $row['in_time']);
			$outtim = date('h:i a', $outtime);
		}
		else if($row['client_type'] == 'Outside Visit' && $row['out_time'] == '')
		{
			//date_default_timezone_set('Europe/Dublin');
			date_default_timezone_set('Asia/Calcutta');
		     $intime = date('h:i a', $row['in_time']);
			// $row['in_time'] = $row['in_time'] - 19800;
		     date_default_timezone_set('Asia/Calcutta');
			 $outtim = date('h:i a', $outtime);
			// $outtime = $outtime - 19080;
		}
		else if($row['client_type'] == 'Outside Visit' && $row['out_time'] != '')
		{
		     date_default_timezone_set('Asia/Calcutta');
		     $intime = date('h:i a', $row['in_time']);
		     $outtim = date('h:i a', $outtime);
		}
		
		
	//19080
$timediff = get_time_ago($row['in_time'], $outtime);

if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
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


$timediffseconds = $outtime - $row['in_time'];

	if($timediffseconds >= 600 && $timediffseconds < 1800)
		{	$bgcolor='#FF7777';	}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{	$bgcolor='#FF9900';	}
		else if($timediffseconds < 600)
		{	$bgcolor='#66FF99';	}
		else if($timediffseconds >= 2400)
		{	$bgcolor='#FF8888';	}
//@@@
 /*echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="">'.'<a href="#bottom" value="'.$row['token_no'].'" onclick="showTokenDetails(this)">'.'Details'.'</a>'.'</td>';
 echo '<td width="40">'.$row['token_no'].'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">';
 if ($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
 		echo $row['generic_status'];
 else
  		echo $row['status'];
 echo '</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';*/
 
 if($status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
 {
	if($row['status']=='Complete' && ($row['generic_status']=='Approved By HOD' || $row['generic_status']=='Approved By Manager' || $row['generic_status']=='Approved By GM' || $row['generic_status']=='Authorized By Admin')) 
 	echo '<tr bgcolor="'.$bgcolor.'" onclick="toggle(this)">'.'<td width="">'.'<a href="#bottom" value="'.$row['token_no'].'" onclick="showTokenDetails(this)">'.'Details'.'</a>'.'</td>'.'<td width="40">'.$row['token_no'].'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['generic_status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
	$total=$total+1;
 }
 elseif($row['status']=='Complete' && $row['generic_status']=='')
 {
 	echo '<tr bgcolor="'.$bgcolor.'" onclick="toggle(this)">'.'<td width="">'.'<a href="#bottom" value="'.$row['token_no'].'" onclick="showTokenDetails(this)">'.'Details'.'</a>'.'</td>'.'<td width="40">'.$row['token_no'].'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
	$total=$total+1;
 } 
 elseif($row['status']!='Complete' && $row['generic_status']=='')
 {
 	echo '<tr bgcolor="'.$bgcolor.'" onclick="toggle(this)">'.'<td width="">'.'<a href="#bottom" value="'.$row['token_no'].'" onclick="showTokenDetails(this)">'.'Details'.'</a>'.'</td>'.'<td width="40">'.$row['token_no'].'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
	$total=$total+1;
 }
 
 $assigned_to = ''; 
 $outtime = '';
}  
  
echo '<tr><td colspan="14"><b>Total No. Of Records : '.$total.'</b></td></tr>';

?>

