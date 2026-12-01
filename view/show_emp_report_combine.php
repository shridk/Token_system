<?php
include('../model/Model.php');
function dateconvert($regis_date)
{
list($day,$month,$year) = preg_split('[-]',$regis_date);
$regis_date = "$year-$month-$day";
return $regis_date;
}

$emp_no=$_GET['id1'];
$from_date=$_GET['id2'];
$to_date=$_GET['id3'];

$from_date=dateconvert($from_date);
$to_date=dateconvert($to_date);
//echo $from_date;
//echo $to_date;

//////////////////////////// client_info////////////////////////////
		$qry="select * from client_info where
		(attended_by='$emp_no' or assigned_to='$emp_no' or approved_name='$emp_no' or authorized_name='$emp_no') and 
		((date between '$from_date' and '$to_date') or 
		(approved_date between '$from_date' and '$to_date') or 
		(authorized_date between '$from_date' and '$to_date'))";
		
		$sq = mysql_query("$qry");
		echo '<tr><td><div style="overflow:auto"  class="table"><table width="100%"><tr><td colspan="10"><h4><center><b>Client Tokens</b></center></h4></td></tr>';
		echo '<tr onclick="toggle(this)">'.'<th>'."Token No".'</th><th>'."Created Date".'</th><th>'."Client Name".'</th><th>'."Company".'</th><th>'."Status".'</th><th>'."Visitor Remark".'</th><th>'."Client Type".'</th><th>'."Office Remark".'</th><th>'."Attended By".'</th><th>'."Assigned To".'</th></tr>';
		$total =0;
		while($row = mysql_fetch_assoc($sq))
		{
				$total=$total+1;
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[attended_by]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$attended_by = $ro3['emp_name'];
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[assigned_to]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$assigned_to = $ro3['emp_name'];
				echo '<tr onclick="toggle(this)">'.'<td>'.$row['token_no'].'</td><td>'.$row['date'].'</td><td>'.$row['client_name'].'</td><td>'.$row['company'].'</td><td>'.$row['status'].'</td><td>'.$row['visitor_remark'].'</td><td>'.$row['client_type'].'</td><td>'.$row['office_remark'].'</td><td>'.$attended_by.'</td><td>'.$assigned_to.'</td></tr>';
		}
		echo '<tr><td colspan="9"><b>Total No. Of Records : '.$total.'</b></td></tr></table></div></td></tr>';
///////////////////////////////////////////////////////////////////


