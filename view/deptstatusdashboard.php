<?php										
include('../model/Model.php');
$id = $_GET['id'];

?>

<table id="tblDisplay2" width="750">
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




if($id == 'all')
{

$sq = mysql_query("select * from client_info order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
        $outtime = $row['out_time'];
		
        if($row['out_time'] == '')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);	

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


		if($timediff >= 30 && $timediff < 60)	
		{	
 echo '<tr bgcolor="#DE646A" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="150">'.$row['date'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
        }
		//else if($timediff >= 60)
		else if($timediff >= 1 && $timediff<2)
		{
 echo '<tr bgcolor="#f7fa1c" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="150">'.$row['date'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
		}
		//else if($timediff < 30)
		else if($timediff <= 1)
		{
 echo '<tr bgcolor="#6afb5e" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="150">'.$row['date'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
		}
		else if($timediff >= 2)
		{
 echo '<tr bgcolor="#fb3b3b" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="150">'.$row['date'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
		}
		else
		{
 echo '<tr bgcolor="#A5D1AD" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="150">'.$row['date'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';

		}
}
}
else
{
 $sq = mysql_query("select * from client_info where department='$id' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
 $outtime = $row['out_time'];
		
        if($row['out_time'] == '')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);

	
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


		if($timediff >= 30 && $timediff < 60)	
		{	
 echo '<tr bgcolor="#DE646A" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="150">'.$row['date'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
        }
		//else if($timediff >= 60)
		else if($timediff >= 1 && $timediff<2)
		{
 echo '<tr bgcolor="#f7fa1c" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="150">'.$row['date'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
		}
		//else if($timediff < 30)
		else if($timediff <= 1)
		{
 echo '<tr bgcolor="#6afb5e" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="150">'.$row['date'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
		}
		else if($timediff >= 2)
		{
 echo '<tr bgcolor="#fb3b3b" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="150">'.$row['date'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
		}
		else
		{
 echo '<tr bgcolor="#F7526A" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="150">'.$row['date'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';

		}
	}
}

?>
</table>
