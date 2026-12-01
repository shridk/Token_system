<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>C FORM REGISTER</title>
</head>
<body>
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>
<form name="frm_update_c_form_register" action="#" method="post" id="frm_update_c_form_register">

<?php
$sql = mysql_query("select * from c_form_register where cfr_no='$_POST[cmb_cfr_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['cfr_no'];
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
<tr><td colspan="2"><h2><center>C Form Register</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>C.F.R No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_cfr_no" id="txt_cfr_no" size="10"   value="<?php echo $row['cfr_no']; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y') ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" >
<!--    <option value="<?php /*echo $row['token_no'];*/ ?>" selected="selected"><?php /*echo $row['token_no'];*/ ?></option>
-->	<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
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
	}
	else
	{echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";}
	?>
	</select>
	
</td>
</tr>
<tr style="display:none"><td> <b>Previous Token And Date</b></td><td>
<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[cfr_no]'");


	while($r_form_token = mysql_fetch_assoc($sq_form_token))
	{
	  $sq_date = mysql_query("select date from client_info where token_no='$r_form_token[token_no]'");
	  while($r_form_token_date = mysql_fetch_assoc($sq_date))
	  {
	  echo "<tr><td>".$r_form_token['token_no'];
	  echo "</td><td>".$r_form_token_date['date'];
	  echo "</td></tr>";
	  }
	}
?>
</table>
<tr><td width="350"><label><b>Name of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" value="<?php echo $row['name_of_the_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if($row['rd_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['rd_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['rd_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>

<tr><td><label><b>Name of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" value="<?php echo $row['name_of_authorized_signatory']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<tr><td rowspan="4"><b>Address Business Place</b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" value="<?php echo $row['address_of_business_place1']; ?>" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4']; ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>" /></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no"value="<?php echo $row['pan_number'];?>" /></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value="<?php echo $row['year'];?>" /></td></tr>

</table>
<?php 
$sql5 = mysql_query("select * from cms_purchase_bill where cfr_no='$_POST[cmb_cfr_no]'");
while($row_h = mysql_fetch_assoc($sql5))
{
?>
<form name="cms_puchase_bill" id="cms_purchase_bill" >
<center>								
<table width="750" border="2">
<tr><td colspan="7"><center><b>Statement of Requirement of Statutory Forms</b></center></td></tr>
<tr style="display:none;"><td><b>C.F.R No.</b></td><td><input type="text" name="txt_cfr_no_for_cms" id="txt_cfr_no_for_cms" value="<?php echo $_POST['cmb_cfr_no']?>" style="display:none" /></td></tr>
<tr><td><b>Name of Form Issuing Dealer</b></td><td><input type="text" name="txt_name_of_issuing_dealer" id="txt_name_of_issuing_dealer" size="30"  value="<?php echo $row_h['name_of_the_form_issuing_dealer']?>" /></td>
<td><b>Email id</b></td><td colspan="4"><input type="text" name="txt_email_id" id="txt_email_id" value="<?php echo $row_h['name_of_the_form_issuing_dealer']?>"/></td></tr>

<tr><td><b>CST TIN</b></td><td><input type="text" name="txt_cst_tin" id="txt_cst_tin" size="20" value="<?php echo $row_h['cst_tin_no']?>" /></td>
<td><b>Location of Main POB</b></td><td colspan="4"><input type="text" name="txt_location_of_main_pob" id="txt_location_of_main_pob" value="<?php echo $row_h['location_of_main_pob']?>"/></td></tr>

<tr><td><b>Date of Application</b></td><td><input type="text" name="txt_date_of_application" id="txt_date_of_application" size="20"  value="<?php echo dateconvert($row_h['date_of_application'])?>" /></td>
<td><b>Mobile No</b></td><td colspan="4"><input type="text" name="txt_mob_no" id="txt_mob_no" value="<?php echo $row_h['mob_no']?>"/></td></tr>
</table>
</center>
<?php }?>
<center><table width="750" border="1">
<tr style="display:none"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="45"><b><center><font size="-2">Form Type.</font></center></b></td><td width="65"><b><center><font size="-2">Name of the form Accepting Dealer*</font></center></b></td><td width="65"><b><center><font size="-2">CST RC/CST TIN of the form Accepting Dealer*</font></center></b></td><td width="70"><b><center><font size="-2">Period of Transaction<br /><b>(From)</b>&nbsp;&nbsp;<b>(To)</b></font></center></b></td><td width="30"><b><center><font size="-2">Total No.Of<br /> Transaction </font></center></b></td><td width="60"><b><font size="-2">Total Value of Transaction including Tax</font></b></b></td><td width="40"><b><font size="-2">Description<br /> of the Major Goods</font></b></b></td><td width="60"><b><font size="-2">Email Id</font></b></td><td width="60"><b><font size="-2">Mobile No</font></b></td></tr>
</table>
</font>
<table width="750" id="dataTable" border="1">
<?php 
$i = 1;
$sql2 = mysql_query("select * from cms_purchase_bill_lines where cfr_no='$_POST[cmb_cfr_no]' order by sr_no");
while($row1 = mysql_fetch_assoc($sql2))
{
?>

<tr><TD width="5" style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD><td width="10" style="display:none;"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()"  disabled="disabled"  value="<?php echo $i; ?>" /></td><td><input type="text" name="cmb_form_type" id="cmb_form_type" value="<?php echo $row1['form_type'];?>" size="5" /></td><td width="150"><input type="text" name="txt_name_of_the_accepting_dealer" size="7" value="<?php echo $row1['name_of_the_form_accepting_dealer']?>"/>
</td><td width="100"><input type="text" name="txt_cst_rc" id="txt_cst_rc" size="7" value="<?php echo $row1['cst_rc']?>" /></td>
<td><input type="text" name="txt_period_of_transaction_from" id="txt_period_of_transaction_from" size="2" value="<?php echo $row1['period_of_transaction_from'];?>" /></td>
<td><input type="text" name="txt_period_of_transaction_to" id="txt_period_of_transaction_to" size="2" value="<?php echo $row1['period_of_transaction_to']?>" /></td>
<td width="200"><input type="text" name="txt_total_no_of_transaction" id="txt_total_no_of_transaction" size="3" value="<?php echo $row1['total_no_transaction']?>" /></td>
<td width="200"><input type="text" name="txt_total_value_of_transaction_including_tax" id="txt_total_value_of_transaction_including_tax" size="4" value="<?php echo $row1['total_value_of_transaction_including_tax']?>" /></td>
<td width="200"><input type="text" name="txt_desc_of_major_goods" id="txt_desc_of_major_goods" size="6" value="<?php echo $row1['description_of_goods']?>" /></td>
<td width="200"><input type="text" name="txt_email_id" id="txt_email_id" size="6" value="<?php echo $row1['email_id']?>"/></td>
<td width="200"><input type="text" name="txt_mobile_no" id="txt_mobile_no" size="6" value="<?php echo $row1['mob_no']?>" /></td>
</tr>
<?php
$i = $i + 1;
 }
 ?>
</table> 
<table width="750" border="1">
<tr style="display:none"><td ><label><b>CMS Purchases Bills</b></label></td><td><input type="text" name="txt_cms_purchases_bill" id="txt_cms_purchases_bill" size="50" value="<?php echo $row['cms_purchases_bill']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>

<tr ><td width="350"><label><b>Shown In Vat Return</b></label></td><td><input type="radio" name="rd_shown_vat_return_Not_revised_return" id ="rd_shown_vat_return_Not_revised_return" value="yes" <?php if($row['shown_vat_return_Not_revised_return']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_shown_vat_return_Not_revised_return" id ="rd_shown_vat_return_Not_revised_return" value="no" <?php if($row['shown_vat_return_Not_revised_return']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>

<tr><td><label><b>VAT Challan Paid</b></label></td><td><input type="radio" name="rd_vat_challan_paid" id ="rd_vat_challan_paid" value="yes" <?php if($row['vat_challan_paid']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_vat_challan_paid" id ="rd_vat_challan_paid" value="no" <?php if($row['vat_challan_paid']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>

<tr><td><label><b>Estimated Charges</b><br />(Including out of Pocket Expense and Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Prepared By</b></label></td>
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
$result = mysql_query($sq4);
while($row_for_emp = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_emp[emp_no]'>$row_for_emp[emp_name]</option>";
}

?>
</select></td></tr>
</table>
</center>
<?php
}
?>

<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->

</form>

</body>
</html>