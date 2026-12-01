<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>RECEIPT AND PAYMENT</title>
</head>
<body>
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>

<form name="frm_update_tax_payment_register" action="#" method="post" id="frm_update_tax_payment_register">

<?php

$sql = mysql_query("select * from tax_payment_register where tpr_no='$_POST[cmb_tpr_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['tpr_no'];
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
<table align="center" border="1" width="820">
<tr><td colspan="2"><center><h2>RECEIPT AND PAYMENT</h2></center></td></tr>
<tr><td colspan="2" align="center"><label><b>T.P.R No.<font color="#FF0000">*</font></b></label>
<input type="text" name="txt_tpr_no" id="txt_tpr_no" size="10" onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['tpr_no']; ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font> </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" >
<!--   <option value="<?php echo $row['token_no']; ?>" selected="selected"><?php /* echo $row['token_no'];*/ ?></option>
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
<tr><td><label><b>Name Of Client<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_client" id="txt_name_client" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_client']; ?>"></td></tr>

<tr><td><label><b>Company<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_company" id="txt_company" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['company']; ?>"></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number']; ?>" /></td></tr>

<tr><td width="350"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year'];?>" /></td></tr>

<tr><td width="350"><label><b>Payment Details<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_payment_details" id ="rd_payment_details" value="yes" onclick="display_text(this.id)"  <?php if($row['payment_details']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes&nbsp;&nbsp;<input type="radio" name="rd_payment_details" id ="rd_payment_details" value="no" onclick="display_text(this.id)" <?php if($row['payment_details']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>Type<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_cin_no" id = "txt_cin_no" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['cin_no']; ?>"/></td></tr>

<tr style="display:none"><td><label><b>Period </b></label></td><td><input type="text" name="txt_period" id="txt_period" size="10" value="<?php echo dateconvert($row['period']); ?>"/><label><b>&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;</b></label><input type="text" name="txt_period_to" id="txt_period_to" size="10" value="<?php echo dateconvert($row['period_to']); ?>"/></td></tr>

</table>
<table width="820" border="1" align="center">
<tr><td colspan="10"><b><center>Receipt</b></center></td></tr>
<tr style="display:none"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('table_tax_payment')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('table_tax_payment')" /></td></tr>
<tr><td width="30"><b><center>Sr.No</center></b></td><td width="180"><b><center>Task</center></b></td><td width="120" colspan="2"><b><center>Period</center></b></td></b></td><td width="80"><b><center>Task Amount</center></b></td><td width="80"><b><center>Interest <br />Amount</b></center></td><td width="80"><b><center>E- Payment</center></b></td><td width="80"><b><center>Fees</center></b></td><td width="80"><b><center>Misc.</center></b></b></td><td width="60"><b><center>Total</center></b></b></td></tr>
<tr><td></td><td></td><td width="70"><b><center>From</center></b></td><td width="70"><b><center>To</center></b></td><td colspan="6"></td></tr>
</table>

<table width="750" id="table_tax_payment" border="1" align="center">
<?php 
$i=1;
$sql5 = mysql_query("select * from tax_payment_details where reciept_no='$_POST[cmb_tpr_no]' order by sir_no");
while($row_h = mysql_fetch_assoc($sql5))
{
?>
<tr><TD width="5" style="display:none"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td><td width="100"><input type="text" size="" name="txt_task_name" id="txt_task_name" size="5" value="<?php echo $row_h['task_name']; ?>"/>

<!--<option>INCOME TAX</option><option>VAT</option><option>CST</option><option>SERVICE TAX</option><option>TDS</option><option>PROF. TAX</option><option>LBT</option><option>OTHER</option></select>-->
</td>
<td width="40"><input type="text" name="txt_from_period" id="txt_from_period" size="5" value="<?php echo $row_h['period_from']; ?>" /></td>
<td width="40"><input type="text" name="txt_to_period" id="txt_to_period" size="5" value="<?php echo $row_h['period_to']; ?>" /></td>
<td width="40"><input type="text" name="txt_task_amount" id="txt_task_amount" size="6" value="<?php echo $row_h['task_amount']; ?>" onkeyup="caltot()" onfocus="calctotal()" /></td>
<td width="80"><input type="text" name="txt_interest_amount" id="txt_interest_amount" size="6" value="<?php echo $row_h['interst_amount']; ?>" onkeyup="caltot()" onfocus="calctotal()" /></td>
<td width="100"><input type="text" name="txt_e_payment" id="txt_e_payment" size="6"  value="<?php echo $row_h['e_payment']; ?>" onkeyup="caltot()" onfocus="calctotal()"  /></td>
<td width="100"><input type="text" name="txt_fees" id="txt_fees" size="6" value="<?php echo $row_h['fees']; ?>" onkeyup="caltot()" onfocus="calctotal()" /></td>
<td width="100"><input type="text" name="txt_misc" id="txt_misc" size="5" value="<?php echo $row_h['misc']; ?>" onkeyup="caltot()" onfocus="calctotal()" /></td>
<td width="100"><input type="text" name="txt_total" id="txt_total" size="5" value="<?php echo $row_h['total']; ?>" onfocus="calctotal()"  /></td>
</tr>
<?php
$i=$i+1 ;
 }

?>
</table> 
<table width="820" border="1" align="center">
<tr><td width="775"><b>Grand Total</b></td><td><input type="text" name="txt_grand_total" id="txt_grand_total" size="6" value="<?PHP echo $row['grand_total']; ?>" onfocus="calctotal()" /></td></tr>
</table>
<table width="820" border="1" align="center">
<tr><td colspan="10"><b><center>Payment</b></center></td></tr>
<tr style="display:none"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow1('table_tax_payment_amount')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow1('table_tax_payment_amount')" /></td></tr>
<tr><td width="70"><b><center>Sr.No</center></b></td><td width="135"><b><center>Task</center></b></td><td colspan="2" width="100"><b><center>Period</center></b></td><td width="80"><b><center>Payment Amount</center></b></td><td width="80"><b><center>Interest Amount</center></b></td><td width="90"><b><center>Total Payment Amount</center></b></td><td width="80"><b><center>Payment Date</center></b></td><td><b>CIN Number</b></td></tr>
<tr><td></td><td></td><td width="70"><b><center>From</center></b></td><td width="70"><b><center>To</center></b></td><td colspan="6"></td></tr>

</table></table></table>

<table width="820" id="table_tax_payment_amount" border="1" align="center">
<?php 
$s=1;
$sql_amount = mysql_query("select * from tax_payment_amount_details where tpr_no='$_POST[cmb_tpr_no]' order by sr_no");
while($row_a = mysql_fetch_assoc($sql_amount))
{
?>
<tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $s; ?>" disabled="disabled" /></td><td width="150"><select name="txt_task_name" id="txt_task_name" style="width:130px;">
<?php echo "<option value = '$row_a[task_name]' selected = 'selected'>$row_a[task_name]</option>";?> 
<!--<option>INCOME TAX</option><option>VAT</option><option>CST</option><option>SERVICE TAX</option><option>TDS</option><option>PROF. TAX</option><option>LBT</option><option>OTHER</option></select>-->
</td>
<td width="40"><input type="text" name="txt_from_period_payment" id="txt_from_period_payment" size="6" value="<?php echo $row_a['from_period_payment'] ?>"  /></td>
<td width="40"><input type="text" name="txt_to_period_payment" id="txt_to_period_payment" size="6" value="<?php echo $row_a['to_period_payment'] ?>"  /></td>
<td width="40"><input type="text" name="txt_payment_amount" id="txt_payment_amount" size="6" onkeyup="cal_total_payment()" value="<?php echo $row_a['payment_amount'] ?>" /></td>
<td width="40"><input type="text" name="txt_payment_interest_amount" id="txt_payment_interest_amount" size="8" onkeyup="cal_total_payment()" onfocus="calctotal_tax_payment()" value="<?php echo $row_a['payment_interest_amount'] ?>"  /></td>
<td width="40"><input type="text" name="txt_total_payment_amount" id="txt_total_payment_amount" size="8" onkeyup="cal_total_payment()" onfocus="calctotal_tax_payment()" value="<?php echo $row_a['total_payment_amount'] ?>"  /></td>
<td width="40"><input type="text" name="txt_payment_date" id="txt_payment_date" size="8" onkeyup="cal_total_payment()" onfocus="calctotal_tax_payment()" value="<?php echo $row_a['payment_date'] ?>"  /></td>
<td width="40"><input type="text" name="txt_cin_number" id="txt_cin_number" size="8" onkeyup="cal_total_payment()" onfocus="calctotal_tax_payment()" value="<?php echo $row_a['cin_number'] ?>"  /></td>
</tr>
<?php
$s=$s+1 ;
 }

?>
</table>
<table width="820" border="1" align="center">
<tr><td width="535"><b>Payment</b></td><td><input type="text" name="txt_payment_total" id="txt_payment_total" size="10" onfocus="cal_net_amount()"  value="<?PHP echo $row['payment_total']; ?>"   /></td></tr>
<tr><td width="535"><b>Net Amount</b></td><td><input type="text" name="txt_net_amount" id="txt_net_amount" size="10" onfocus="cal_net_amount()"  value="<?PHP echo $row['net_amount']; ?>"   /></td></tr>

</table>

<table width="750" style="display:none";>
<tr><td colspan="2" align="center"><b>Taxes</b></td></td>

<tr><td><label><b>1.Income Tax </b></label></td><td><input type="text" name="txt_income_tax" id="txt_income_tax" size="50"  onkeyup="calculate_total();"  value="<?php echo $row['income_tax']; ?>"></td></tr>

<tr><td><label><b>2.VAT </b></label></td><td><input type="text" name="txt_vat" id="txt_vat" size="50" onkeyup="validatetxtbox(this.id);"  onkeyup="calculate_total();" value="<?php echo $row['vat']; ?>"></td></tr>

<tr><td><label><b>3.Service Tax</b></label></td><td><input type="text" name="txt_service_tax" id="txt_service_tax" size="50" onkeyup="calculate_total();" value="<?php echo $row['service_tax']; ?>"></td></tr>

<tr><td><label><b>4.TDS</b></label></td><td><input type="text" name="txt_tds" id="txt_tds" size="50" onkeyup="calculate_total();" value="<?php echo $row['tds']; ?>"></td></tr>

<tr><td><label><b>5.Prof. Tax</b></label></td><td><input type="text" name="txt_prof_tax" id="txt_prof_tax" size="50" onkeyup="calculate_total();" value="<?php echo $row['prof_tax']; ?>"></td></tr>

<tr><td><label><b>Interest</b></label></td><td><input type="text" name="txt_interest" id="txt_interest" size="50" onkeyup="calculate_total();" value="<?php echo $row['interest']; ?>"></td></tr>

<tr><td><label><b>E Payment Charges</b></label></td><td><input type="text" name="txt_e_payment_charges" id="txt_e_payment_charges" size="50" onkeyup="calculate_total();" value="<?php echo $row['e_payment_charges']; ?>"></td></tr>

<tr><td><label><b>Fees And Other</b></label></td><td><input type="text" name="txt_fees_other" id="txt_fees_other" size="50" onkeyup="calculate_total();" value="<?php echo $row['fees_other']; ?>"></td></tr>

<tr><td><label><b>Total</b></label></td><td><input type="text" name="txt_total" id="txt_total" size="50" onkeyup="calculate_total();" value="<?php echo $row['total']; ?>" ></td></tr>
</table>
<table width="820" border="1" align="center">
<tr><td width="350"><label><b>Cheque Number </b></label><input type="text" name="txt_cheque_number" id="txt_cheque_number" size="25" onkeyup="validatetxtbox(this.id);"  maxlength ="11" value="<?php echo $row['cheque_number']; ?>"></td><td><b>Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" name="txt_cheque_date" id="txt_cheque_date" size="25" value="<?php echo dateconvert($row['cheque_date']); ?>"/></td></tr>

<tr><td><label><b>Bank</b></label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="txt_bank" id="txt_bank" size="25" value="<?php echo $row['bank']; ?>"></td><td><label><b>Branch</b></label>&nbsp;&nbsp;<input type="text" name="txt_branch" id="txt_branch" size="25" value="<?php echo $row['branch']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Receiver</b></label></td>
<td><select name="txt_receiver" id="txt_receiver">

<?php
$sq42 ="select emp_name from emp where emp_no='$row[receiver]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[receiver]' selected = 'selected'>$row42[emp_name]</option>";

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_for_receiver = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_receiver[emp_no]'>$row_for_receiver[emp_name]</option>";
}

?>
</select></td></tr>


<tr style="display:none"><td><label><b>Attended By</b></label></td>
<td><select name="txt_attended_by" id="txt_attended_by">
<?php
$sq42 ="select emp_name from emp where emp_no='$row[attended_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[attended_by]' selected = 'selected'>$row42[emp_name]</option>";

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_for_attended = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_attended[emp_no]'>$row_for_attended[emp_name]</option>";
}

?>
</select></td></tr>

<tr style="display:none"><td><label><b>Authorized By</b></label></td>
<td><select name="txt_authorised_by" id="txt_authorised_by">

<?php
$sq42 ="select emp_name from emp where emp_no='$row[authorised_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[authorised_by]' selected = 'selected'>$row42[emp_name]</option>";

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_for_authorised = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_authorised[emp_no]'>$row_for_authorised[emp_name]</option>";
}

?>
</select></td></tr>

</table>
<?php
}   //end of fetch data
?>
<!--<div id="error"></div>-->
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->


</body>
</html>