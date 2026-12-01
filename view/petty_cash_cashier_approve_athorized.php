<?php


function petty_cash_cashier_approve_athorized($table_name,$primary_field,$primary_key)
{
$sql_login_name = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
$res_login_name = mysql_fetch_assoc($sql_login_name);
$login_emp_name = $res_login_name['emp_name'];

$sql_status = mysql_query("select status from ".$table_name." where ".$primary_field."='".$primary_key."'");
$res_status = mysql_fetch_assoc($sql_status);
$status = $res_status['status'];
?>

<?php
$sql_prev_records = mysql_query("select * from generic_approvals where tablename='".$table_name."' and id='".$primary_key."'");
echo "<center><table border='1' width='900'>";
echo '<center>'.'<table border="1" width="900" align="center">';
echo "<tr><th>Checked </th><th>By</th><th>Name</th><th>Date</th><th>Remark</th></tr>";
while ($res_prev_records = mysql_fetch_assoc($sql_prev_records))
{
$sql_emp_name = mysql_query("select * from emp where emp_no='$res_prev_records[by]'");
$res_emp_name = mysql_fetch_assoc($sql_emp_name);
$emp_name = $res_emp_name['emp_name'];
if ($res_prev_records['accepted_rejected']=='Accepted')
{echo "<tr bgcolor='#FFDDDD'><td>$res_prev_records[accepted_rejected]<td>$res_prev_records[role]</td><td>$emp_name</td><td>".dateconvert($res_prev_records['date'])."</td><td>$res_prev_records[remarks]</td></tr>";
}
else if ($res_prev_records['accepted_rejected']=='Accepted')
{echo "<tr bgcolor='#99FFCC'><td>$res_prev_records[accepted_rejected]<td>$res_prev_records[role]</td><td>$emp_name</td><td>".dateconvert($res_prev_records['date'])."</td><td>$res_prev_records[remarks]</td></tr>";}

else if ($res_prev_records['accepted_rejected']=='Accepted')
{echo "<tr bgcolor='#99FF33'><td>$res_prev_records[accepted_rejected]<td>$res_prev_records[role]</td><td>$emp_name</td><td>".dateconvert($res_prev_records['date'])."</td><td>$res_prev_records[remarks]</td></tr>";}

else if ($res_prev_records['accepted_rejected']=='Rejected')
{echo "<tr bgcolor='#FF8888'><td>$res_prev_records[accepted_rejected]<td>$res_prev_records[role]</td><td>$emp_name</td><td>".dateconvert($res_prev_records['date'])."</td><td>$res_prev_records[remarks]</td></tr>";}

}
echo "</table></center>";
echo "</table>".'</center>';

?>
<!--</table> -->
<?php
if($_SESSION['user_role'] == 'Cashier' && $status =='Completed')
{
?>
<center><table border="1" width="900">
<form name="frm_chashier" id="frm_chashier" method="post" action="#">
<tr><th colspan="2">CASHIER</th></tr>
<tr><td><b>CASHIER NAME</b></td><td><input type="text" name="txt_name" id="txt_name"  disabled="disabled" value="<?php echo $login_emp_name; ?>">
<input type="text" name="txt_emp_no" id="txt_emp_no" disabled="disabled" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none"></td></tr>
<tr><td><b>DATE</b></td><td><input type="text" name="txt_date" id = "txt_date" disabled="disabled"  value="<?php echo date('d/m/Y'); ?>" /></td></tr>
<tr><td><b>REMARK</b></td><td><input type="text" name="txt_remarks" id="txt_remarks" maxlength="200"/></td></tr>
<input type="text" name="txt_tablename" id="txt_tablename" value="<?php echo $table_name; ?>" style="display:none"/>
<input type="text" name="txt_primary_field" id="txt_primary_field" value="<?php echo $primary_field; ?>" style="display:none"/>
<input type="text" name="txt_primary_key" id="txt_primary_key" value="<?php echo $primary_key; ?>" style="display:none"/>
<tr><td colspan="2"><center>
<input type="button" name="btn_checked_approved_auhtorized_petty_cash" id="btn_checked_approved_auhtorized_petty_cash" value="Checked" onclick="checked_petty_cash();"/>
<input type="button" name="btn_petty_cash_rejection" id="btn_petty_cash_rejection" value="Reject" onclick="petty_cash_rejection()"/></center></td></tr>
<tr><td colspan="2"><center><div id="error_petty_cash"></div></center></td></tr>

</form>
</table></center>
<?php
}//end of if user_role=HOD
else if($_SESSION['user_role'] == 'Manager' && $status=='Checked By Cashier')
{
?>
<center><table border="1" width="900">
<form name="frm_manager_approve" id="frm_manager_approve" method="post" action="#">
<tr><th colspan="2">MANAGER APPROVE</th></tr>
<tr><td><b>MANAGER NAME</b></td><td><input type="text" name="txt_name" id="txt_name"  disabled="disabled" value="<?php echo $login_emp_name; ?>">
<input type="text" name="txt_emp_no" id="txt_emp_no" disabled="disabled" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none"></td></tr>
<tr><td><b>DATE</b></td><td><input type="text" name="txt_date" id = "txt_date" disabled="disabled"  value="<?php echo date('d/m/Y'); ?>" /></td></tr>
<tr><td><b>REMARK</b></td><td><input type="text" name="txt_remarks" id="txt_remarks" maxlength="200"/></td></tr>
<input type="text" name="txt_tablename" id="txt_tablename" value="<?php echo $table_name; ?>" style="display:none"/>
<input type="text" name="txt_primary_field" id="txt_primary_field" value="<?php echo $primary_field; ?>" style="display:none"/>
<input type="text" name="txt_primary_key" id="txt_primary_key" value="<?php echo $primary_key; ?>" style="display:none"/>
<tr><td colspan="2"><center><input type="button" name="btn_checked_approved_auhtorized_petty_cash" id="btn_checked_approved_auhtorized_petty_cash" value="Approve" onclick="petty_cash_approve_by_manager()"/>
<input type="button" name="btn_petty_cash_rejection" id="btn_petty_cash_rejection" value="Reject" onclick="petty_cash_rejection()"/>
<!--<input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" /> --></center></td></tr>
<tr><td colspan="2"><center><div id="error_petty_cash"></div></center></td></tr>
</form>
</table></center>
<?php
}//end of if user_role=Manger
//else if($_SESSION['user_role'] == 'Admin' && $status=='Approved By Manager')
//{
?>
<!--<center><table border="1" width="900">
<form name="frm_admin_authorize" id="frm_admin_authorize" method="post" action="#">
<tr><th colspan="2">ADMIN</th></tr>
<tr><td><b>ADMIN NAME</b></td><td><input type="text" name="txt_name" id="txt_name"  disabled="disabled" value="<?php echo $login_emp_name; ?>">
<input type="text" name="txt_emp_no" id="txt_emp_no" disabled="disabled" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none"></td></tr>
<tr><td><b>DATE</b></td><td><input type="text" name="txt_date" id = "txt_date" disabled="disabled" value="<?php echo date('d/m/Y'); ?>"/></td></tr>
<tr><td><b>REMARK</b></td><td><input type="text" name="txt_remarks" id="txt_remarks" maxlength="200"/></td></tr>
<input type="text" name="txt_tablename" id="txt_tablename" value="<?php echo $table_name; ?>" style="display:none"/>
<input type="text" name="txt_primary_field" id="txt_primary_field" value="<?php echo $primary_field; ?>" style="display:none"/>
<input type="text" name="txt_primary_key" id="txt_primary_key" value="<?php echo $primary_key; ?>" style="display:none"/>
<tr><td colspan="2"><center><input type="button" name="btn_checked_approved_auhtorized_petty_cash" id="btn_checked_approved_auhtorized_petty_cash" value="Authorize" onclick="petty_cash_authorized_by_admin()"/>
<input type="button" name="btn_petty_cash_rejection" id="btn_petty_cash_rejection" value="Reject" onclick="petty_cash_rejection()"/>
</center></td></tr>
<tr><td colspan="2"><center><div id="error_petty_cash"></div></center></td></tr>
</form>
</table></center> -->
<?php
//}//end of if user_role=admin

}//end of approve function

?>
<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>

