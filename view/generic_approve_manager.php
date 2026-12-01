<?php

function dateconvert_generic_approve($regis_date) {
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


//tablename is name of db table primary_field is the column name and primary_key is value of primary key element (id)
function generic_approve_authorize($tablename,$primary_field,$primary_key)
{
$sql_login_name = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
$res_login_name = mysql_fetch_assoc($sql_login_name);
$login_emp_name = $res_login_name['emp_name'];

$sql_check = mysql_query("select * from ".$tablename." where ".$primary_field."='".$primary_key."'");
$res_check = mysql_fetch_assoc($sql_check);
$generic_status = $res_check['generic_status'];
?>

<?php
$sql_prev_records = mysql_query("select * from generic_approvals where tablename='".$tablename."' and id='".$primary_key."'");
//echo "<table border='1' width='750'>";
echo '<center>'.'<table border="1" width="750" align="center">';
echo "<tr><th>Accepted/Rejected</th><th>By</th><th>Name</th><th>Date</th><th>Remark</th></tr>";
while ($res_prev_records = mysql_fetch_assoc($sql_prev_records))
{
$sql_emp_name = mysql_query("select * from emp where emp_no='$res_prev_records[by]'");
$res_emp_name = mysql_fetch_assoc($sql_emp_name);
$emp_name = $res_emp_name['emp_name'];
if ($res_prev_records['accepted_rejected']=='Rejected')
{echo "<tr bgcolor='#FFDDDD'><td>$res_prev_records[accepted_rejected]<td>$res_prev_records[role]</td><td>$emp_name</td><td>".dateconvert_generic_approve($res_prev_records['date'])."</td><td>$res_prev_records[remarks]</td></tr>";
}
else if ($res_prev_records['accepted_rejected']=='Accepted')
{echo "<tr bgcolor='#DDFFDD'><td>$res_prev_records[accepted_rejected]<td>$res_prev_records[role]</td><td>$emp_name</td><td>".dateconvert_generic_approve($res_prev_records['date'])."</td><td>$res_prev_records[remarks]</td></tr>";}

}
//echo "</table>";
echo "</table>".'</center>';

?>
</table>
<?php
if($_SESSION['user_role']=='Department head' && $generic_status=='')
{
?>
<center><table border="1" width="750">
<form name="frm_generic_hod" id="frm_generic_hod" method="post" action="#">
<tr><th colspan="5">HOD</th></tr>
<tr><td><b>By</b></td><td colspan="4"><input type="text" name="txt_name" id="txt_name"  disabled="disabled" value="<?php echo $login_emp_name; ?>">
<input type="text" name="txt_emp_no" id="txt_emp_no" disabled="disabled" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none"></td></tr>
<tr><td><b>Date</b></td><td colspan="4"><input type="text" name="txt_date" id = "txt_date" disabled="disabled"  value="<?php echo date('d-m-Y'); ?>" /></td></tr>
<tr><td><b>Remarks</b></td><td colspan="4"><input type="text" name="txt_remarks" id="txt_remarks" maxlength="200"/></td></tr>
<input type="text" name="txt_tablename" id="txt_tablename" value="<?php echo $tablename; ?>" style="display:none"/>
<input type="text" name="txt_primary_field" id="txt_primary_field" value="<?php echo $primary_field; ?>" style="display:none"/>
<input type="text" name="txt_primary_key" id="txt_primary_key" value="<?php echo $primary_key; ?>" style="display:none"/>
<tr><td colspan="5"><center><input type="button" name="btn_generic_hod" id="btn_generic_hod" value="Approve" onclick="generic_hod()"/>
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>

<tr><td colspan="5"><center><div id="error"></div></center></td></tr>
</form>
</table></center>
<!--<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script>  -->
<?php
}//end of if user_role=HOD
else if($_SESSION['user_role']=='Manager' && $generic_status=='Approved By HOD')
{
?>
<center><table border="1" width="750">
<form name="frm_generic_approve" id="frm_generic_approve" method="post" action="#">
<tr><th colspan="5">Manager</th></tr>
<tr><td><b>By</b></td><td colspan="4"><input type="text" name="txt_name" id="txt_name"  disabled="disabled" value="<?php echo $login_emp_name; ?>">
<input type="text" name="txt_emp_no" id="txt_emp_no" disabled="disabled" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none"></td></tr>
<tr><td><b>Date</b></td><td colspan="4"><input type="text" name="txt_date" id = "txt_date" disabled="disabled"  value="<?php echo date('d-m-Y'); ?>" /></td></tr>
<tr><td><b>Remarks</b></td><td colspan="4"><input type="text" name="txt_remarks" id="txt_remarks" maxlength="200"/></td></tr>
<input type="text" name="txt_tablename" id="txt_tablename" value="<?php echo $tablename; ?>" style="display:none"/>
<input type="text" name="txt_primary_field" id="txt_primary_field" value="<?php echo $primary_field; ?>" style="display:none"/>
<input type="text" name="txt_primary_key" id="txt_primary_key" value="<?php echo $primary_key; ?>" style="display:none"/>
<tr><td colspan="5"><center><input type="button" name="btn_generic_approve" id="btn_generic_approve" value="Approve" onclick="generic_approve()"/>
<input type="button" name="btn_rejection" id="btn_rejection" value="Reject" onclick="generic_reject()"/>
<input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" /></center></td></tr>
<tr><td colspan="5"><center><div id="error"></div></center></td></tr>
</form>
</table></center>
<!--<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script>  -->
<?php
}


}//end of approve function

?>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script> 

