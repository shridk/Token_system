<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>E-TDS Filing</title>

</head>
<body>
<form action="#" name="frm_e_tds_filing"  method="post" target="_blank">
<table class="table" width="750" align="center" border="1">
<tr><td colspan="6"><h2 ><center>E-TDS FILING</center></h2></td></tr>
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
	
$sq = mysql_query("select * from e_tds_filing where etf_no='$_POST[cmb_etf_no]'");
while($row = mysql_fetch_assoc($sq))
{
if($row['bill_date']=='0000-00-00')
{
$row['bill_date']='';
}
if($row['amount']=='0')
{
$row['amount']='';
}
$code = $row['etf_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>


<tr><td colspan="6" width="250"><label><b>ETF No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_etf_no" id="txt_etf_no" size="10" value="<?php echo $row['etf_no'] ?>"  /><input type="text" name="txt_etf_no" id="txt_etf_no" size="10" value="<?php echo $row['etf_no'] ?>" style="display:none" /><!--<b>NWR No.</b>--><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10" style="display:none"/> <!--<b>VN No.</b>--><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" style="display:none"/>
<b>DATE</b><input type="text" name="txt_date" id="txt_date" value="<?php echo date('d/m/Y'); ?>" size="8" />
<b>TOKEN No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:80px" >
	<?php
	/*echo "<option value='$row[token_no]' selected='selected'> $row[token_no] </option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='12'");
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

<tr><td><label><b>NAME OF THE FIRM<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_frim" id="txt_name_of_frim" size="50" value="<?php echo $row['name_of_the_firm'] ?>" />
</td>
</tr>

<tr><td><b>TAN NUMBER</b></td><td colspan="5"><input type="text" name="txt_tan_number" id="txt_tan_number" size="30" value="<?php echo $row['tan_no'] ?>" /></td></tr>

<!--<tr><td colspan="6"><b><center>DETAILS OF DEDUCTEES</b></center></td></tr>
 -->
<!--<tr><td><b>NAME</b></td><td colspan="5"><input type="text" name="txt_name" id="txt_name" size="40" value="<?php echo $row['name_of_deductees'] ?>" /></td></tr>
 -->
<tr><td rowspan="4"><b>Address</b></td><td><input type="text" name="txt_address1" id="txt_address1" value="<?php echo $row['address1'] ?>"/></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" value="<?php echo $row['address2'] ?>" /></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3"  value="<?php echo $row['address3'] ?>"/></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" value="<?php echo $row['address4'] ?>"/></td></tr>

<tr><td><b>city</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city'] ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state'] ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode'] ?>" /></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value="<?php echo $row['pan_no'] ?>" /></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value="<?php echo $row['year'] ?>" disabled="disabled"/></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" value="<?php echo $row['cust_code'] ?>"  /></td></tr>



<tr><td width="400"><b>RETURN TYPE</b></td><td><input type="radio" name="rdb_type_of_return" id="rdb_type_Of_return" value="ORIGINAL" <?php if($row['type_of_return']=='ORIGINAL')  
{ ?> checked="checked" <?php } ?> /><b>ORIGINAL</b><input type="radio" name="rdb_type_of_return" id="rdb_type_Of_return" value="REVISED" <?php if($row['type_of_return']=='REVISED')  
{ ?> checked="checked" <?php } ?> /><b>REVISED</b></td></tr>

<tr><td width="400"><b>INFORMATION ABOUT RETURN</b></td><td><input type="radio" name="rdb_information_about_return" id="rdb_information_about_return" value="SALARY(24Q)" <?php if($row['information_about_return']=='SALARY(24Q)')  
{ ?> checked="checked" <?php } ?> /><b>SALARY (24Q) </b><input type="radio" name="rdb_information_about_return" id="rdb_information_about_return" value="OTHER(26Q)" <?php if($row['information_about_return']=='OTHER(26Q)')  
{ ?> checked="checked" <?php } ?> /><b>OTHER(26Q)</b></td></tr>

</table>

<table width="750" align="center" border="1">

<tr><td><b><b><center>NATURE OF PAYMENT</center></b></b></td><td><b><center>RATE OF TDS</center></b></td><td><b><center>AMOUNT PAID</center></b></td><td><b><center>AMOUNT DEDUCTED AS TDS</center></b></td></tr>

<tr><td><b>CONTRACTORS</b></td><td><input type="text" name="txt_rate_of_tds_contractors" id="txt_rate_of_tds_contractors" value="<?php echo $row['rate_of_tds_contractors'] ?>" onkeyup="calculate_total_rate_of_tds();" /></td>
<td><input type="text" name="txt_amount_paid_contractors" id="txt_amount_paid_contractors" value="<?php echo $row['amount_paid_contractors'] ?>" onkeyup="calculate_total_amount_paid()"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_contractors" id="txt_amount_deducted_as_tds_contractors" value="<?php echo $row['amount_deducted_as_tds_contractors'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>


<tr><td><b>INTEREST</b></td><td><input type="text" name="txt_rate_of_tds_interest" id="txt_rate_of_tds_interest" value="<?php echo $row['rate_of_tds_interest'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_interest" id="txt_amount_paid_interest" value="<?php echo $row['amount_paid_interest'] ?>" onkeyup="calculate_total_amount_paid()"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_interest" id="txt_amount_deducted_as_tds_interest" value="<?php echo $row['amount_deducted_as_tds_interest'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>

<tr><td><b>COMMISSION/ BROKERAGE</b></td><td><input type="text" name="txt_rate_of_tds_commission_brokerage" id="txt_rate_of_tds_commission_brokerage" value="<?php echo $row['rate_of_tds_commission_brokerage'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_commission_brokerage" id="txt_amount_paid_commission_brokerage" value="<?php echo $row['amount_paid_commission_brokerage'] ?>" onkeyup="calculate_total_amount_paid()"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_commission_brokerage" id="txt_amount_deducted_as_tds_commission_brokerage" value="<?php echo $row['amount_deducted_as_tds_commission_brokerage'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>


<tr><td><b>PROFESSIONAL FEES</b></td><td><input type="text" name="txt_rate_of_tds_professional_fess" id="txt_rate_of_tds_professional_fess" value="<?php echo $row['rate_of_tds_professional_fess'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_professional_fess" id="txt_amount_paid_professional_fess" value="<?php echo $row['amount_paid_professional_fess'] ?>" onkeyup="calculate_total_amount_paid()"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_professional_fess" id="txt_amount_deducted_as_tds_professional_fess" value="<?php echo $row['amount_deducted_as_tds_professional_fess'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>


<tr><td><b>RENT</b></td><td><input type="text" name="txt_rate_of_tds_rent" id="txt_rate_of_tds_rent" value="<?php echo $row['rate_of_tds_rent'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_rent" id="txt_amount_paid_rent" value="<?php echo $row['amount_paid_rent'] ?>" onkeyup="calculate_total_amount_paid()"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_rent" id="txt_amount_deducted_as_tds_rent"  value="<?php echo $row['amount_deducted_as_tds_rent'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>


<tr><td><b>SALARY</b></td><td><input type="text" name="txt_rate_of_tds_salary" id="txt_rate_of_tds_salary" value="<?php echo $row['rate_of_tds_salary'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_salary" id="txt_amount_paid_salary" value="<?php echo $row['amount_paid_salary'] ?>" onkeyup="calculate_total_amount_paid()" /></td>
<td><input type="text" name="txt_amount_deducted_as_tds_salary" id="txt_amount_deducted_as_tds_salary" value="<?php echo $row['amount_deducted_as_tds_salary'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>

<tr><td><b>OTHER</b></td><td><input type="text" name="txt_rate_of_tds_other" id="txt_rate_of_tds_other" value="<?php echo $row['rate_of_tds_other'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_other" id="txt_amount_paid_other" value="<?php echo $row['amount_paid_other'] ?>" onkeyup="calculate_total_amount_paid()" /></td>
<td><input type="text" name="txt_amount_deducted_as_tds_other" id="txt_amount_deducted_as_tds_other" value="<?php echo $row['amount_deducted_as_tds_other'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>


<tr><td><b>TOTAL</b></td><td><input type="text" name="txt_total_rate_of_tds" disabled="disabled" id="txt_total_rate_of_tds" onkeyup="calculate_total_rate_of_tds();" value="<?php echo $row['total_rate_of_tds'] ?>"/></td>
<td><input type="text" name="txt_total_amount_paid"  disabled="disabled" id="txt_total_amount_paid" value="<?php echo $row['total_amount_paid'] ?>"/></td>
<td><input type="text" name="txt_total_amount_deducted_as_tds"  disabled="disabled" id="txt_total_amount_deducted_as_tds" value="<?php echo $row['total_amount_deducted_as_tds'] ?>" /></td>
</tr>


<tr><td><b>DETAILS OF TDS PAYMENT MADE</b></td><td colspan="5"><input type="radio" name="rdb_details_of_tds_payment_made" id="rdb_details_of_tds_payment_made" value="CASH" onchange="dispaly_cash()" <?php if($row['details_of_tds_payment_made']=='CASH')  
{ ?> checked="checked" <?php } ?> /><b>CASH</b><input type="radio" name="rdb_details_of_tds_payment_made" id="rdb_details_of_tds_payment_made" value="CHEQUE" onchange="dispaly_cash()" <?php if($row['details_of_tds_payment_made']=='CHEQUE')  
{ ?> checked="checked" <?php } ?>  /><b>CHEQUE</b></td></tr>




<tr><td width="400"><b>BANK </b></td><td colspan="4"><input type="text" name="txt_bank_name" id="txt_bank_name" value="<?php echo $row['bank_name'] ?>" size="50" disabled="disabled"/></td></tr>

<!--new field -->
<tr><td width="400"><b>BRANCH</b></td><td colspan="4"><input type="text" name="txt_branch_of_bank" id="txt_branch_of_bank" size="50" value="<?php echo $row['branch_of_bank'] ?>" disabled="disabled"/></td></tr>

<tr><td width="395"><b>CHEQUE NUMBER</b></td><td colspan="4"><input type="text" name="txt_account_no" id="txt_account_no" size="50" value="<?php echo $row['account_no'] ?>" disabled="disabled"/></td></tr>




<!-- new field-->
<tr><td width="400"><b>AMOUNT</b></td><td colspan="4"><input type="text" name="txt_amount_of_cheque" id="txt_amount_of_cheque" size="50" value="<?php echo $row['amount_of_cheque'] ?>" /></td></tr>

<!--
<tr><td width="400"><b>BANK NAME:</b></td><td  colspan="4"><input type="text" name="txt_bank_name" id="txt_bank_name" value="<?php/*echo $row['bank_name'] */?>" /></td></tr>


<tr><td width="395"><b>ACCOUNT NO:</b></td><td colspan="4"><input type="text" name="txt_account_no" id="txt_account_no" value="<?php/* echo $row['account_no']*/ ?>" /></td></tr> -->



<tr><td><b>ESTIMATED CHARGES</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" value="<?php echo $row['estimated_charges'] ?>" /></td></tr>


<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no'] ?>" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" value="<?php echo dateconvert($row['bill_date']); ?>" /><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" value="<?php echo $row['amount'] ?>" /></center></tr>


<tr style="display:none"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<?php
$sq51 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
while($r1 = mysql_fetch_assoc($sq51))
{
  echo "<option value='$r1[emp_no]'>$r1[emp_name]</option>";
}
$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row11 = mysql_fetch_array($result1)) 
{
if($row11['emp_no'] != $row['prepared_by'])
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}
}

?>
</select>
</td></tr>


<tr style="display:none"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">
<select name="txt_work_done_by" id="txt_work_done_by">
<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}
$sq4= "select * from emp";
$result = mysql_query($sq4);
while($row1 = mysql_fetch_array($result)) 
{
if($row1['emp_no'] != $row['work_done_by'])
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
}

?>
</select>
</td></tr><tr style="display:none"><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">

<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_for_emp = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_emp[emp_no]'>$row_for_emp[emp_name]</option>";
}

?>

</select>
</td></tr>
</table>

<?php }?>
</body>
</html>
