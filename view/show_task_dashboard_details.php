<?php
include('../model/Model.php');
$id = $_GET['id'];

echo "<table>";
$sq5 = mysql_query("select * from task_master where task_id='$id'");
$row=mysql_fetch_assoc($sq5);
$sq_client_name = mysql_query("select cust_name from customer_master where cust_code = '$row[cust_code]'");
$client_name = mysql_fetch_assoc($sq_client_name);

////////////////////////////////completion percentage calculation code///////////////////////////////////////////////////////
$done=0;	$na=0;	$pending=0;
$sql_details = mysql_query("select * from task_details where task_id='$row[task_id]'");
while($row_details = mysql_fetch_assoc($sql_details))
{
	if($row_details['process_status'] == 'DONE')
	{	$done++;	}
	else if($row_details['process_status'] == 'NA')
	{	$na++;	}
	else
	{	$pending++;	}
}
$done_pending=$done+$pending+$na;
if($done_pending==0)
{	$percentage=0;	}
else
{	$percentage = (($done+$na)/($done_pending))*100;	}
$completion_percentage = round($percentage,2);
//$bar_perc  = round($percentage,0);

/////////////////////////////end of completion percentage calculation code///////////////////////////////////////////////////
echo "<tr><th>Completion Percentage</th><th>".$completion_percentage." % </th></tr>";
echo  "<tr><th> Task Fields </th><th>Task Details</th><tr>";
echo "<tr><td>Task ID</td><td>".$id."</td></tr>";
echo ($row['cust_code']!='') ? "<tr><td>Client Name</td><td>".$client_name['cust_name']."</td></tr>": "" ;
echo ($row['task_description']!='') ? "<tr><td width='30%' align='center'>Task Discription</td><td>".$row['task_description']."</td></tr>": "" ;
echo ($row['task_remark']!='') ? "<tr><td>Task Remark</td><td>".$row['task_remark']."</td></tr>": "" ;
echo ($row['target_end_date']!='0000-00-00') ? "<tr><td>Target End Date</td><td>".$row['target_end_date']."</td></tr>": "" ;
echo ($row['actual_end_date']!='0000-00-00') ? "<tr><td>Actual End Date</td><td>".$row['actual_end_date']."</td></tr>": "" ;
echo ($row['assigned_remark']!='') ? "<tr><td>Assigned Remark.</td><td>".$row['assigned_remark']."</td></tr>": "" ;
echo ($row['created_date']!='0000-00-00') ? "<tr><td>Created Date</td><td>".$row['created_date']."</td></tr>": "" ;


//////////////////////reassign task from dashboard function avilable only to management///////////////////////////////
if ($_SESSION['user_role']=='Department head' || $_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager' || $_SESSION['user_role']=='Admin')
{
		echo '<tr><td>Assigned To</td><td><input type="text" name="reassign_to_task_id" id="reassign_to_task_id" value="'.$row['task_id'],'" style="display:none"/>';
		if ($row['task_status']=='Created' or $row['task_status']=='Work in progress')
		{	echo '<select name="cmb_reassigned_to" id="cmb_reassigned_to">'; 	}
		else
		{	echo '<select name="cmb_reassigned_to" id="cmb_reassigned_to" disabled="disabled">'; 	}
		$sq42 ="select emp_name,emp_no from emp where emp_no='$row[assigned_to]'";
		$result42=mysql_query($sq42);
		$row42=mysql_fetch_array($result42);
		echo "<option value = '$row42[emp_no]' selected = 'selected'>$row42[emp_name]</option>";
		$sq41 = "select * from emp where status!='disabled'";
		$result41 = mysql_query($sq41);
		while($row41 = mysql_fetch_array($result41)) 
		{
			echo "<option value='$row41[emp_no]'>$row41[emp_name]</option>";
		}
		echo '</select>';
		if ($row['task_status']=='Created' or $row['task_status']=='Work in progress')
		{	echo '<input type="button" name="btn_reassign_task_to" id="btn_reassign_task_to" value="Reassign" onclick="reassign_task_to()"/>';		}
		else
		{	echo '<input type="button" name="btn_reassign_task_to" id="btn_reassign_task_to" value="Reassign" onclick="reassign_task_to()" disabled="disabled"/>';		}
		echo '</td></tr>';
		echo '<tr><td colspan="2"><center><div id="error_reassign"></div></center></td></tr>';
}

?>
<tr><td colspan="2">
<form action="update_task_master.php" method="post" name="frm_select_update_task_master" id="frm_select_update_task_master">
<input type="text" name="cmb_task_id" id="cmb_task_id" value="<?php echo $id; ?>" style="display:none"/>
<center><input type="submit" name="btn_goto_update_task" id="btn_goto_update_task" value="Goto Update" /></center>
</form>
</td></tr>
<?php
///////////////////end of reassign task from dashboard function avilable only to management////////////////////////////
echo "</table>";
?>



<?php
/*
function progress_bar($perc)
{
	//progress bar code
	echo "<table width='100%'><tr>";
	for($i=0;$i<100;$i++)
	{
		if($i<$perc)
			echo '<td height="10" bgcolor="#00FF00">';
		else
			echo '<td height="10" bgcolor="#FF3333">';
	}
	echo "</tr></table>";
	//end of progress bar code
}
*/
?>