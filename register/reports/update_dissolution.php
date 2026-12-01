

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Partnership Dissolution</title>
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>


</head>

<form name="frm_update_partnership_diss" action="../reports/update_dissolution.php" target="_blank" method="post" id="frm_update_partnership_diss">

<?php
$sql = mysql_query("select * from partnership_dissolution where pd_no='$_POST[txt_pd_no_for_print]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['pd_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];

?>
<?php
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

<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>Partnership Dissolution</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>PD No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pd_no" id="txt_pd_no" size="10" disabled="disabled" value="<?php echo $row['pd_no']; ?>"  /><input type="text" name="txt_pd_no_for_print" id="txt_pd_no_for_print" size="10" value="<?php echo $row['pd_no']; ?>" style="display:none"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
    
	<?php
	/*echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}*/
	
	?>
	<?php
	
	if ($_POST['txt_origin'] == 'client_token')
    { echo "<option value='$_POST[token_no]' selected='selected'>$_POST[token_no]</option>";}
	else if ($_POST['txt_origin'] == 'direct_update_forms')
	{
	echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	/*while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}*/
	}
	else
	{echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";}
	?>
	</select>
	
</td>
</tr>

<tr><td> <b>Previous Token And Date</b></td><td>

<table width="100%" border="1"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[pd_no]'");


	while($r_form_token = mysql_fetch_assoc($sq_form_token))
	{
	  $sq_date = mysql_query("select date from client_info where token_no='$r_form_token[token_no]'");
	  while($r_form_token_date = mysql_fetch_assoc($sq_date))
	  {
	  echo "<tr><td>".$r_form_token['token_no'];
	  echo "</td><td>".dateconvert($r_form_token_date['date']);
	  echo "</td></tr>";
	  }
	}
?>
</table></td></tr>

<!--<tr><td><b>Upload Document</b></td><td>\forms_doc <input type="text" id="txt_upload_file" name="txt_upload_file" disabled="disabled" value="<?php /*echo $row['upload_file'];*/ ?>"/></td></tr> -->
<tr><td><label><b>Name Of The Partnership Firm </b></label></td><td><input type="text" name="txt_name_partnership_firm" id="txt_name_partnership_firm" size="50" value="<?php echo $row['name_partnership_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50" disabled="disabled"></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" disabled="disabled"/>e.g 2013-2014</td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number']; ?>" disabled="disabled"/></td></tr>

<tr><td><label><b>Date Of Dissolution</b></label></td><td><input type="text" name="txt_date_diss" id="txt_date_diss" size="20" value="<?php echo dateconvert($row['date_diss']); ?>" disabled="disabled"><button id="f_btn2">...</button></td></tr>


<tr><td><label><b>Reasons For Dissolution<font color="#FF0000">*</font></b></label></td><td>
<textarea name="txt_reasion_diss" id="txt_reasion_diss"  onkeyup="validatetxtbox(this.id);" rows="2" cols="38" ><?php echo $row['reasion_diss']; ?></textarea>
</td></tr>

<tr><td><label><b>Details Of Assets And Liabilities To be Distributed After Dissolution</b></label></td><td>
<textarea name="txt_detail_of_diss" id="txt_detail_of_diss"  onkeyup="validatetxtbox(this.id);" rows="2" cols="38"><?php echo $row['detail_of_diss']; ?></textarea>
</td></tr>


<tr><td><label><b>Whether Partnership Firm is Registered</b></label></td><td><input type="radio" name="rdb_firm_regi" id="rdb_firm_regi" value="yes" <?php if($row['rdb_firm_regi']=='yes')  
{ ?> checked="checked" <?php } ?>>Yes&nbsp;&nbsp; &nbsp; 	&nbsp;&nbsp;<input type="radio" name="rdb_firm_regi" id="rdb_firm_regi" value="no" <?php if($row['rdb_firm_regi']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>

<tr><td><label><b>Obtain Original Partnership Deed</b></label></td><td><input type="radio" name="rdb_obtain_ori_partnership_deed" id="rdb_obtain_ori_partnership_deed" value="yes" <?php if($row['obtain_ori_partnership_deed']=='yes')  
{ ?> checked="checked" <?php } ?>>Yes&nbsp;&nbsp; &nbsp; 	&nbsp;&nbsp;<input type="radio" name="rdb_obtain_ori_partnership_deed" id="rdb_obtain_ori_partnership_deed" value="no" <?php if($row['obtain_ori_partnership_deed']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>



<tr><td rowspan="4"><label><b>Address Of Firm</b></label></td><td><input type="text" name="txt_address_firm1" id="txt_address_firm1" size="50" onkeyup="validatetxtbox(this.id);" maxlength ="30" value="<?php echo $row['address_firm1']; ?>"></td></tr>
<tr><td><input type="text" name="txt_address_firm2" id="txt_address_firm2" size="50" value="<?php echo $row['address_firm2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_firm3" id="txt_address_firm3" size="50" value="<?php echo $row['address_firm3']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_firm4" id="txt_address_firm4" size="50" value="<?php echo $row['address_firm4']; ?>"/></td></tr>
<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>"/></td></tr>
</table>

<table width="750" border="1" align="center">

<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="30"><b><center>Sr.No</center></b></td><td width="130"><b><center>NAME OF ASSETS</center></b></td><td width="120"><b><center>BOOK VALUE</center></b></td><td width="180"><b><center>MARKET VALUE</b></center></td><td width="130"><b><center>MODE OF DISTRIBUTION</center></b></td></tr>
</table>
<table width="750" id="dataTable" border="1" align="center">
<?php 
$s=1;
$sql_assets = mysql_query("select * from partnership_dissolution_assets where pd_no='$_POST[txt_pd_no_for_print]' order by sr_no");
while($row_assets = mysql_fetch_assoc($sql_assets))
{

?>

<tr><TD width="5" style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $s; ?>" disabled="disabled" /></td><td width="110"><input type="text" name="txt_name_of_assets" id="txt_name_of_assets" value="<?php echo $row_assets['name_of_assets']; ?>" size="20"/>
</td><td width="30"><input type="text" name="txt_book_value" id="txt_book_value" size="18" value="<?php echo $row_assets['book_value']; ?>" /></td>
<td width="190"><input type="text" name="txt_market_value" id="txt_market_value" size="20" value="<?php echo $row_assets['market_value']; ?>" /></td>
<td width="100"><input type="text" name="txt_mode_of_distribution" id="txt_mode_of_distribution" size="20" value="<?php echo $row_assets['mode_of_distribution']; ?>" /></td>
</tr>
<?php
$s = $s + 1;
 } ?>

</table> 

<table width="750" border="1" align="center">

<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow1('dataTable1')" />
 <INPUT type="button" value="Delete Row" onClick="deleteRow1('dataTable1')" /></td></tr>
<tr><td width="30"><b><center>Sr.No</center></b></td><td width="130"><b><center>NAME OF LIABILITIES</center></b></td><td width="120"><b><center>BOOK VALUE</center></b></td><td width="180"><b><center>MARKET VALUE</b></center></td><td width="130"><b><center>MODE OF DISTRIBUTION</center></b></td></tr>
</table>
<table width="750" id="dataTable1" border="1" align="center">
<?php 
$i=1;
$sql_liabilities = mysql_query("select * from partnership_dissolution_liabilities where pd_no='$_POST[txt_pd_no_for_print]' order by sr_no");
while($row_liabilities = mysql_fetch_assoc($sql_liabilities))
{

?>

<tr><TD width="5" style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td><td width="110"><input type="text" name="txt_name_of_assets" id="txt_name_of_assets" value="<?php echo $row_liabilities['name_of_liabilities']; ?>" size="20"/>
</td><td width="30"><input type="text" name="txt_book_value" id="txt_book_value" size="17" value="<?php echo $row_liabilities['book_value']; ?>" /></td>
<td width="190"><input type="text" name="txt_market_value" id="txt_market_value" size="20" value="<?php echo $row_liabilities['market_value']; ?>" /></td>
<td width="100"><input type="text" name="txt_mode_of_distribution" id="txt_mode_of_distribution" size="20" value="<?php echo $row_liabilities['mode_of_distribution']; ?>" /></td>
</tr>
<?php
$i = $i + 1;
 } ?>

</table> 

<table width="750" border="1" align="center">


<tr><td><label><b>Profit Sharing Ratio Of Partners</b></label></td><td><input type="text" name="txt_pro_sharing_ratio" id="txt_pro_sharing_ratio" size="50" value="<?php echo $row['pro_sharing_ratio']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>

<tr><td><label><b>Form To Be Signed By All Partners And Notarized </b></label></td><td><input type="radio" name="rdb_signed_all_partners" id="rdb_signed_all_partners" value="yes" <?php if($row['signed_all_partners']=='yes')  
{ ?> checked="checked" <?php } ?>>Yes&nbsp;&nbsp; &nbsp; 	&nbsp;&nbsp;<input type="radio" name="rdb_signed_all_partners" id="rdb_signed_all_partners" value="no" <?php if($row['signed_all_partners']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>



<tr><td><label><b>Estimated Charges <br /> (Including Government fees And Out Of Pocket Expenses And Stamp Paper )</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>" ></td></tr>

<tr style="display:none;"><td><label><b>Prepared By</b></label></td>
<td><select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
<?php
$sq42 ="select emp_name from emp where emp_no='$row[prepared_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[prepared_by]' selected = 'selected'>$row42[emp_name]</option>";
$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row1 = mysql_fetch_array($result1)) 
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
?>
</select></td></tr>


<tr style="display:none"><td><label><b>Work Done By</b></label></td>
<td><select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php
$sq42 ="select emp_name from emp where emp_no='$row[work_done_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[work_done_by]' selected = 'selected'>$row42[emp_name]</option>";

$sq4 = "select * from emp";
$result22 = mysql_query($sq4);
while($row22 = mysql_fetch_array($result22)) 
{
echo "<option value='$row22[emp_no]'>$row22[emp_name]</option>";
}

?>
</select></td></tr>


</table>

<table id="bt_save" width="750">
<tr><td id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
</form>

<?php
include("generic_create_task.php"); 
?>
<?php
generic_create_task('partnership_dissolution','pd_no','Form',$_POST['cmb_pd_no']);
?>
</center>
</td></tr>
</table>

<table width="750">

<?php
include("generic_approve_authorize.php");
 

generic_approve_authorize('partnership_dissolution','pd_no',$_POST['cmb_pd_no']);


?>
<table width="750">
<tr><td><center>
<?php
include("complete_forms.php");
complete_forms('partnership_dissolution','pd_no',$_POST['cmb_pd_no']);

?>
</center></td></tr></table>
</table>


<?php
}
?>


</form>


</body>
</html>
