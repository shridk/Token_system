


<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />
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
	
	function display_no_emp_text()
{
for (var i=0; i < document.frm_update_profession_tax_assessment.rd_stat_salaries_employee.length; i++)
{
 if(document.frm_update_profession_tax_assessment.rd_stat_salaries_employee[i].checked)
 {
    str1 = document.frm_update_profession_tax_assessment.rd_stat_salaries_employee[i].value;
	
	if(str1 == 'recived')
	{
	 document.getElementById("txt_number_of_employee").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_number_of_employee").disabled = true;
	 document.getElementById("txt_number_of_employee").value = '';
	 }
 }
}

}



	</script>
<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />

</script>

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

<style type="text/css">
	body { background: #fff; color: #333; font-family: helvetica, arial, sans-serif; margin: 30px; font-size: 15px;  }
	h1, h2, h3 { color: #000; }
	h2, h3 { margin: 30px 0 10px 0; }
	h2:first-child, h3:first-child { margin-top: 0; }
	p, .p { margin: 10px 0 20px 0; }
	input.time, input.date { font-size: 13px; }
	input.time { width: 80px; }
	input.date { width: 90px; }
	a { color: #00f; }
	h1 a { color: #000; }
	image { border: 0; }

	.example { border: 1px solid #ddd; background: #f4f4f4; padding: 10px; margin: 10px 0 30px 0; }
	.example h3 { margin: 0 0 10px 0; }
	.example p { margin: 20px 0 0 0; }

	.code { font-family: Consolas, Monaco, "Courier New", Courier; margin: 20px 0 0 0; background: #333; }

	#container { margin: 0 auto; width: 700px; }
	h1 { font-size: 3.8em; color: #000; margin: 0 0 35px 0; }
	h1 .small { font-size: 0.4em; }*/
	h1 a { text-decoration: none }*/
	h2 { font-size: 1.5em; color: #000; }
	.byline { font-size: 1.5em; font-weight: bold; margin: 20px 0 0 0; }
	.byline a { text-decoration: none; }
	.description { font-size: 1.2em; margin: 20px 0 40px 0; font-style: italic;}
	#download { float: right; padding-top: 35px; }
	pre { background: #000; color: #fff; padding: 15px;}
	hr { border: 0; width: 80%; border-bottom: 1px solid #aaa}
	.footer { text-align:center; padding-top:30px; font-style: italic; }

	div.ui-datepicker { font-size: 11px; }
  </style>
	
   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Profession Tax Assessment</title>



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
                                                <?php include('generic_logout.php'); ?>
                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">
</div>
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




<form name="frm_update_profession_tax_assessment"  action="../reports/update_profession_tax_assessment.php" target="_blank" method="post" id="frm_update_profession_tax_assessment">
<?php
$sql = mysql_query("select * from profession_tax_assessment where pta_no='$_POST[cmb_pta_no]'");
while($row = mysql_fetch_assoc($sql))
{
	$code = $row['pta_no'];
	$client_code = $row['cust_code'];
	$financial_year = $row['year'];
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
<tr><td colspan="4"><h2><center>PROFESSION TAX ASSESSMENT</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>P.T.A No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pta_no" id="txt_pta_no" size="10" disabled="disabled" value="<?php echo $row['pta_no']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
	<option value="<?php echo $row['token_no']; ?>" selected="selected"><?php echo $row['token_no']; ?></option>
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
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[pta_no]'");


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
<tr><td width="350"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value="<?php echo $row['pan_no'];  ?>" /></td></tr>

<tr><td><label><b>Name Of The Firm</b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" value="<?php echo $row['name_of_the_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"><input type="text" name="txt_pta_no_for_report" id="txt_pta_no_for_report" size="10" value="<?php echo $row['pta_no']; ?>" style="display:none"/></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor" <?php if($row['rd_constitution']=='Proprietor')  
{ ?> checked="checked" <?php } ?>/><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['rd_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['rd_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" value="<?php echo $row['name_of_authorized_signatory']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<tr><td rowspan="4"><b>Address Of Business Place</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50"  value="<?php echo $row['address_of_business_place1']; ?>" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50"  value="<?php echo $row['address_of_business_place2']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50"  value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50"  value="<?php echo $row['address_of_business_place4']; ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city"  value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state"  value="<?php echo $row['state']; ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode"  value="<?php echo $row['pincode']; ?>" /></td></tr>

<tr><td><b>Professional Tax Paid Total Amount</b></td><td><input type="text" name="txt_professional_tax_paid_total_amount" id="txt_professional_tax_paid_total_amount" value="<?php echo $row['professional_tax_paid_total_amount']; ?>" /></td></tr>
<tr><td><b>Difference In Amount</b></td><td><input type="text" name="txt_difference_in_amount" id="txt_difference_in_amount" value="<?php echo $row['difference_in_amount']; ?>" /></td></tr>
<tr><td><b>Year Of Latest Assessment</b></td><td><input type="text" name="txt_year_of_latest_assessment" id="txt_year_of_latest_assessment" value="<?php echo $row['year_of_latest_assessment']; ?>" /></td></tr>


<tr><td width="350"><b>Period</b></td><td><input type="text" name="txt_period1" id="txt_period1" size="20" value="<?php echo dateconvert($row['period1']); ?>" disabled="disabled"/><button id="f_btn2">...</button> To <input type="text" name="txt_period2" id="txt_period2" size="20" value="<?php echo dateconvert($row['period2']); ?>" disabled="disabled"/><button id="f_btn3">...</button> </td></tr>

<tr style="display:none"><td><label><b>Statement Salaries Paid Month Wise</b></label></td><td><input type="radio" name="rd_stat_salaries_paid_monthwise" id ="rd_stat_salaries_paid_monthwise" value="recived" <?php if($row['rd_stat_salaries_paid_monthwise']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_stat_salaries_paid_monthwise" id ="rd_stat_salaries_paid_monthwise" value="not recived" <?php if($row['rd_stat_salaries_paid_monthwise']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>


<!--change -->

<tr><td><label><b>Statement Of Salaries Employee Wise <br />(Number Of Employee In Each Category Of P.T)</b></label></td><td><input type="radio" name="rd_stat_salaries_employee" id ="rd_stat_salaries_employee" value="recived" <?php if($row['rd_stat_salaries_employee']=='recived')  
{ ?> checked="checked" <?php } ?> onclick="display_no_emp_text()"/><b>Received</b><input type="radio" name="rd_stat_salaries_employee" id ="rd_stat_salaries_employee" value="not recived" <?php if($row['rd_stat_salaries_employee']=='not recived')  
{ ?> checked="checked" <?php } ?> onclick="display_no_emp_text()"/><b>Not Received</b></b><br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Number Of Employees</b> <input type="text" name="txt_number_of_employee" id="txt_number_of_employee" size="20" disabled="disabled" value="<?php echo $row['number_of_employee']; ?>" /></td></td></tr>

<!--change -->

<tr style="display:none"><td><label><b>Statement Profession Tax Paid Month Wise</b></label></td><td><input type="radio" name="rd_statement_prof_tax_paid_monthwise" id ="rd_statement_prof_tax_paid_monthwise" value="yes" <?php if($row['rd_statement_prof_tax_paid_monthwise']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" name="rd_statement_prof_tax_paid_monthwise" id ="rd_statement_prof_tax_paid_monthwise" value="no" <?php if($row['rd_statement_prof_tax_paid_monthwise']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>

<tr><td><label><b>Arrange Challan Profession Tax Paid Month Wise</b></label></td><td><input type="radio" name="rd_arrange_challan_prof_tax_paid_monthwise" id ="rd_arrange_challan_prof_tax_paid_monthwise" value="yes" <?php if($row['rd_arrange_challan_prof_tax_paid_monthwise']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="radio" name="rd_arrange_challan_prof_tax_paid_monthwise" id ="rd_arrange_challan_prof_tax_paid_monthwise" value="no" <?php if($row['rd_arrange_challan_prof_tax_paid_monthwise']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>

<tr><td><label><b>Copy Of Balance Sheet And Profit And Loss Account</b></label></td><td><input type="radio" name="rd_copy_balance_sheet_profit_loss_account" id ="rd_copy_balance_sheet_profit_loss_account" value="recived" <?php if($row['rd_copy_balance_sheet_profit_loss_account']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_copy_balance_sheet_profit_loss_account" id ="rd_copy_balance_sheet_profit_loss_account" value="not recived" <?php if($row['rd_copy_balance_sheet_profit_loss_account']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Copy Of Profession Tax Registration Certificate</b></label></td><td><input type="radio" name="rd_copy_prof_tax_regi_certificate" id ="rd_copy_prof_tax_regi_certificate" value="recived" <?php if($row['rd_copy_prof_tax_regi_certificate']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_copy_prof_tax_regi_certificate" id ="rd_copy_prof_tax_regi_certificate" value="not recived" <?php if($row['rd_copy_prof_tax_regi_certificate']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Copy Of Challan Profession Tax Paid For<br />Proprietary/Partners/Company(Rs. 2500 Each)</b></label></td><td><input type="radio" name="rd_copy_challan_prof_tax_paid" id ="rd_copy_challan_prof_tax_paid" value="recived" <?php if($row['rd_copy_challan_prof_tax_paid']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_copy_challan_prof_tax_paid" id ="rd_copy_challan_prof_tax_paid" value="not recived" <?php if($row['rd_copy_challan_prof_tax_paid']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr><td><label><b>Letter of Authority In Form 709</b></label></td><td><input type="radio" name="rd_letter_authority_form709" id ="rd_letter_authority_form709" value="recived" <?php if($row['rd_letter_authority_form709']=='recived')  
{ ?> checked="checked" <?php } ?>/><b>Received</b><input type="radio" name="rd_letter_authority_form709" id ="rd_letter_authority_form709" value="not recived" <?php if($row['rd_letter_authority_form709']=='not recived')  
{ ?> checked="checked" <?php } ?>/><b>Not Received</b></td></tr>

<tr><td><label><b>Any Other Information</b></label></td><td><input type="text" name="txt_any_other_information" id="txt_any_other_information" size="50" value="<?php echo $row['any_other_information']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Bill Number </b></label><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td><td><b>Date</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" value="<?php echo dateconvert($row['bill_date']); ?>" disabled="disabled"/><button id="f_btn4">...</button></td></tr>

<tr><td><label><b>Amount</b></label></td><td><input type="text" name="txt_amount" id="txt_amount" size="50" value="<?php echo $row['amount']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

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
while($row_emp_work_done_by = mysql_fetch_array($result)) 
{
echo "<option value='$row_emp_work_done_by[emp_no]'>$row_emp_work_done_by[emp_name]</option>";
}

?>
</select></td></tr>

<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_update_profession_tax_assessment" id="btn_update_profession_tax_assessment" value="Update" onclick="update_profession_tax_assessment()"/></center>
</td></tr>
</table>

<table width="750">
<tr><td id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
</form>

<?php
include("complete_forms.php");
?>
<tr><td><center>
<?php
complete_forms('profession_tax_assessment','pta_no',$_POST['cmb_pta_no'], 'Update');
?>

</center></td></tr>
<tr><td><center><div id="error"></div></center></td></tr>

<tr><td><center><input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /></center></td></tr>
<tr><td><center>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('profession_tax_assessment','pta_no','Form',$_POST['cmb_pta_no'],$client_code,$financial_year,'', 'Update');
?></center></td></tr>

</table>

<?php
/*include("../../view/generic_approve_authorize.php");
generic_approve_authorize('profession_tax_assessment','pta_no',$_POST['cmb_pta_no']);*/
?>

<table width="750">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('profession_tax_assessment','pta_no',$code,'','');
?>
</td></tr>
<tr><td><?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'PROFESSION TAX ASSESSMENT','update_profession_tax_assessment.php',$_POST,'cmb_pta_no',$code, 'Update');
?></td></tr>
</table>

<?php
}                  //end of fetch data
?>


<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->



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