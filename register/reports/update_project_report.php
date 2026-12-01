<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
  
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>PROJECT REPORT</title>

</head>
<body>
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>
<script type="text/javascript">
	function validatetxtbox(id)
	{
	  var str = document.getElementById(id).value;
	  var iChars = "!#$%^*[]\\\'/{}|\"<>`~";
	  for (var i = 0; i < document.getElementById(id).value.length; i++) {
	  
      if (iChars.indexOf(document.getElementById(id).value.charAt(i)) != -1) {
    		alert ("The box has special characters. \nThese are not allowed.\n");
			document.getElementById(id).value = '';
    		return false;
        }
    }
	  
	}
	
 function display_requirement(id)
{
 if(id=='requirement_term_loan')
 {
   if(document.frm_update_project_report.requirement_term_loan.checked == true)
 {
     document.getElementById("cmb_name_of_the_bank_term_loan").disabled = false;
	 document.getElementById("cmb_branch_term_loan").disabled = false;
	 document.getElementById("txt_amount_term_loan").disabled = false;
 }
 if(document.frm_update_project_report.requirement_term_loan.checked == false)
 {
    
     document.getElementById("cmb_name_of_the_bank_term_loan").disabled = true;
	 document.getElementById("cmb_branch_term_loan").disabled = true;
	 document.getElementById("txt_amount_term_loan").disabled = true;
	 //for clear value
	 document.getElementById("cmb_name_of_the_bank_term_loan").value = 'select';
	 document.getElementById("cmb_branch_term_loan").value = 'select';
	 document.getElementById("txt_amount_term_loan").value = '';
	 
 } 
 }
 
 else if(id=='requirement_cash_credit')
{
 if(document.frm_update_project_report.requirement_cash_credit.checked == true)
 {
     document.getElementById("cmb_name_of_the_bank_cash_credit").disabled = false;
	 document.getElementById("cmb_branch_cash_credit").disabled = false;
	 document.getElementById("txt_amount_cash_credit").disabled = false;
 }
 if(document.frm_update_project_report.requirement_cash_credit.checked == false)
 {
     document.getElementById("cmb_name_of_the_bank_cash_credit").disabled = true;
	 document.getElementById("cmb_branch_cash_credit").disabled = true;
	 document.getElementById("txt_amount_cash_credit").disabled = true;
	 //for clear value
	 document.getElementById("cmb_name_of_the_bank_cash_credit").value = 'select';
	 document.getElementById("cmb_branch_cash_credit").value = 'select';
	 document.getElementById("txt_amount_cash_credit").value = '';
 }
 }
 else if(id=='requirement_bank_guarantee')
 {
  if(document.frm_update_project_report.requirement_bank_guarantee.checked == true)
 {
     document.getElementById("cmb_name_of_the_bank_guarantee").disabled = false;
	 document.getElementById("cmb_branch_guarantee").disabled = false;
	 document.getElementById("txt_amount_guarantee").disabled = false;
 }
 if(document.frm_update_project_report.requirement_bank_guarantee.checked == false)
 {
     document.getElementById("cmb_name_of_the_bank_guarantee").disabled = true;
	 document.getElementById("cmb_branch_guarantee").disabled = true;
	 document.getElementById("txt_amount_guarantee").disabled = true;
	 //for clear value
	 document.getElementById("cmb_name_of_the_bank_guarantee").value = 'select';
	 document.getElementById("cmb_branch_guarantee").value = 'select';
	 document.getElementById("txt_amount_guarantee").value = '';
 } 
 }
  
}
function button_enable()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_project_report');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
</script>

</head>
<form name="frm_update_project_report" action="../reports/update_project_report.php" target="_blank" method="post" id="frm_update_project_report">


