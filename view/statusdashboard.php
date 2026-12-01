<?php
include('../model/Model.php');
if(isset($_GET['id']))
{
$id = $_GET['id'];
$_SESSION['statusval'] = $id;
}

if(isset($_GET['id1']))
{
$id1 = $_GET['id1'];
$_SESSION['deptval'] = $id1;
}

if(isset($_GET['id2']))
{
$id2 = $_GET['id2'];
$_SESSION['fromdateval'] = $id2;
}

if(isset($_GET['id3']))
{
$id3 = $_GET['id3'];
$_SESSION['todateval'] = $id3;
}

if(isset($_GET['id4']))
{
$id4 = $_GET['id4'];
$_SESSION['client'] = $id4;
}

if(isset($_GET['id5']))
{
$id5 = $_GET['id5'];
$_SESSION['client_type'] = $id5;
}

$id = $_SESSION['statusval'];
$id1 = $_SESSION['deptval'];
$id2 = $_SESSION['fromdateval'];
$id3 = $_SESSION['todateval'];
$id4 = $_SESSION['client'];
$id5 = $_SESSION['client_type'];


$assigned_to = '';
?>
<font color="#000000">
<table id="tblDisplay2" width="940">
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
if($id5 == 'all')
{
if($id4 == 'all')
{
if($id2 == 'all')
{
if($id == 'all' && $id1 == 'all')
{
$sq = mysql_query("select * from client_info where date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{

$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
        $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);	
$timediffseconds = $outtime - $row['in_time'];
		date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		
	
			if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="80" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
}
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id != 'all' && $id1 == 'all')
{
 $sq = mysql_query("select * from client_info where status='$id' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


	
		
		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="80" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="80" style="text-align:center">'.$row['status'].'</td>'.'<td width="80" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
//////////////////////////////////////////////////////////////////////////////////////
else if($id == 'all' && $id1 != 'all')
{
 $sq = mysql_query("select * from client_info where department='$id1' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="80">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}

////////////////////////////////////////////////////////////////////////////////////////////////////////

else
{
 $sq = mysql_query("select * from client_info where department='$id1' and status='$id' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);

	$timediffseconds = $outtime - $row['in_time'];
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else
{

if($id == 'all' && $id1 == 'all')
{

$sq = mysql_query("select * from client_info where date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{

$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
        $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);	
$timediffseconds = $outtime - $row['in_time'];
		date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


			if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
}
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id != 'all' && $id1 == 'all')
{
 $sq = mysql_query("select * from client_info where status='$id' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
//////////////////////////////////////////////////////////////////////////////////////
else if($id == 'all' && $id1 != 'all')
{
 $sq = mysql_query("select * from client_info where department='$id1' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}

////////////////////////////////////////////////////////////////////////////////////////////////////////

else
{
 $sq = mysql_query("select * from client_info where department='$id1' and status='$id' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);

	$timediffseconds = $outtime - $row['in_time'];
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
} 
}
}

//////////////////////
/////////////////////
/////////////////////
/////////////////////
else
{
if($id2 == 'all')
{
if($id == 'all' && $id1 == 'all')
{
$sq = mysql_query("select * from client_info where client_name='$id4' AND date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{

$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
        $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);	
$timediffseconds = $outtime - $row['in_time'];
		date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		
	
			if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
}
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id != 'all' && $id1 == 'all')
{
 $sq = mysql_query("select * from client_info where status='$id' and client_name='$id4' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


	
		
			if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
//////////////////////////////////////////////////////////////////////////////////////
else if($id == 'all' && $id1 != 'all')
{
 $sq = mysql_query("select * from client_info where department='$id1' and client_name='$id4' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}

////////////////////////////////////////////////////////////////////////////////////////////////////////

else
{
 $sq = mysql_query("select * from client_info where department='$id1' and client_name='$id4' and status='$id' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);

	$timediffseconds = $outtime - $row['in_time'];
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else
{

if($id == 'all' && $id1 == 'all')
{

$sq = mysql_query("select * from client_info where client_name='$id4' AND date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{

$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
        $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);	
$timediffseconds = $outtime - $row['in_time'];
		date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


			if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
}
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id != 'all' && $id1 == 'all')
{
 $sq = mysql_query("select * from client_info where status='$id' and client_name='$id4' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
//////////////////////////////////////////////////////////////////////////////////////
else if($id == 'all' && $id1 != 'all')
{
 $sq = mysql_query("select * from client_info where department='$id1' and client_name='$id4' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}

////////////////////////////////////////////////////////////////////////////////////////////////////////

else
{
 $sq = mysql_query("select * from client_info where department='$id1' and client_name='$id4' and status='$id' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);

	$timediffseconds = $outtime - $row['in_time'];
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
} 
}

}
}
////////////
////////////
///////////
////////////
////////////
////////////
////////////
//////////////
else
{
if($id4 == 'all')
{
if($id2 == 'all')
{
if($id == 'all' && $id1 == 'all')
{
$sq = mysql_query("select * from client_info where client_type='$id5' AND date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{

$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
        $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);	
$timediffseconds = $outtime - $row['in_time'];
		date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		
	
			if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
}
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id != 'all' && $id1 == 'all')
{

 $sq = mysql_query("select * from client_info where client_type='$id5' and status='$id' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


	
		
		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
//////////////////////////////////////////////////////////////////////////////////////
else if($id == 'all' && $id1 != 'all')
{

 $sq = mysql_query("select * from client_info where client_type='$id5' and department='$id1' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}

////////////////////////////////////////////////////////////////////////////////////////////////////////

else
{

 $sq = mysql_query("select * from client_info where client_type='$id5' and department='$id1' and status='$id' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);

	$timediffseconds = $outtime - $row['in_time'];
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else
{

if($id == 'all' && $id1 == 'all')
{

$sq = mysql_query("select * from client_info where  client_type='$id5' AND date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{

$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
        $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);	
$timediffseconds = $outtime - $row['in_time'];
		date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


			if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
}
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id != 'all' && $id1 == 'all')
{
 $sq = mysql_query("select * from client_info where client_type='$id5' AND status='$id' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
//////////////////////////////////////////////////////////////////////////////////////
else if($id == 'all' && $id1 != 'all')
{
 $sq = mysql_query("select * from client_info where client_type='$id5' and department='$id1' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}

////////////////////////////////////////////////////////////////////////////////////////////////////////

else
{
 $sq = mysql_query("select * from client_info where client_type='$id5' and department='$id1' and status='$id' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);

	$timediffseconds = $outtime - $row['in_time'];
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
} 
}
}

//////////////////////
/////////////////////
/////////////////////
/////////////////////
else
{
if($id2 == 'all')
{
if($id == 'all' && $id1 == 'all')
{
$sq = mysql_query("select * from client_info where client_type='$id5' and client_name='$id4' AND date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{

$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
        $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);	
$timediffseconds = $outtime - $row['in_time'];
		date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		
	
			if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
}
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id != 'all' && $id1 == 'all')
{
 $sq = mysql_query("select * from client_info where client_type='$id5' and status='$id' and client_name='$id4' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


	
		
			if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
//////////////////////////////////////////////////////////////////////////////////////
else if($id == 'all' && $id1 != 'all')
{
 $sq = mysql_query("select * from client_info where client_type='$id5' and department='$id1' and client_name='$id4' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}

////////////////////////////////////////////////////////////////////////////////////////////////////////

else
{
 $sq = mysql_query("select * from client_info where client_type='$id5' and department='$id1' and client_name='$id4' and status='$id' and date<='".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);

	$timediffseconds = $outtime - $row['in_time'];
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else
{

if($id == 'all' && $id1 == 'all')
{

$sq = mysql_query("select * from client_info where client_type='$id5' and client_name='$id4' AND date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{

$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
        $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);	
$timediffseconds = $outtime - $row['in_time'];
		date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


			if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
}
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($id != 'all' && $id1 == 'all')
{
 $sq = mysql_query("select * from client_info where client_type='$id5' and status='$id' and client_name='$id4' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}
//////////////////////////////////////////////////////////////////////////////////////
else if($id == 'all' && $id1 != 'all')
{
 $sq = mysql_query("select * from client_info where client_type='$id5' and department='$id1' and client_name='$id4' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
       if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);
$timediffseconds = $outtime - $row['in_time'];
	
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
}

////////////////////////////////////////////////////////////////////////////////////////////////////////

else
{
 $sq = mysql_query("select * from client_info where client_type='$id5' and department='$id1' and client_name='$id4' and status='$id' and date between '".$id2."' and '".$id3."' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
 $outtime = $row['out_time'];
		
        if($row['status'] != 'Complete')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);

	$timediffseconds = $outtime - $row['in_time'];
date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);


if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}


		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{
 echo '<tr bgcolor="#FF9900" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		//else if($timediff < 30)
		else if($timediffseconds < 600)
		{
 echo '<tr bgcolor="#66FF99" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		else if($timediffseconds >= 2400)
		{
 echo '<tr bgcolor="#FF8888" onclick="toggle(this)">'.'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		}
		$assigned_to = '';
		$timediffseconds = 0;
	}
} 
}

}
}

?>
</table>
</font>
