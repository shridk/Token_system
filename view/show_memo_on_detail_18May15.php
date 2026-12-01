<?php
include('../model/Model.php');
$id = $_GET['id'];

function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
$date='';
if($regis_date=='00-00-0000')
{
 $date;
}
else{
return $regis_date;
}
}

?>

<form name="frm_memo" id="frm_memo" method="post" action="#">
<input type="text" name="txt_memo_code" id="txt_memo_code" value="<?php echo $id; ?>" style="display:none"/> <!--to pass memo_code -->
<table>
<!--<input type='text' name='txt_rejected_remarks_new' id='txt_rejected_remarks_new' onkeypress="reject_chk()"/> -->
<?php
$sq5 = mysql_query("select * from memo_details where memo_code='$id'");
$row=mysql_fetch_assoc($sq5);
$sq3 = mysql_query("select * from emp where emp_no='$row[created_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$created_by = $ro3['emp_name'];

	$sq3 = mysql_query("select * from emp where emp_no='$row[completed_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$completed_by = $ro3['emp_name'];

	$sq3 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$approved_by = $ro3['emp_name'];

	$sq3 = mysql_query("select * from emp where emp_no='$row[authorized_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$authorized_by = $ro3['emp_name'];	
	
	$sq3 = mysql_query("select * from emp where emp_no='$row[task_done_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$task_done_by = $ro3['emp_name'];	

	$sq3 = mysql_query("select * from emp where emp_no='$row[seen_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$seen_by = $ro3['emp_name'];	

	$sq3 = mysql_query("select * from emp where emp_no='$row[cc_1]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$cc1 = $ro3['emp_name'];	

	$sq3 = mysql_query("select * from emp where emp_no='$row[cc_2]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$cc2 = $ro3['emp_name'];	

	$sq3 = mysql_query("select * from emp where emp_no='$row[cc_3]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$cc3 = $ro3['emp_name'];	
	
	$sq3 = mysql_query("Select * from customer_master where cust_code='$row[client_code]'");
	$ro3 = mysql_fetch_assoc($sq3);
	$client_code_name = $ro3['cust_code']." - ".$ro3['cust_name'];
	
echo "<tr><th> Content No. </th><th>Content</th><tr>";
echo "<tr><td width='30%' align='center'>1</td><td>".$row['content_1']."</td></tr>";
echo ($row['content_2']!='') ? "<tr><td>2</td><td>".$row['content_2']."</td></tr>" : "";

echo "<tr><td>Client (Code-Name) : </td><td>".$client_code_name."</td></tr>";
echo "<tr><td>Subject : </td><td>".$row['subject']."</td></tr>";
echo ($row['cc_1']!='') ? "<tr><td>CC 1</td><td>".$cc1."</td></tr>" : "";
echo ($row['cc_2']!='') ? "<tr><td>CC 2</td><td>".$cc2."</td></tr>" : "";
echo ($row['cc_3']!='') ? "<tr><td>CC 3</td><td>".$cc3."</td></tr>" : "";


/*echo ($row['content_3']!='') ? "<tr><td>3</td><td>".$row['content_3']."</td></tr>" : "";
echo ($row['content_4']!='') ? "<tr><td>4</td><td>".$row['content_4']."</td></tr>" : "";
echo ($row['content_5']!='') ? "<tr><td>5</td><td>".$row['content_5']."</td></tr>" : "";
echo ($row['content_6']!='') ? "<tr><td>6</td><td>".$row['content_6']."</td></tr>" : "";
echo ($row['content_7']!='') ? "<tr><td>7</td><td>".$row['content_7']."</td></tr>" : "";
echo ($row['content_8']!='') ? "<tr><td>8</td><td>".$row['content_8']."</td></tr>" : "";
echo ($row['content_9']!='') ? "<tr><td>9</td><td>".$row['content_9']."</td></tr>" : "";
echo ($row['content_10']!='') ? "<tr><td>10</td><td>".$row['content_10']."</td></tr>" : "";
*/
echo "<tr><td>Memo Remarks</td><td>".$row['remarks']."</td></tr>";
echo "<tr><td>Rejected Remarks : </td><td><textarea name='txt_rejected_remarks_old' id='txt_rejected_remarks_old' cols='50' rows='5' disabled='disabled'>".$row['rejected_remarks']."</textarea><br><input type='text' name='txt_rejected_remarks_new' id='txt_rejected_remarks_new' onkeypress='reject_remark_chk()'/></td></tr>";
echo "<tr><td colspan='2'><table width='100%'>";
echo ($row['created_by']!='') ? "<tr><td>Created By</td><td>".$created_by."</td><td>Created Remarks</td><td>".$row['created_remarks']."</td></tr>" : "";
echo ($row['seen_by']!='') ? "<tr><td>Seen By</td><td>".$seen_by."</td><td>Seen Remarks</td><td>".$row['seen_remarks']."</td></tr>" : "";
echo ($row['seen_date_cc_1']!='0000-00-00') ? "<tr><td>Seen By</td><td>".$cc1."</td><td>Seen Remarks</td><td>".$row['remarks_cc_1']."</td></tr>" : "";
echo ($row['seen_date_cc_2']!='0000-00-00') ? "<tr><td>Seen By</td><td>".$cc2."</td><td>Seen Remarks</td><td>".$row['remarks_cc_2']."</td></tr>" : "";
echo ($row['seen_date_cc_3']!='0000-00-00') ? "<tr><td>Seen By</td><td>".$cc3."</td><td>Seen Remarks</td><td>".$row['remarks_cc_3']."</td></tr>" : "";

echo ($row['task_done_by']!='') ? "<tr><td>Task Done By</td><td>".$task_done_by."</td><td>Task Done Remarks</td><td>".$row['task_done_remarks']."</td></tr>" : "";
echo ($row['completed_by']!='') ? "<tr><td>Completed By</td><td>".$completed_by."</td><td>Completed Remarks</td><td>".$row['completed_remarks']."</td></tr>" : "";
echo ($row['approved_by']!='') ? "<tr><td>Approved By</td><td>".$approved_by."</td><td>Approved Remarks</td><td>".$row['approved_remarks']."</td></tr>" : "";
echo ($row['authorized_by']!='') ? "<tr><td>Authorized By</td><td>".$authorized_by."</td><td>Authorized Remarks</td><td>".$row['authorized_remarks']."</td></tr>" : "";

echo "</td></tr></table>";
?>
<?php
$sq1 = mysql_query("select * from login where username='$_SESSION[txt_login_name]'");
while($ro1 = mysql_fetch_assoc($sq1))
{
    $sq2 = mysql_query("select * from emp where emp_no='$ro1[emp_no]'");
	$ro2 = mysql_fetch_assoc($sq2);
	$login_name = $ro2['emp_name'];
	
	$sq3 = mysql_query("select * from dept where dept_no='$ro2[dept_no]'");
	$ro3 = mysql_fetch_assoc($sq3);
	$dept_name = $ro3['dept_name'];
	
	
}
?>	

<!--Code for
created_by after task done ->Complete
issued to  after created-> task done
Manager to after completed-> Approve
Admin -> Authorize
-->
<?php
//if($_SESSION['user_role']=='Admin' && $row['status']=='Approved')
//{
?>
<!--<tr><td><b>Authorized By</b></td><td><input type="text" name="txt_authorized_by1" id = "txt_authorized_by1" disabled="disabled" value="<?php if ($row['authorized_by']!=''){echo $authorized_by;} else{echo $login_name;} ?>"/>
<tr><td width="50%"><b>Authorized Date</b></td><td><input type="text" name="txt_authorized_date" id = "txt_authorized_date" disabled="disabled"  value="<?php if ($row['authorized_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['authorized_date']);	}?>" /></td></tr>

<input type="text" name="txt_authorized_by" id = "txt_authorized_by" disabled="disabled" value="<?php echo $_SESSION['emp_number'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Authorized Remarks</b></td><td><input type="text" name="txt_authorized_remarks" id="txt_authorized_remarks" value="<?php echo $row['authorized_remarks']; ?>" maxlength="200" onkeypress="reject_chk()"/></td></tr>
<tr><td colspan="2"><center><input type="button" name="btn_memo_authorize" id="btn_memo_authorize" value="Authorize" onclick="authorize_memo()"/>
<input type="button" name="btn_memo_reject" id="btn_memo_reject" value="Rejected" onclick="memo_reject()"/>
<input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" /></center></td></tr>
<tr><td colspan="2"><center><div id="error"></div></center></td></tr> -->
<?php
//}
//else if(($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager') && $row['status']=='Completed')
//{
?>
<!--<tr><td><b>Approved By</b></td><td><input type="text" name="txt_approved_by1" id = "txt_approved_by1" disabled="disabled" value="<?php if ($row['approved_by']!=''){echo $approved_by;} else{echo $login_name;} ?>"/>
<tr><td width="50%"><b>Approved Date</b></td><td><input type="text" name="txt_approved_date" id = "txt_approved_date" disabled="disabled"  value="<?php if ($row['approved_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['approved_date']);	}?>" /></td></tr>
<input type="text" name="txt_approved_by" id = "txt_approved_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Approved Remarks</b></td><td><input type="text" name="txt_approved_remarks" id="txt_approved_remarks" value="<?php echo $row['approved_remarks']; ?>" maxlength="200" onkeypress="reject_chk()"/></td></tr>
<tr><td colspan="2"><center><input type="button" name="btn_memo_approve" id="btn_memo_approve" value="Approve" onclick="approve_memo()"/>
<input type="button" name="btn_memo_reject" id="btn_memo_reject" value="Rejected" onclick="memo_reject()"/>
<input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" /></center></td></tr>
<tr><td colspan="2"><center><div id="error"></div></center></td></tr> -->
<?php
//}
if($row['created_by']==$_SESSION['emp_number'] && $row['status']=='Memo Task Done')
{
?>
<tr><td><b>Completed By</b></td><td><input type="text" name="txt_completed_by1" id = "txt_completed_by1" disabled="disabled" value="<?php if ($row['completed_by']!=''){echo $completed_by;} else{echo $login_name;} ?>"/>
<tr><td width="50%"><b>Completed Date</b></td><td><input type="text" name="txt_completed_date" id = "txt_completed_date" disabled="disabled"  value="<?php if ($row['completed_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['completed_date']);	}?>" /></td></tr>

<input type="text" name="txt_completed_by" id = "txt_completed_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Completed Remarks</b></td><td><input type="text" name="txt_completed_remarks" id="txt_completed_remarks" value="<?php echo $row['completed_remarks']; ?>" maxlength="200" onkeypress="reject_chk()"/></td></tr>
<tr><td colspan="2"><center><input type="button" name="btn_memo_complete" id="btn_memo_complete" value="Complete" onclick="complete_memo()"/>
<input type="button" name="btn_memo_reject" id="btn_memo_reject" value="Rejected" onclick="memo_reject()"/>
<input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" /></center></td></tr>
<tr><td colspan="2"><center><div id="error"></div></center></td></tr>
<?php
}
else if(($row['issued_to']==$_SESSION['emp_number'] && $row['status']=='Created') || ($row['cc_1']==$_SESSION['emp_number'] && $row['seen_date_cc_1']=='0000-00-00')|| ($row['cc_2']==$_SESSION['emp_number'] && $row['seen_date_cc_2']=='0000-00-00')|| ($row['cc_3']==$_SESSION['emp_number'] && $row['seen_date_cc_3']=='0000-00-00'))
{
?>
<tr><td><b>Seen By</b></td><td><input type="text" name="txt_seen_by1" id = "txt_seen_by1" disabled="disabled" value="<?php
if ($_SESSION['emp_number']==$row['issued_to'])
{
	if ($row['seen_by']!='')
	{	echo $seen_by;	} 
	else
	{	echo $login_name;	} 
}
else if($_SESSION['emp_number']==$row['cc_1'] && $row['seen_date_cc_1']=='0000-00-00')
{
	echo $cc1;
}
else if($_SESSION['emp_number']==$row['cc_2'] && $row['seen_date_cc_2']=='0000-00-00')
{
	echo $cc2;
}
else if($_SESSION['emp_number']==$row['cc_3'] && $row['seen_date_cc_3']=='0000-00-00')
{
	echo $cc3;
}
else
{
	echo "";
}

?>"/>
<tr><td width="50%"><b>Seen Date</b></td><td><input type="text" name="txt_seen_date" id = "txt_seen_date" disabled="disabled"  value="<?php if ($row['task_done_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['task_done_date']);	}?>" /></td></tr>
<input type="text" name="txt_seen_by" id = "txt_seen_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Seen Remarks</b></td><td><input type="text" name="txt_seen_remarks" id="txt_seen_remarks"/></td></tr>
<tr><td colspan="2"><center><?php 
if($_SESSION['emp_number']== $row['issued_to']  && $row['status']=='Created')
{
?>
<input type="button" name="btn_memo_seen" id="btn_memo_seen" value="Seen" onclick="memo_seen()"/>
<?php 
}
?>
<?php 
if($_SESSION['emp_number']==$row['cc_1'] && $row['seen_date_cc_1']=='0000-00-00')
{
?>
<input type="button" name="btn_memo_seen_cc_1" id="btn_memo_seen_cc_1" value="Seen" onclick="memo_seen_cc('1')"/>
<?php 
}
?>
<?php 
if($_SESSION['emp_number']==$row['cc_2'] && $row['seen_date_cc_2']=='0000-00-00')
{
?>
<input type="button" name="btn_memo_seen_cc_2" id="btn_memo_seen_cc_2" value="Seen" onclick="memo_seen_cc('2')"/>
<?php 
}
?>
<?php 
if($_SESSION['emp_number']==$row['cc_3'] && $row['seen_date_cc_3']=='0000-00-00')
{
?>
<input type="button" name="btn_memo_seen_cc_3" id="btn_memo_seen_cc_3" value="Seen" onclick="memo_seen_cc('3')"/>
<?php 
}
?></center></td></tr>
<tr><td colspan="2"><center><div id="error"></div></center></td></tr>
<?php
}
else if($row['issued_to']==$_SESSION['emp_number'] && $row['status']=='Seen')
{
?>
<tr><td><b>Task Done By</b></td><td><input type="text" name="txt_task_done_by1" id = "txt_task_done_by1" disabled="disabled" value="<?php if ($row['task_done_by']!=''){echo $task_done_by;} else{echo $login_name;} ?>"/>
<tr><td width="50%"><b>Task Done Date</b></td><td><input type="text" name="txt_task_done_date" id = "txt_task_done_date" disabled="disabled"  value="<?php if ($row['task_done_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['task_done_date']);	}?>" /></td></tr>

<input type="text" name="txt_task_done_by" id = "txt_task_done_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Task Done Remarks</b></td><td><input type="text" name="txt_task_done_remarks" id="txt_task_done_remarks" value="<?php echo $row['task_done_remarks']; ?>" maxlength="200"/></td></tr>
<tr><td colspan="2"><center><input type="button" name="btn_memo_task_done" id="btn_memo_task_done" value="Task Done" onclick="task_done_memo()"/>
<input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" /></center></td></tr>
<tr><td colspan="2"><center><div id="error"></div></center></td></tr>
<?php
}
?>
</table>
</form>
<!--<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script> 
 -->