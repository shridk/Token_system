<?php include('../model/Model.php'); ?>
<?php
include('generic_approve_authorize.php');
$id = $_GET['id'];

$timesheet_id = strtok($id, '@');
$timesheet_line_no = strtok('@');

//echo '<table>';

echo '<tr>'.'<th width="400" colspan="4">'."Timesheet Details".'</th>'.'</tr>';

$sq_timesheet = mysql_query("select * from daily_timesheet_entry where timesheet_id='$timesheet_id'");
while($r_timesheet = mysql_fetch_assoc($sq_timesheet))
{
  $emp_id = $r_timesheet['emp_id'];
}

$sq2 = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$timesheet_id' and timesheet_line_no='$timesheet_line_no'");
while($row2 = mysql_fetch_assoc($sq2))
{
$sq3 = mysql_query("select * from customer_master where cust_code='$row2[client_id]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$sq4 = mysql_query("select * from dept where dept_no='$row2[dept_id]'");
while($row4 = mysql_fetch_assoc($sq4))
{
$sq5 = mysql_query("select * from tasks where task_id='$row2[task_id]'");
while($row5 = mysql_fetch_assoc($sq5))
{
$process_name = '';
if($row2['process_id'] != '')
{
$sq_process = mysql_query("select * from process where process_id='$row2[process_id]'");
while($r_process = mysql_fetch_assoc($sq_process))
{
 $process_name = $r_process['process_name'];
}
}
echo '<tr>'.'<td width="100">'."Client Name".'</th>'.'<td width="100">'.$row3['cust_name'].'</td>'.'</tr>';

echo '<tr>'.'<td width="100">'."Department".'</th>'.'<td width="100">'.$row4['dept_name'].'</td>'.'</tr>';

echo '<tr>'.'<td width="100">'."Task".'</th>'.'<td width="100">'.$row5['task_name'].'</td>'.'</tr>';
echo '<tr>'.'<td width="100">'."Process Name".'</th>'.'<td width="100">'.$process_name.'</td>'.'</tr>';
date_default_timezone_set('Asia/Calcutta');
$row2['start_time'] = date('h:i a', $row2['start_time']);
if($process_name!='')
{
$end_time_for_process = date('h:i a', $row2['end_time']);
}
if($row2['status']=='Created')
{
echo '<tr>'.'<td width="100">'."Start Time".'</th>'.'<td width="100">'.'<input type="text name="txt_start_time1" id="txt_start_time1"  value="'.$row2['start_time'].'">'.'</td>'.'</tr>';
}
else
{
echo '<tr>'.'<td width="100">'."Start Time".'</th>'.'<td width="100">'.'<input type="text name="txt_start_time1" id="txt_start_time1"  value="'.$row2['start_time'].'" disabled="disabled">'.'</td>'.'</tr>';

}
//echo '</table>';
?>
<!--<form name="frm_timesheet_details"> -->
<?php 
if($row2['status']!='Created')
{
date_default_timezone_set('Asia/Calcutta');
$row2['end_time'] = date('h:i a', $row2['end_time']);
?>
<tr><td width="100">End Time</td><td width="100"><input type="text" name="txt_end_time1" id="txt_end_time1" value="<?php echo $row2['end_time']; ?>" disabled="disabled" /></td></tr>

<tr><td width="100">Remark</td><td width="100"><input type="text" name="txt_completed_remark" id="txt_completed_remark" value="<?php echo $row2['remark']; ?>"  disabled="disabled"></td></tr>

<tr><td colspan="4"><center><input type="button" name="btn_timesheet_complete" id="btn_timesheet_complete" value="Complete" onClick="daily_timesheet_complete()" disabled="disabled"></center></td></tr>
<?php
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
}
else if($emp_id == $_SESSION['emp_number'])
{
?>
<?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<!--<table width="750"> -->

<input type="text" name="txt_timesheet_id" id="txt_timesheet_id" value="<?php echo $timesheet_id; ?>" style="display:none" />

<input type="text" name="txt_timesheet_line_no" id="txt_timesheet_line_no" value="<?php echo $timesheet_line_no; ?>" style="display:none" />
<?php

if($process_name == '')
{
?>
<tr><td width="100">End Time</td><td width="100"><input type="text" name="txt_end_time1" id="txt_end_time1" value="<?php echo $time ?>" /></td></tr>
<?php
}
else
{
?>
<tr><td width="100">End Time</td><td width="100"><input type="text" name="txt_end_time1" id="txt_end_time1" value="<?php echo $end_time_for_process; ?>" /></td></tr>
<?php
}
?>
	<script type="text/javascript">
		   		$(function() {
			  		 $('#txt_end_time1').timepicker();
		   		});
	</script>

<tr><td width="100">Remark</td><td width="100"><input type="text" name="txt_completed_remark" id="txt_completed_remark" value="<?php echo $row2['remark']; ?>" ></td></tr>

<tr><td colspan="4"><center><input type="button" name="btn_timesheet_complete" id="btn_timesheet_complete" value="Complete" onClick="daily_timesheet_complete()"></center></td></tr>
<?php
}
else
{
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<input type="text" name="txt_timesheet_id" id="txt_timesheet_id" value="<?php echo $timesheet_id; ?>" style="display:none" />

<input type="text" name="txt_timesheet_line_no" id="txt_timesheet_line_no" value="<?php echo $timesheet_line_no; ?>" style="display:none" />

<tr><td width="100">End Time</td><td width="100"><input type="text" name="txt_end_time1" id="txt_end_time1" value="<?php echo $time ?>" disabled="disabled" /></td></tr>

<tr><td width="100">Remark</td><td width="100"><input type="text" name="txt_completed_remark" id="txt_completed_remark" value="<?php echo $row2['remark']; ?>" disabled="disabled"></td></tr>

<tr style="display:none"><td colspan="4"><center><input type="button" name="btn_timesheet_complete" id="btn_timesheet_complete" value="Complete" onClick="daily_timesheet_complete()" disabled="disabled"></center></td></tr>

<?php
} 
?>
<tr><td colspan="2"><center><div id="error1"></div></center></td></tr>
<!--</table> -->
<!--</form> -->
<?php 
}
}
}
}

?>
