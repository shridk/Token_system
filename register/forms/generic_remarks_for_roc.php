<?php
//tablename is name of db table primary_field is the column name and primary_key is value of primary key element (id)
function generic_remarks_for_roc($tablename,$primary_field,$primary_key,$roc_category,$add_or_update)
{
$sql_login_name = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
$res_login_name = mysql_fetch_assoc($sql_login_name);
$login_emp_name = $res_login_name['emp_name'];
?>

<?php

if($add_or_update != 'Add')
{
$sql_prev_records = mysql_query("select * from generic_remarks where tablename='".$tablename."' and id='".$primary_key."' and roc_category='".$roc_category."'");
echo "<table border='1' width='750'>";
echo "<tr><th colspan='4'><center><b>Previous Remarks</b></center></th></tr>";
echo "<tr><th>By</th><th>Name</th><th>Date</th><th width='50%'>Remark</th></tr>";
while ($res_prev_records = mysql_fetch_assoc($sql_prev_records))
{
$sql_emp_name = mysql_query("select * from emp where emp_no='$res_prev_records[by_emp]'");
$res_emp_name = mysql_fetch_assoc($sql_emp_name);
$emp_name = $res_emp_name['emp_name'];

//defination of function dateconvert is in main file which is included in forms
$prev_remark_date=dateconvert($res_prev_records['date']);
echo "<tr><td>$res_prev_records[role]</td><td>$emp_name</td><td>$prev_remark_date</td><td>$res_prev_records[remarks]</td></tr>";
}
echo "</table>";
}
?>
<center>
<table border="0" width="750">
<form name="frm_generic_remarks" id="frm_generic_remarks" method="post" action="#">
<tr><th colspan="2"><center><b>Enter New Remarks</b></center></th></tr>
<tr><td><b>By</b></td><td><input type="text" name="txt_name" id="txt_name"  disabled="disabled" value="<?php echo $login_emp_name; ?>">
<input type="text" name="txt_emp_no" id="txt_emp_no" disabled="disabled" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none"></td></tr>
<tr><td><b>Date</b></td><td><input type="text" name="txt_date" id = "txt_date" disabled="disabled"  value="<?php echo date('d-m-Y'); ?>" /></td></tr>
<tr><td><b>Remarks</b></td><td><input type="text" name="txt_generic_remarks" id="txt_generic_remarks" maxlength="200"/></td></tr>
<input type="text" name="txt_tablename" id="txt_tablename" value="<?php echo $tablename; ?>" style="display:none"/>
<input type="text" name="txt_primary_field" id="txt_primary_field" value="<?php echo $primary_field; ?>" style="display:none"/>
<input type="text" name="txt_primary_key" id="txt_primary_key" value="<?php echo $primary_key; ?>" style="display:none"/>
<input type="text" name="txt_roc_category" id="txt_roc_category" value="<?php echo $roc_category ?>" style="display:none"/>
<input type="text" name="txt_add_or_update" id="txt_add_or_update" value="<?php echo $add_or_update ?>" style="display:none"/>
<tr><td colspan="2"><center><input type="button" name="btn_generic_remarks" id="btn_generic_remarks" value="Update Remarks" onclick="generic_remarks_for_roc()"/>
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>


<tr><td colspan="2"><center><div id="error_remark"></div></center></td></tr>
</form>
</table>
</center>
<!--<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script>  -->

<?php
}

?>
