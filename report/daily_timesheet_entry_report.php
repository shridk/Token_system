<?php include("../model/Model.php"); 
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;
$tot = 0;
$str = '';
$totamt = 0;
//Table with 20 rows and 4 columns

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Daily Timesheet Entry',0,1,'C');

?>

            							  
<?php
$date = date("Y-m-d");
$date1 = date('d-M-y', strtotime($date)); 

?>
<?php
$sql1 = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
while($ro1 = mysql_fetch_assoc($sql1))
{

$emp_name = $ro1['emp_name'];

}
?>

<?php

$pdf->SetFont('Arial','',9);
$pdf->Cell(190,6,'',0,1,'C');
$pdf->SetWidths(array(45,50,45,50));
$pdf->Row(array('Employee ID',$_SESSION['emp_number'], 'Employee Name',$emp_name));
$pdf->Row(array('Date', $date1, 'Day', date('l', strtotime($date))));
$pdf->Cell(190,6,'',0,1,'C');
$pdf->SetFont('Arial','B',11);
$pdf->SetWidths(array(190));
$pdf->Cell(190,6,'Timesheet Dashboard',0,1,'C');
$pdf->SetWidths(array(30,30,20,20,20,20,15,15,20));
$pdf->Row(array('Client Name','Department','Task','Start Time','End Time','Elapsed Time','Year','Period','Status'));
$pdf->SetWidths(array(30,30,20,20,20,20,15,15,20));
?>


<?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>


<?php
$current_date = date('Y-m-d');
$sq_timesheet = mysql_query("select * from daily_timesheet_entry where emp_id='$_SESSION[emp_number]' and date='$current_date' and status!='Created'");
if($r_timesheet = mysql_fetch_assoc($sq_timesheet))
{
?>

<?php
}
else
{
?>

<?php
}
?>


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
								
$current_date = date('Y-m-d'); 
$total_minutes = 0;
$total_hours = 0;
$correctn_remark = '';

$sq1 = mysql_query("select * from daily_timesheet_entry where emp_id='$_SESSION[emp_number]' and date='$current_date'");
while($row1 = mysql_fetch_assoc($sq1))
{

$correctn_remark = $row1['correction_remark'];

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

 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id']."@".$row2['timesheet_line_no'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="158">'.$row3['cust_name'].'</td>'.'<td width="83">'.$row4['dept_name'].'</td>'.'<td width="140">'.$row5['task_name'].'</td>'.'<td width="67" style="text-align:right">'.$start_time.'</td>'.'<td width="73" style="text-align:right">'.$end_time.'</td>'.'<td width="85">'.$timediff.'</td>'.'<td width="77">'.$row2['year'].'</td>'.'<td width="82">'.$row2['period'].'</td>'.'<td width="">'.$row2['status'].'</td>'.'</tr>';
$pdf->SetFont('Arial','',9);

$pdf->Row(array($row3['cust_name'],$row4['dept_name'] ,$row5['task_name'] , $start_time, $end_time, $timediff , $row2['year'],$row2['period'] , $row2['status']));

 }

}
}
}
}

if($total_minutes > 60)
{
  $hr = $total_minutes/60;
  $total_hours = $total_hours + intval($hr);
  //$total_minutes = $total_minutes - 60;
  $total_minutes = $total_minutes - (intval($hr) * 60);
}

?>


<?php
 
 $pdf->SetWidths(array(30,160));
 
$pdf->Row(array('Total Time Worked:',$total_hours." Hrs ".$total_minutes." Min "));

?>

<?php  
//////////////////////////// Code To Display Login Time ///////////////////////////////////////     

$today_date = date('Y-m-d');
$current_time = time();
//$logged_in_time = '';
print_r($_SESSION['emp_number']);
echo "select * from login where emp_no='$_SESSION[emp_number]' and date='$today_date'";
$sq_timesheet = mysql_query("select * from daily_timesheet_entry where emp_id='$_SESSION[emp_number]' and date='$current_date'");
if($r_timesheet = mysql_fetch_assoc($sq_timesheet))
{      
  $sq_login = mysql_query("select * from login where emp_no='$_SESSION[emp_number]' and date='$today_date'");
  while($r_login = mysql_fetch_assoc($sq_login))
  {
  
    $logged_in_time1 = $r_login['first_login_time'];
  	if($r_timesheet['status']=='Created')
  	{
    		$time_till_now = get_time_ago($r_login['first_login_time'], $current_time);
			
	} 
	else
	{
	      $sq_timesheet_lines = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$r_timesheet[timesheet_id]' order by timesheet_line_no");
			while($r_timesheet_lines = mysql_fetch_assoc($sq_timesheet_lines))
			{   
			     $last_end_time = $r_timesheet_lines['end_time'];
			}
			$time_till_now = get_time_ago($r_login['first_login_time'], $last_end_time);
    }
  }
}
//else if(mysql_num_rows($sq_timesheet) == 0)
else
{
  $sq_login = mysql_query("select * from login where emp_no='$_SESSION[emp_number]' and date='$today_date'");
  while($r_login = mysql_fetch_assoc($sq_login))
  {
    		 $time_till_now = get_time_ago($r_login['first_login_time'], $current_time);
			 $logged_in_time = $r_login['first_login_time'];
			
  }
}
 
$time_till_now = 0;
if($time_till_now < 60)
{
 $time_till_now = intval($time_till_now)." Minutes";
}
else
{
  $timediffhr = $time_till_now / 60;
  $time_till_now = intval($timediffhr)." Hrs"; 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
  if($t != 0)
  {
    $time_till_now = $time_till_now." ".$t." Min";
  }

}

date_default_timezone_set('Asia/Calcutta');
//date_format
//DATE_FORMAT(NOW(),'%b %d %Y %h:%i %p')
//date('h:i a',$logged_in_time) 
echo '<tr>'.'<td>'.'<b>'."Logged In Time : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_logged_in_time" id="txt_logged_in_time" value="'.date('h:i a',$logged_in_time).'" disabled="disabled" />'.'</td>'.'</tr>';

echo '<tr>'.'<td>'.'<b>'."Total Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_time_till_now" id="txt_time_till_now" value="'.$time_till_now.'" disabled="disabled" />'.'</td>'.'</tr>';

echo '<tr>'.'<td>'.'<b>'."Timesheet Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_timesheet_hrs" id="txt_timesheet_hrs" value="'.$total_hours.' Hrs '.$total_minutes.' Min '.'" disabled="disabled" />'.'</td>'.'</tr>';


$pdf->Cell(190,6,'',0,1,'C');

 $pdf->SetWidths(array(30,30));
 
$pdf->Row(array('Logged In Time :',date('h:i a',$logged_in_time)));
$pdf->Row(array('Total Hrs :',$time_till_now));
$pdf->Row(array('Timesheet Hrs :',$total_hours.' Hrs '.$total_minutes.' Min '));

?>


<?php
ob_end_clean();
$pdf->Output();
?>