//////////////////////////////inward////////////////////////////
		$qry="select * from inward_record where (approved_name='$emp_no' or authorized_name='$emp_no' or reciver='$emp_no') and 
		((date between '$from_date' and '$to_date') or 
		(approved_date between '$from_date' and '$to_date') or 
		(authorized_date between '$from_date' and '$to_date'))";
		
		$sq = mysql_query("$qry");
		echo '<tr><td><div style="overflow:auto"  class="table"><table width="100%"><tr><td colspan="11"><h4><center><b>Inward Record</b></center></h4></td></tr>';
		echo '<tr onclick="toggle(this)">'.'<th>'."Inward No".'</th><th>'."Created Date".'</th><th>'."Token No".'</th><th>'."Customer Name".'</th><th>'."Cupboard No.".'</th><th>'."Reciever".'</th><th>'."Total Qty".'</th><th>'."Cupboard Location".'</th><th>'."Status".'</th><th>'."Approved Name".'</th><th>'."Authorized Name".'</th></tr>';
		$total =0;
		while($row = mysql_fetch_assoc($sq))
		{
				$total=$total+1;
				$sq3 = mysql_query("select cust_name from customer_master where cust_code='$row[cust_code]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$cust_name = $ro3['cust_name'];
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[approved_name]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$approved_name = $ro3['emp_name'];
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[authorized_name]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$authorized_name = $ro3['emp_name'];
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[reciver]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$reciever = $ro3['emp_name'];
				
				echo '<tr onclick="toggle(this)">'.'<td>'.$row['inward_no'].'</td><td>'.$row['date'].'</td><td>'.$row['token_no'].'</td><td>'.$cust_name.'</td><td>'.$row['c_b_no'].'</td><td>'.$reciever.'</td><td>'.$row['total_qty'].'</td><td>'.$row['cupboard_location'].'</td><td>'.$row['status'].'</td><td>'.$approved_name.'</td><td>'.$authorized_name.'</td></tr>';
		}
		echo '<tr><td colspan="11"><b>Total No. Of Records : '.$total.'</b></td></tr></table></div></td></tr>';
///////////////////////////////////////////////////////////////////


//////////////////////////////outward////////////////////////////
		$qry="select * from outward_record where (approved_name='$emp_no' or authorized_name='$emp_no' or giver='$emp_no') and 
		((date between '$from_date' and '$to_date') or 
		(approved_date between '$from_date' and '$to_date') or 
		(authorized_date between '$from_date' and '$to_date'))";
		
		$sq = mysql_query("$qry");
		echo '<tr><td><div style="overflow:auto" class="table"><table width="100%"><tr><td colspan="11"><h4><center><b>Outward Record</b></center></h4></td></tr>';
		echo '<tr onclick="toggle(this)">'.'<th>'."Outward No".'</th><th>'."Inward No".'</th><th>'."Created Date".'</th><th>'."Customer Name".'</th><th>'."Cupboard No.".'</th><th>'."Giver".'</th><th>'."Total Qty".'</th><th>'."Cupboard Location".'</th><th>'."Discrepancy".'</th><th>'."Approved Name".'</th><th>'."Authorized Name".'</th></tr>';
		$total =0;
		while($row = mysql_fetch_assoc($sq))
		{
				$total=$total+1;
				$sq3 = mysql_query("select cust_name from customer_master where cust_code='$row[cust_code]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$cust_name = $ro3['cust_name'];
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[approved_name]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$approved_name = $ro3['emp_name'];
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[authorized_name]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$authorized_name = $ro3['emp_name'];
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[giver]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$giver = $ro3['emp_name'];
				
				echo '<tr onclick="toggle(this)">'.'<td>'.$row['outward_no'].'</td><td>'.$row['date'].'</td><td>'.$row['inward_no'].'</td><td>'.$cust_name.'</td><td>'.$row['c_b_no'].'</td><td>'.$giver.'</td><td>'.$row['total_qty'].'</td><td>'.$row['cupboard_location'].'</td><td>'.$row['discrepancy'].'</td><td>'.$approved_name.'</td><td>'.$authorized_name.'</td></tr>';
		}
		echo '<tr><td colspan="11"><b>Total No. Of Records : '.$total.'</b></td></tr></table></div></td></tr>';
///////////////////////////////////////////////////////////////////


//////////////////////////////courier details////////////////////////////
		$qry="select * from courier_details where (created_by='$emp_no' or accepted_by='$emp_no' or approved_by='$emp_no' or delivery_acknowledged_by='$emp_no' or authorized_by='$emp_no' or return_accepted_by='$emp_no' or dispatched_by='$emp_no') and ((created_date between '$from_date' and '$to_date') or 
		(accepted_on between '$from_date' and '$to_date') or 
		(approved_date between '$from_date' and '$to_date') or 
		(delivered_date between '$from_date' and '$to_date') or 
		(authorized_date between '$from_date' and '$to_date') or 
		(returned_date between '$from_date' and '$to_date') or 
		(dispatched_on between '$from_date' and '$to_date'))";
		
		$sq = mysql_query("$qry");
		echo '<tr><td><div style="overflow:auto"  class="table"><table width="100%"><tr><td colspan="11"><h4><center><b>Courier Details</b></center></h4></td></tr>';
		echo '<tr onclick="toggle(this)">'.'<th>'."Courier Code".'</th><th>'."Created Date".'</th><th>'."Type".'</th><th>'."Customer Name".'</th><th>'."Content 1".'</th><th>'."Content 2".'</th><th>'."Content 3".'</th><th>'."Remarks".'</th><th>'."Status".'</th></tr>';
		$total =0;
		while($row = mysql_fetch_assoc($sq))
		{
				$total=$total+1;
				$sq3 = mysql_query("select cust_name from customer_master where cust_code='$row[cust_code]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$cust_name = $ro3['cust_name'];
				
				echo '<tr onclick="toggle(this)">'.'<td>'.$row['courier_code'].'</td><td>'.$row['created_date'].'</td><td>'.$row['type'].'</td><td>'.$cust_name.'</td><td>'.$row['content_1'].'</td><td>'.$row['content_2'].'</td><td>'.$row['content_3'].'</td><td>'.$row['remarks'].'</td><td>'.$row['status'].'</td></tr>';
		}
		echo '<tr><td colspan="11"><b>Total No. Of Records : '.$total.'</b></td></tr></table></div></td></tr>';
///////////////////////////////////////////////////////////////////


//////////////////////////////memo details////////////////////////////
		$qry="select * from memo_details where (created_by='$emp_no' or completed_by='$emp_no' or approved_by='$emp_no' or authorized_by='$emp_no' or task_done_by='$emp_no' or seen_by='$emp_no' or cc_1='$emp_no' or cc_2='$emp_no' or cc_3='$emp_no') and ((issued_date between '$from_date' and '$to_date') or 
		(completed_date between '$from_date' and '$to_date') or 
		(approved_date between '$from_date' and '$to_date') or 
		(authorized_date between '$from_date' and '$to_date') or 
		(task_done_date between '$from_date' and '$to_date') or 
		(seen_date between '$from_date' and '$to_date')  or 
		(seen_date_cc_1 between '$from_date' and '$to_date')  or 
		(seen_date_cc_2 between '$from_date' and '$to_date')  or 
		(seen_date_cc_3 between '$from_date' and '$to_date'))";
		
		$sq = mysql_query("$qry");
		echo '<tr><td><div style="overflow:auto"  class="table"><table width="100%"><tr><td colspan="11"><h4><center><b>Memo Details</b></center></h4></td></tr>';
		echo '<tr onclick="toggle(this)">'.'<th>'."Memo Code".'</th><th>'."Issued Date".'</th><th>'."Client Name".'</th><th>'."Subject".'</th><th>'."Priority".'</th><th>'."Created By".'</th><th>'."Issued To".'</th><th>'."Content 1".'</th><th>'."Remarks".'</th><th>'."Rejected Remarks".'</th><th>'."Status".'</th></tr>';
		$total =0;
		while($row = mysql_fetch_assoc($sq))
		{
				$total=$total+1;
				$sq3 = mysql_query("select cust_name from customer_master where cust_code='$row[client_code]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$cust_name = $ro3['cust_name'];
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[issued_to]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$issued_to = $ro3['emp_name'];
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[created_by]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$created_by = $ro3['emp_name'];
		
				echo '<tr onclick="toggle(this)">'.'<td>'.$row['memo_code'].'</td><td>'.$row['issued_date'].'</td><td>'.$cust_name.'</td><td>'.$row['subject'].'</td><td>'.$row['priority'].'</td><td>'.$created_by.'</td><td>'.$issued_to.'</td><td>'.$row['content_1'].'</td><td>'.$row['content_2'].'</td><td>'.$row['remarks'].'</td><td>'.$row['remarks'].'</td></tr>';
		}
		echo '<tr><td colspan="11"><b>Total No. Of Records : '.$total.'</b></td></tr></table></div></td></tr>';
///////////////////////////////////////////////////////////////////


//////////////////////////////courier inward details////////////////////////////
		$qry="select * from courier_inword where (recieved_by='$emp_no' or approved_by='$emp_no' or acknowledge_by='$emp_no' or authorized_by='$emp_no' or assigned_to='$emp_no') and 
		((recieved_date between '$from_date' and '$to_date') or 
		(approved_date between '$from_date' and '$to_date') or 
		(acknowledge_date between '$from_date' and '$to_date') or 
		(authorized_date between '$from_date' and '$to_date'))";
		
		$sq = mysql_query("$qry");
		echo '<tr><td><div style="overflow:auto"  class="table"><table width="100%"><tr><td colspan="11"><h4><center><b>Courier Inward Details</b></center></h4></td></tr>';
		echo '<tr onclick="toggle(this)">'.'<th>'."Courier Code".'</th><th>'."Received Date".'</th><th>'."Assigned To".'</th><th>'."Customer Name".'</th><th>'."Courier Company".'</th><th>'."Recieved By".'</th><th>'."Received Date".'</th><th>'."Status".'</th></tr>';
		$total =0;
		while($row = mysql_fetch_assoc($sq))
		{
				$total=$total+1;
				$sq3 = mysql_query("select cust_name from customer_master where cust_code='$row[cust_code]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$cust_name = $ro3['cust_name'];
				
				$sq3 = mysql_query("select courier_company_name from courier_company_master where courier_company_code='$row[courier_company_code]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$courier_company = $ro3['courier_company_name'];
				
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[assigned_to]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$assigned_to = $ro3['emp_name'];
				
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[recieved_by]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$recieved_by = $ro3['emp_name'];
				
				
				echo '<tr onclick="toggle(this)">'.'<td>'.$row['courier_code'].'</td><td>'.$row['recieved_date'].'</td><td>'.$assigned_to.'</td><td>'.$cust_name.'</td><td>'.$courier_company.'</td><td>'.$recieved_by.'</td><td>'.$row['recieved_date'].'</td><td>'.$row['status'].'</td></tr>';
		}
		echo '<tr><td colspan="11"><b>Total No. Of Records : '.$total.'</b></td></tr></table></div></td></tr>';
///////////////////////////////////////////////////////////////////




//////////////////////////////schedule details////////////////////////////
		$qry="select * from schedule_master where (created_by='$emp_no' or approved_by='$emp_no' or authorized_by='$emp_no') and 
		((date_and_time_to_execute between '$from_date' and '$to_date') or 
		(from_due_date between '$from_date' and '$to_date') or 
		(to_due_date between '$from_date' and '$to_date') or
		(created_date between '$from_date' and '$to_date') or
		(approved_date between '$from_date' and '$to_date') or
		(authorized_date between '$from_date' and '$to_date') or				
		(last_run_on between '$from_date' and '$to_date'))";
		
		$sq = mysql_query("$qry");
		echo '<tr><td><div style="overflow:auto"  class="table"><table width="100%"><tr><td colspan="10"><h4><center><b>Schedule Details</b></center></h4></td></tr>';
		echo '<tr>'.'<th>'."".'</th>'.'<th>'."Schedule Id.".'</th>'.'<th>'."Name".'</th>'.'<th>'."Schedule Date".'</th>'.'<th>'."Financial Year".'</th>'.'<th>'."From Due Date".'</th>'.'<th>'."To Due Date".'</th>'.'<th>'."Status".'</th>'.'<th>'."Last Run On".'</th>'.'<th>'."Work".'</th>'.'</tr>';
		$total =0;
		while($row = mysql_fetch_assoc($sq))
		{
				$total=$total+1;
				$sq3 = mysql_query("select task_name from tasks where task_id='$row[work]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$work = $ro3['task_name'];
				
				echo '<tr  onclick="toggle(this)">'.'<td>'.'<a href="#bottom" onmouseover="" value='.$row['schedule_id'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td>'.$row['schedule_id'].'</td>'.'<td>'.$row['name'].'</td>'.'<td>'.$row['date_and_time_to_execute'].'</td>'.'<td>'.$row['year'].'</td>'.'<td>'.$row['from_due_date'].'</td>'.'<td>'.$row['to_due_date'].'</td>'.'<td>'.$row['status'].'</td>'.'<td>'.$row['last_run_on'].'</td>'.'<td>'.$work.'</td>'.'</tr>';
		}
		echo '<tr><td colspan="10"><b>Total No. Of Records : '.$total.'</b></td></tr></table></div></td></tr>';
///////////////////////////////////////////////////////////////////


//////////////////////////////task details////////////////////////////
		$qry="select * from task_master where (assigned_to='$emp_no' or created_by='$emp_no') and 
		((target_end_date between '$from_date' and '$to_date') or 
		(start_date between '$from_date' and '$to_date') or 
		(actual_end_date between '$from_date' and '$to_date') or
		(created_date between '$from_date' and '$to_date'))";
		
		$sq = mysql_query("$qry");
		echo '<tr><td><div style="overflow:auto"  class="table"><table width="100%"><tr><td colspan="11"><h4><center><b>Task Details</b></center></h4></td></tr>';
		echo '<tr>'.'<th width="50">'."Task Id.".'</th><th>'."Created Date".'</th>'.'<th width="100">'."Input Type".'</th>'.'<th width="70">'."Input Id".'</th>'.'<th width="55">'."Year".'</th>'.'<th width="80">'."Assigned to".'</th>'.'<th width="80">'."Created By".'</th>'.'<th width="80">'."Client Name".'</th>'.'<th width="80">'."Task Status".'</th>'.'</tr>';
		$total =0;
		while($row = mysql_fetch_assoc($sq))
		{
				$total=$total+1;
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[assigned_to]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$assigned_to = $ro3['emp_name'];
				$sq3 = mysql_query("select emp_name from emp where emp_no='$row[created_by]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$created_by = $ro3['emp_name'];
				$sq3 = mysql_query("select cust_name from customer_master where cust_code='$row[cust_code]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$cust_name = $ro3['cust_name'];

				echo '<tr>'.'<td width="60">'.$row['task_id'].'</td><td>'.$row['created_date'].'</td>'.'<td width="100">'.$row['input_type'].'</td>'.'<td width="70">'.$row['input_type_id'].'</td>'.'<td width="60">'.$row['year'].'</td>'.'<td width="80">'.$assigned_to.'</td>'.'<td width="80">'.$created_by.'</td>'.'<td width="80">'.$cust_name.'</td>'.'<td width="80">'.$row['task_status'].'</td>'.'</tr>';
		}
		echo '<tr><td colspan="11"><b>Total No. Of Records : '.$total.'</b></td></tr></table></div></td></tr>';
///////////////////////////////////////////////////////////////////




//////////////////////////////form details////////////////////////////
echo '<tr><td><div style="overflow:auto"  class="table"><table width="100%"><tr><td colspan="10"><h4><center><b>Form Details</b></center></h4></td></tr>';
echo '<tr>'.'<th>'."Sr no.".'</th>'.'<th>'."Form Name.".'</th>'.'<th>'."Form ID".'</th>'.'<th>'."Form Date".'</th>'.'<th>'."Client Name".'</th>'.'<th>'."Financial Year".'</th>'.'<th>'."Form Status".'</th>'.'</tr>';

$total_form =0 ;
$count = 1;
$sq_qry = mysql_query("select * from generic_remarks where (date between '$from_date' and '$to_date') and (by_emp='$_GET[id1]')");// where by='$_GET[id1]'
while($res_qry = mysql_fetch_assoc($sq_qry))
{
	$table_name = $res_qry['tablename'];
	$form_id = $res_qry['id'];	
	$form_date = $res_qry['date'];
	$res_form_name = mysql_fetch_assoc(mysql_query("select task_name from tasks where table_name='$table_name' and type='form'"));
	$res_form_qry = mysql_fetch_assoc(mysql_query("select cust_code,year,generic_status,form_status from $table_name"));
	$form_cust_code = $res_form_qry['cust_code'];
	$res_form_client_name = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$form_cust_code'"));
	
	if($res_form_qry['generic_status'] =='')
	{
	 	//echo "form name".$res_form_name['task_name'];
		
		echo "<tr><td width='10'>".$count."</td><td width='60'>".$res_form_name['task_name']."</td><td width='60'>".$form_id."</td><td width='60'>".$form_date."</td><td width='60'>".$res_form_client_name['cust_name']."</td><td width='60'>".$res_form_qry['year']."</td><td width='60'>".$res_form_qry['form_status']."</td></tr>";
	}	
	else
	{
		echo "<tr><td width='10'>".$count."</td><td width='60'>".$res_form_name['task_name']."</td><td width='60'>".$form_id."</td><td width='60'>".$form_date."</td><td width='60'>".$res_form_client_name['cust_name']."</td><td width='60'>".$res_form_qry['year']."</td><td width='60'>".$res_form_qry['generic_status']."</td></tr>";
	}
	$count++;
	$total_form++;
}

echo '<tr><td colspan="10"><b>Total Form : '.$total_form.'</b></td></tr></table></div></td></tr>';


/////////////////////////////////////////////////////////////////Timesheet details////////////////////////////
echo '<tr><td><div style="overflow:auto"  class="table"><table width="100%"><tr><td colspan="10"><h4><center><b>Timesheet Details</b></center></h4></td></tr>';
echo '<tr>'.'<th>'."Sr no.".'</th>'.'<th>'."Client Name".'</th>'.'<th>'."Department".'</th>'.'<th>'."Date".'</th>'.'<th>'."Task".'</th>'.'<th>'."Start Time".'</th>'.'<th>'."End Time".'</th>'.'</th>'.'<th>'."Elapsed Time".'</th>'.'<th>'."Status".'</th>'.'</tr>';

$sq_timesheet = mysql_query("select * from daily_timesheet_entry where emp_id='$emp_no' and (date between '$from_date' and '$to_date')");
$sr_no = 1;
$timesheet_entry = 0;
while($res_timesheet = mysql_fetch_assoc($sq_timesheet))
{
$timesheet_id = $res_timesheet['timesheet_id'];


$res_timesheet_entry_line = mysql_fetch_assoc(mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$res_timesheet[timesheet_id]'"));

$res_task_name = mysql_fetch_assoc(mysql_query("select task_name from tasks where task_id='$res_timesheet_entry_line[task_id]'"));
$task_name = $res_task_name['task_name'];

$res_client_name = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_timesheet_entry_line[client_id]'"));
$client_name = $res_client_name['cust_name'];

$res_dept_name = mysql_fetch_assoc(mysql_query("select dept_name from dept where dept_no='$res_timesheet_entry_line[dept_id]'"));
$dept_name = $res_dept_name['dept_name'];

$start_time = date('h:i a', $res_timesheet_entry_line['start_time']);
$end_time = date('h:i a', $res_timesheet_entry_line['end_time']);

if($res_timesheet_entry_line['elapsed_time']!='')
{
	$elapsed_time1 = date('h:i', $res_timesheet_entry_line['elapsed_time']);
	list($hrs, $min) = preg_split('[:]', $elapsed_time1);
	$elapsed_time = $hrs.":".$min;
}
else
{
	$elapsed_time='';
}
	

	echo "<tr><td width='10'>".$sr_no."</td><td width='60'>".$client_name."</td><td width='60'>".$dept_name."</td><td width='60'>".$res_timesheet['date']."</td><td width='60'>".$task_name."</td><td width='60'>".$start_time."</td><td width='60'>".$end_time."</td><td width='60'>".$elapsed_time."</td><td width='60'>".$res_timesheet['status']."</td></tr>";
	
	$sr_no++;
	$timesheet_entry++;
}
echo '<tr><td colspan="10"><b>Total Form : '.$timesheet_entry.'</b></td></tr></table></div></td></tr>';


///////////////////////////////////////////////////////////////////////////////////////////////////////////





?>
