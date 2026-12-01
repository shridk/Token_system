<?php
//tablename is name of db table primary_field is the column name and primary_key is value of primary key element (id)
function dateconvert_generic_remark($regis_date) {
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
function generic_remarks($tablename,$primary_field,$primary_key,$add_or_update,$start_code)
{
$sql_login_name = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
$res_login_name = mysql_fetch_assoc($sql_login_name);
$login_emp_name = $res_login_name['emp_name'];
?>

<?php

////////// Code for test




///////////////////end

if($add_or_update != 'Add')
{

$sql_prev_records = mysql_query("select * from generic_remarks where tablename='".$tablename."' and id='".$primary_key."'");
echo "<table border='1' width='750'>";
echo "<tr><th colspan='4'><center><b>Previous Remarks</b></center></th></tr>";
echo "<tr><th>By</th><th>Name</th><th>Date</th><th width='50%'>Remark</th></tr>";
while ($res_prev_records = mysql_fetch_assoc($sql_prev_records))
{
$sql_emp_name = mysql_query("select * from emp where emp_no='$res_prev_records[by_emp]'");
$res_emp_name = mysql_fetch_assoc($sql_emp_name);
$emp_name = $res_emp_name['emp_name'];
echo "<tr><td>$res_prev_records[role]</td><td>$emp_name</td><td>".dateconvert_generic_remark($res_prev_records['date'])."</td><td>$res_prev_records[remarks]</td></tr>";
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
<input type="text" name="txt_add_or_update" id="txt_add_or_update" value="<?php echo $add_or_update; ?>" style="display:none"/>
<input type="text" name="txt_start_code" id="txt_start_code" value="<?php echo $start_code; ?>" style="display:none"/>
<tr><td colspan="2"><center><input type="button" name="btn_generic_remarks" id="btn_generic_remarks" value="Update Remarks" onclick="generic_remarks()"/>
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
