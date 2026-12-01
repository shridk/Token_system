<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>


<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />


	<script type="text/javascript" src="../../js/jquery.min.js"></script>
  <script type="text/javascript" src="../../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../../css/jquery.timepicker.css" />
<meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../../css/rainbow.css" />

  <script type="text/javascript" src="../../js/jquery-ui.min.js"></script> 
  <link rel="stylesheet" type="text/css" href="../../css/jquery-ui.css" />

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>INCOME TAX ASSESSMENT</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
  
    <script type="text/javascript" src="../../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>

</head>
<body>
<div id="art-page-background-middle-texture">
<div id="art-page-background-glare-wrapper">
    <div id="art-page-background-glare"></div>
</div>
<div id="art-main">
    <div class="cleared reset-box"></div>
    <div class="art-box art-sheet">
        <div class="art-box-body art-sheet-body">
            <div class="art-header">
                <div class="art-logo">
<?php include('generic_logout.php'); ?>                                                </div>
                
            </div>
  
<div class="cleared reset-box"></div>
<div class="art-layout-wrapper">
                <div class="art-content-layout">
                    <div class="art-content-layout-row">
                        <div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
               <?php
				 include('read_xml_roles_forms.php');
				 $link = new roles_xml();
				 $link->displaylinks();
                 ?>
                
                                		<div class="cleared"></div>
                    </div>
                </div>
		<div class="cleared"></div>
    </div>
</div>

                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                    
                                                                            </div>
                                <div class="art-postcontent">
								
<script type="text/javascript">						

//for display text on click radio button

function display_text(id)
{
	if(id=='rd_get_details_invesment')
	{
	  for (var i=0; i < document.frm_update_income_tax_assessment.rd_get_details_invesment.length; i++)
	  {
		 if(document.frm_update_income_tax_assessment.rd_get_details_invesment[i].checked)
		 {
				str1 = document.frm_update_income_tax_assessment.rd_get_details_invesment[i].value;
				
				if(str1 == 'yes')
				{
				 document.getElementById("txt_get_details_invesment_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_get_details_invesment_text").disabled = true;
				 document.getElementById("txt_get_details_invesment_text").value = '';
				}
		 }
	  }
	}
	
	
	if(id=='rd_get_details_assets')
	{
	  for (var i=0; i < document.frm_update_income_tax_assessment.rd_get_details_assets.length; i++)
	  {
		 if(document.frm_update_income_tax_assessment.rd_get_details_assets[i].checked)
		 {
				str1 = document.frm_update_income_tax_assessment.rd_get_details_assets[i].value;
				
				if(str1 == 'yes')
				{
				 document.getElementById("txt_get_details_assets_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_get_details_assets_text").disabled = true;
				 document.getElementById("txt_get_details_assets_text").value = '';
				}
		 }
	  }
	}
	
	
	if(id=='rd_arrange_supporting_bill')
	{
	  for (var i=0; i < document.frm_update_income_tax_assessment.rd_arrange_supporting_bill.length; i++)
	  {
		 if(document.frm_update_income_tax_assessment.rd_arrange_supporting_bill[i].checked)
		 {
				str1 = document.frm_update_income_tax_assessment.rd_arrange_supporting_bill[i].value;
				
				if(str1 == 'yes')
				{
				 document.getElementById("txt_arrange_supporting_bill_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_arrange_supporting_bill_text").disabled = true;
				 document.getElementById("txt_arrange_supporting_bill_text").value = '';
				}
		 }
	  }
	}
	
	
	
	if(id=='rd_check_26_statement')
	{
	  for (var i=0; i < document.frm_update_income_tax_assessment.rd_check_26_statement.length; i++)
	  {
		 if(document.frm_update_income_tax_assessment.rd_check_26_statement[i].checked)
		 {
				str1 = document.frm_update_income_tax_assessment.rd_check_26_statement[i].value;
				
				if(str1 == 'yes')
				{
				 document.getElementById("txt_check_26_statement_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_check_26_statement_text").disabled = true;
				 document.getElementById("txt_check_26_statement_text").value = '';
				}
		 }
	  }
	}
	
	
	if(id=='rd_details_cash_details')
	{
	  for (var i=0; i < document.frm_update_income_tax_assessment.rd_details_cash_details.length; i++)
	  {
		 if(document.frm_update_income_tax_assessment.rd_details_cash_details[i].checked)
		 {
				str1 = document.frm_update_income_tax_assessment.rd_details_cash_details[i].value;
				
				if(str1 == 'recived')
				{
				 document.getElementById("txt_arrange_supporting_bill_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_arrange_supporting_bill_text").disabled = true;
				 document.getElementById("txt_arrange_supporting_bill_text").value = '';
				}
		 }
	  }
	}
	
	
	
	if(id=='rd_check_advance_tax')
	{
	  for (var i=0; i < document.frm_update_income_tax_assessment.rd_check_advance_tax.length; i++)
	  {
		 if(document.frm_update_income_tax_assessment.rd_check_advance_tax[i].checked)
		 {
				str1 = document.frm_update_income_tax_assessment.rd_check_advance_tax[i].value;
				
				if(str1 == 'yes')
				{
				 document.getElementById("txt_check_advance_tax_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_check_advance_tax_text").disabled = true;
				 document.getElementById("txt_check_advance_tax_text").value = '';
				}
		 }
	  }
	}
	
	
}

