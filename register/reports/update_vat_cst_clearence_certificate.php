
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>VAT AND CST CLEARENCE CERTIFICATE</title>
</head>
<body>

<?php


function dateconvert($regis_date) 
	{
	list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
	$regis_date = "$year-$month-$day";
	$date='';
		if($regis_date=='00-00-0000')
		{
		 $date;
		}
		else
		{
		return $regis_date;
		}
	}
	
	
$cmb_vccc_no = $_POST['txt_vccc_no_for_report'];
$sq = mysql_query("select * from  vat_cst_clearence_certificate where vccc_no='$cmb_vccc_no'");
$row = mysql_fetch_assoc($sq);

?>

<form name="frm_vat_cst_clearence_certificate" action="#" method="post" id="frm_vat_cst_clearence_certificate">
<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>VAT AND CST CLEARENCE CERTIFICATE</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>VCCC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_vccc_no" id="txt_vccc_no" size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['vccc_no'] ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font> </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo dateconvert($row['date']); ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px">
    <option value="<?php echo $row['token_no']; ?>" selected="selected"><?php echo $row['token_no']; ?></option>
	<?php
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	
	?>
	</select>
	
</td>
</tr>
<tr><td><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_the_firm'] ?>"></td></tr>
<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary"  <?php if($row['constitution']=='Proprietary'){ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"  <?php if($row['constitution']=='Partnership'){ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['constitution']=='Private Limited'){ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_authorized_signatory'] ?>" /></td></tr>

<tr><td><label><b>PAN No<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" size="30" value="<?php echo $row['pan_no'] ?>"   maxlength ="30" ></td></tr>

<tr><td><label><b>Financial Year<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" size="30" value="<?php echo $row['year'] ?>"   maxlength ="30"  /></td></tr>

<tr style="display:none;"><td><label><b>Cust code<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" size="30" value="<?php echo $row['cust_code'] ?>"    maxlength ="30" disabled="disabled"></td></tr>
<tr><td><b>FEES</b></td><td><input type="radio" name="rdb_fess" id="rdb_fess" value="Recived"  <?php if($row['fees']=='Recived'){ ?> checked="checked" <?php } ?> />Recived<input type="radio" name="rdb_fess" id="rdb_fess" value="Not Recived" <?php if($row['fees']=='Not Recived'){ ?> checked="checked" <?php } ?> />Not Recived</td></tr>


<tr><td><b>AMOUNT RECEIVED</b></td><td><input type="text" name="txt_amount_recived" id="txt_amount_recived" value="<?php echo $row['amount_recived'] ?>"  /></td></tr>
<tr><td><b>BALANCE AMOUNT</b></td><td><input type="text" name="txt_balance_amount" id="txt_balance_amount" value="<?php echo $row['balance_amount'] ?>"  /></td></tr>
<tr><td><b>REMAINING AMOUNT</b></td><td><input type="text" name="txt_remaining_amount" id="txt_remaining_amount" value="<?php echo $row['remaining_amount'] ?>"  /></td></tr>

<tr><td><label><b>Period of Clearance Certificate</b></label></td><td><input type="text" name="txt_period_clearance_certi_start" id ="txt_period_clearance_certi_start" size="15" value="<?php echo dateconvert($row['period_clearance_certi_start']); ?>"/>To<input type="text" name="txt_period_clearance_certi_end" id ="txt_period_clearance_certi_end" size="15" value="<?php echo dateconvert($row['period_clearance_certi_end']); ?>"/></td></tr>


<tr><td><b>VAT And CST Return </b></td><td><input type="radio" name="rd_vat_cst_return_challan" id ="rd_vat_cst_return_challan" value="Received"  <?php if($row['vat_cst_return_challan']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_vat_cst_return_challan" id ="rd_vat_cst_return_challan" value="Not Received"  <?php if($row['vat_cst_return_challan']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><b>VAT Paid Challan</b></td><td><input type="radio" name="rd_vat_paid_challan" id ="rd_vat_paid_challan" value="Received" <?php if($row['vat_paid_challan']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_vat_paid_challan" id ="rd_vat_paid_challan" value="Not Received" <?php if($row['vat_paid_challan']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><b>Profession Tax Challan</b></td><td><input type="radio" name="rd_profession_tax_challan" id ="rd_profession_tax_challan" value="Received"  <?php if($row['profession_tax_challan']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_profession_tax_challan" id ="rd_profession_tax_challan" value="Not Received"  <?php if($row['profession_tax_challan']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><b>Previous Vat Clearance Certificate</b></td><td><input type="radio" name="rd_vast_clearance_certificate" id ="rd_vast_clearance_certificate" value="Received" onclick="display_vat_clearance_certificate_text()" <?php if($row['vast_clearance_certificate']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_vast_clearance_certificate" id ="rd_vast_clearance_certificate" value="Not Received" onclick="display_vat_clearance_certificate_text()" <?php if($row['vast_clearance_certificate']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received &nbsp;<input type="text" name="txt_vast_clearance_certificate" id="txt_vast_clearance_certificate" size="18" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['txt_vast_clearance_certificate'] ?>" /></td></tr>

<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges'] ?>"></td></tr>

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
$sq42 ="select emp_name from emp where emp_no='$row[prepared_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[prepared_by]' selected = 'selected'>$row42[emp_name]</option>";
$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>
</select></td></tr>

</table>


</form>


</body>
</html>