<?php
$sql = mysql_query("select * from project_report where pcr_no='$_POST[cmb_pcr_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['pcr_no'];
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

<input type="text" name="cmb_pcr_no" id="cmb_pcr_no" value="<?php echo $_POST['cmb_pcr_no']; ?>" style="display:none" />
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>PROJECT REPORT</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>PCR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pcr_no" id="txt_pcr_no" size="10"  disabled="disabled" value="<?php echo $row['pcr_no']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>

   <!-- <option value="select">Select</option>-->
	<?php
	/*echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}*/

	?>
	<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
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

<tr><td> <b>Previous Token And Date</b></td><td>
<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[pcr_no]'");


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
</table>
<tr><td><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_the_firm']; ?>"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if($row['rd_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['rd_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['rd_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_authorized_signatory']; ?>"/></td></tr>
<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  disabled="disabled"/></td></tr>
<tr><td rowspan="4"><label><b>Address Of Business Place <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="200"value="<?php echo $row['address_of_business_place1']; ?>"></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place2" id = "txt_address_of_business_place2" size = "50" value="<?php echo $row['address_of_business_place2']; ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place3" id = "txt_address_of_business_place3" size = "50" value="<?php echo $row['address_of_business_place3']; ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place4" id = "txt_address_of_business_place4" size = "50" value="<?php echo $row['address_of_business_place4']; ?>"/></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['city']; ?>"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['pin_code']; ?>"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['state']; ?>"></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number'];?>" disabled="disabled"/></td></tr>
<tr><td rowspan="3"><label><b><br /><br /><br /><br /><br /><br /><br />Requirement</b></label></td><td><input type="checkbox" name="requirement_term_loan" id="requirement_term_loan" value="term loan" onchange="display_requirement(this.id)" <?php if($row['requirement_term_loan']=='term loan')  
{ ?> checked="checked" <?php } ?> /><label><b>Term Loan</b></label>

<table width="450">
<tr><td>Name Of The Bank</td><td><input type="text" name="cmb_name_of_the_bank_term_loan" id="cmb_name_of_the_bank_term_loan" style="width:150px" disabled="disabled" value="<?php echo $row['name_of_the_bank_term_loan'] ;?>" /></td></tr> 
</td></tr>

<tr><td>Branch</td><td><input type="text" name="cmb_branch_term_loan" id="cmb_branch_term_loan" style="width:150px" disabled="disabled" value="<?php echo $row['branch_term_loan'] ;?>" /></td></tr> 

<tr><td>Amount</td><td><input type="text" name="txt_amount_term_loan" id="txt_amount_term_loan" size="20" style="width:150px" disabled="disabled" value="<?php echo $row['amount_term_loan'] ;?>" /></td></tr>


</table>
</td></tr>




<tr><td><input type="checkbox" name = "requirement_cash_credit" id = "requirement_cash_credit" value="cash credit" onchange="display_requirement(this.id)" <?php if($row['requirement_cash_credit']=='cash credit')  
{ ?> checked="checked" <?php } ?>/><label><b>Cash Credit</b></label>


<table  width="450">
<tr><td>Name Of The Bank</td><td><input type="text" name="cmb_name_of_the_bank_cash_credit" id="cmb_name_of_the_bank_cash_credit" style="width:150px" disabled="disabled" value="<?php echo $row['name_of_the_bank_cash_credit'] ;?>" /> 
</td></tr>
<tr><td>Branch</td><td><input type="text" name="cmb_branch_cash_credit" id="cmb_branch_cash_credit" style="width:150px" disabled="disabled" value="<?php echo $row['branch_cash_credit'] ;?>" /></td></tr> 
<tr><td>Amount</td><td><input type="text" name="txt_amount_cash_credit" id="txt_amount_cash_credit" size="20" disabled="disabled" style="width:150px" value="<?php echo $row['amount_cash_credit'] ;?>" /></td></tr>
</table>
</td></tr>

<tr><td><input type="checkbox" name = "requirement_bank_guarantee" id = "requirement_bank_guarantee" value="bank guarantee" onchange="display_requirement(this.id)" <?php if($row['requirement_bank_guarantee']=='bank guarantee')  
{ ?> checked="checked" <?php } ?>/><label><b>Bank Guarantee</b></label>

<table  width="450">
<tr><td>Name Of The Bank</td><td><input type="text" name="cmb_name_of_the_bank_guarantee" id="cmb_name_of_the_bank_guarantee" style="width:150px" disabled="disabled" value="<?php echo $row['name_of_the_bank_guarantee'] ;?>" /> </td></tr>
<tr><td>Branch</td><td><input type="text" name="cmb_branch_guarantee" id="cmb_branch_guarantee" style="width:150px" disabled="disabled" value="<?php echo $row['branch_guarantee'] ;?>" /> </td></tr>
<tr><td>Amount</td><td><input type="text" name="txt_amount_guarantee" id="txt_amount_guarantee" size="20" disabled="disabled" style="width:150px"  value="<?php echo $row['amount_guarantee'] ;?>" /></td></tr></table>
</td></tr>
</table></td></tr>
</td></tr>
</table>



<table width="750" align="center" border="1"> 

<tr><td width="285"><label><b>Asset Purchase Quotation</b></label></td><td><input type="radio" name="rd_asset_purchase_quotation" id ="rd_asset_purchase_quotation" value="yes" <?php if($row['asset_purchase_quotation']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_asset_purchase_quotation" id ="rd_asset_purchase_quotation" value="no" <?php if($row['asset_purchase_quotation']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>Margin</b></label></td><td><input type="text" name="txt_margin" id="txt_margin" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['margin']; ?>"/></td></tr>

<tr><td><label><b>Rate Of Interest</b></label></td><td><input type="text" name="txt_rate_of_interest" id="txt_rate_of_interest" size="50" onkeyup="validatetxtbox(this.id);"  value="<?php echo $row['rate_of_interest']; ?>"></td></tr>

<tr><td><label><b>Moratorium Period</b></label></td><td><input type="text" name="txt_moratorium_period" id="txt_moratorium_period" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['moratorium_period']; ?>" ></td></tr>

<tr><td><label><b>Number Of Employee</b></label></td><td><input type="text" name="txt_number_employee" id="txt_number_employee" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['number_employee']; ?>"></td></tr>

<tr><td><label><b>Whether Registered Under SSI</b></label></td><td><input type="radio" name="rd_registered_under_ssi" id ="rd_registered_under_ssi" value="yes" <?php if($row['rd_registered_under_ssi']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_registered_under_ssi" id ="rd_registered_under_ssi" value="no" <?php if($row['rd_registered_under_ssi']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>Estimated Charges</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr><td><label><b>P A N of Proprietor/Firm<br />/Company/Partners/Directors</b></label></td><td><input type="text" name="txt_pan_proprietor" id ="txt_pan_proprietor" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['rd_pan_proprietor']; ?>"></td></tr>

<tr><td><label><b>Biodata of Proprietor/Firm<br />/Company/Partners/Directors</b></label></td><td><input type="radio" name="rd_biodata_proprietor" id ="rd_biodata_proprietor" value="yes" <?php if($row['rd_biodata_proprietor']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_biodata_proprietor" id ="rd_biodata_proprietor" value="No" <?php if($row['rd_biodata_proprietor']=='yes')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>If Partnership Firm:Partnership Deed</b></label></td><td><input type="radio" name="rd_if_partnership_firm_deed" id ="rd_if_partnership_firm_deed" value="yes" <?php if($row['rd_if_partnership_firm_deed']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_if_partnership_firm_deed" id ="rd_if_partnership_firm_deed" value="no" <?php if($row['rd_if_partnership_firm_deed']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>If Private Limitated Company:<br />Memorandum And Artical of Association </b></label></td><td><input type="radio" name="rd_if_private_lmt_comp_memo_artical" id ="rd_if_private_lmt_comp_memo_artical" value="yes" <?php if($row['rd_if_private_lmt_comp_memo_artical']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_if_private_lmt_comp_memo_artical" id ="rd_if_private_lmt_comp_memo_artical" value="no" <?php if($row['rd_if_private_lmt_comp_memo_artical']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>Profession Tax Number of Proprietor/Partners <br />/Directors And Company</b></label></td><td><input type="text" name="txt_profession_tax_number" id="txt_profession_tax_number" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['profession_tax_number']; ?>"></td></tr>

<tr><td><label><b>Installed Capacity </b></label></td><td><input type="text" name="txt_installed_capacity" id ="txt_installed_capacity" size ="20" value="<?php echo $row['installed_capacity']; ?>"/></td></tr>
<tr><td><label><b>Proposed Capacity</b></label></td><td><input type="text" name="txt_proposed_capacity" id ="txt_proposed_capacity" size = "20" value="<?php echo $row['proposed_capacity']; ?>"/></td></tr>

<tr><td><label><b>Electricity Load</b></label></td><td><input type="text" name="txt_electricity_load" id="txt_electricity_load" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['electricity_load']; ?>"></td></tr>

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


<tr style="display:none;"><td><label><b>Work Done By</b></label></td>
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
<?php
}
?>
<div id="error"></div>
</form>
</body>
</html>