//disable save button
/*function button_enable(form)
{

var a = document.getElementById('txt_name_of_the_firm').value;
var b = document.getElementById('rd_constitution').value;
var c = document.getElementById('txt_name_of_authorized_signatory').value;
var d = document.getElementById('txt_address_of_business_place1').value;
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_income_tax_assessment');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}*/


</script>					



<form name="frm_update_income_tax_assessment" action="../reports/update_income_tax_assessment.php" target="_blank" method="post" id="frm_update_income_tax_assessment">


<table>
<tr><td colspan="2"><h2><center>INCOME TAX ASSESSMENT</center></h2></td></tr>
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

$sql = mysql_query("select * from income_tax_assessment where ita='$_POST[cmb_ita_no]'");
while($row = mysql_fetch_assoc($sql))
{

$code = $row['ita'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>

<tr style="display:none"><td><input type="text" name="txt_ita_no_report" id="txt_ita_no_report" size="10"  value="<?php echo $row['ita']; ?>" /></td></tr>
<tr><td colspan="2" align="center"><label><b>I.T.A No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_ita_no" id="txt_ita_no" size="10"  value="<?php echo $row['ita']; ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
    <option value="select">Select</option>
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

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[ita]'");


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


<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number']; ?>" disabled="disabled"/></td></tr>

<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" value="<?php echo $row['name_firm']; ?>"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor"  <?php if($row['radio_constitution']=='Proprietor')  
{ ?> checked="checked" <?php } ?> /><b>Proprietor</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"  <?php if($row['radio_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['radio_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50"value="<?php echo $row['name_authorised_signatory']; ?>"/></td></tr>

<tr><td rowspan="4"><b>Address Of Business Place</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" value="<?php echo $row['address_of_business_place1']; ?>" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4']; ?>"/></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>"/></td></tr>

<tr><td width="380"><label><b>Get Questionaire From Income Tax Officer</b></label></td><td><input type="radio" name="rd_get_qutioniare_income_tax" id ="rd_get_qutioniare_income_tax" value="recived" <?php if($row['rd_get_qutioniare_income_tax']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_get_qutioniare_income_tax" id ="rd_get_qutioniare_income_tax" value="not recived" <?php if($row['rd_get_qutioniare_income_tax']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>


<tr><td><label><b>Copy Of Balance Sheet,Profit And Loss Account,Income Tax Acknowledgement And Computation</b></label></td><td><input type="radio" name="rd_copy_balace_sheet_profit_loss" id ="rd_copy_balace_sheet_profit_loss" value="recived" <?php if($row['rd_copy_balace_sheet_profit_loss']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_copy_balace_sheet_profit_loss" id ="rd_copy_balace_sheet_profit_loss" value="not recived" <?php if($row['rd_copy_balace_sheet_profit_loss']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>


<tr><td><label><b>Get Details Of Invesments Made During The Year</b></label></td><td><input type="radio" name="rd_get_details_invesment" id ="rd_get_details_invesment" value="yes" onclick="display_text(this.id)" <?php if($row['rd_get_details_invesment']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_get_details_invesment" id ="rd_get_details_invesment" value="no" onclick="display_text(this.id)" <?php if($row['rd_get_details_invesment']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b> <input type="text" name="txt_get_details_invesment_text" id="txt_get_details_invesment_text" size="20" value="<?php echo $row['get_details_invesment_text']; ?>" disabled="disabled" /></td></tr>

<tr><td><label><b>Get Details Of Assets Addtion During The Year</b></label></td><td><input type="radio" name="rd_get_details_assets" id ="rd_get_details_assets" value="yes" onclick="display_text(this.id)" <?php if($row['rd_get_details_assets']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_get_details_assets" id ="rd_get_details_assets" value="no" onclick="display_text(this.id)"  <?php if($row['rd_get_details_assets']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b> <input type="text" name="txt_get_details_assets_text" id="txt_get_details_assets_text" size="20" value="<?php echo $row['get_details_assets_text']; ?>" disabled="disabled" /></td></tr>


<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr><td><label><b>Details Of All Bank Accounts with Xerox Copies </b></label></td><td><input type="radio" name="rd_details_bank_accounts" id ="rd_details_bank_accounts" value="recived" <?php if($row['rd_details_bank_accounts']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_details_bank_accounts" id ="rd_details_bank_accounts" value="not recived" <?php if($row['rd_details_bank_accounts']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Details of Cash Deposit During The Year (Uppend Text With) Ledger Account</b></label></td><td><input type="radio" name="rd_details_cash_details" id ="rd_details_cash_details" value="recived" onclick="display_text(this.id)" <?php if($row['rd_details_cash_details']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_details_cash_details" id ="rd_details_cash_details" value="not recived" onclick="display_text(this.id)" <?php if($row['rd_details_cash_details']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b>&nbsp;&nbsp;<input type="text" name="txt_arrange_supporting_bill_text" id="txt_arrange_supporting_bill_text" size="20" value="<?php echo $row['arrange_supporting_bill_text']; ?>"disabled="disabled"/></td></tr>

<tr><td><label><b>Check 26 As Statement On Income Tax Website</b></label></td><td><input type="radio" name="rd_check_26_statement" id ="rd_check_26_statement" value="yes" onclick="display_text(this.id)" <?php if($row['rd_check_26_statement']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_check_26_statement" id ="rd_check_26_statement" value="no" onclick="display_text(this.id)" <?php if($row['rd_check_26_statement']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b> <input type="text" name="txt_check_26_statement_text" id="txt_check_26_statement_text" size="20" value="<?php echo $row['check_26_statement_text']; ?>" disabled="disabled" /></td></tr>


<tr><td><label><b>Any Other Information</b></label></td><td><input type="text" name="txt_any_other_information" id="txt_any_other_information" size="50" value="<?php echo $row['any_other_information']; ?>"></td></tr>

<tr><td><label><b>Bill Number </b></label><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no']; ?>"></td><td><b>Date</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="25" disabled="disabled" value="<?php echo dateconvert($row['bill_date']); ?>"/><button id="f_btn4">...</button></td></tr>

<tr><td><label><b>Amount</b></label></td><td><input type="text" name="txt_amount" id="txt_amount" size="50" value="<?php echo $row['amount']; ?>"></td></tr>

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
echo "<option value = '$row[work_done_by]' selected = 'selected'>$row42[emp_name]</option>";

while($row_emp_work_done_by = mysql_fetch_array($result)) 
{
echo "<option value='$row_emp_work_done_by[emp_no]'>$row_emp_work_done_by[emp_name]</option>";
}

?>
</select></td></tr>


<tr><td id="bt_save" colspan="2">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_income_tax_assessment" id="btn_update_income_tax_assessment" value="Update" onclick="update_income_tax_assessment();"   /><!--<input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /> -->
<?php
complete_forms('income_tax_assessment','ita',$_POST['cmb_ita_no'], 'Update');
}
else
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>
</table>


<table width="750">
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('income_tax_assessment','ita',$_POST['cmb_ita_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_update_income_tax_assessment_print" id="btn_update_income_tax_assessment_print" value="Print" /></center></td></tr>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('income_tax_assessment','ita','Form',$_POST['cmb_ita_no'],$client_code,$financial_year,'','Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('income_tax_assessment','ita',$_POST['cmb_ita_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
</form>

<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('income_tax_assessment','ita',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
//print_r($_POST);
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'INCOME TAX ASSESSMENT','update_income_tax_assessment.php',$_POST,'cmb_ita_no',$code,'Update');
?>
</center></td></tr>

</table>


<?php
}      //end of featch value from db
?>


<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
  

<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_period1",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_period2",
        trigger    : "f_btn3",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	  
	  	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_bill_date",
        trigger    : "f_btn4",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	


<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../../js/jquery-1.4.js"></script>



<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 100%;">
       
       
    </div>
    </div>
</div>
<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 50%;">
        
    </div>
    </div>
</div>

                </div>
                <div class="cleared"></div>
                </div>

		<div class="cleared"></div>
    </div>
</div>

                          <div class="cleared"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cleared"></div>
            <div class="art-footer">
                <div class="art-footer-body">
                    <a href="#" class="art-rss-tag-icon" title="RSS"></a>
                            <div class="art-footer-text">
                               

<p>Copyright © 2011-12. Dahotre & Dahotre</p>
                                                            </div>
                    <div class="cleared"></div>
                </div>
            </div>
    		<div class="cleared"></div>
        </div>
    </div>
    <div class="cleared"></div>
    <p class="art-page-footer">Copyright © 2011-12. All Rights Reserved. Designed & Maintained By<a href="http://www.adikul.com/" target="_blank"> Aaditya Software Solutions</a></p>
    <div class="cleared"></div>
</div>
</div>

</body>
</html>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
</body>
</html>
