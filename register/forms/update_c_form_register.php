<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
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
    <title>Update C Form Register</title>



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

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>C FORM REGISTER</title>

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
	
	</script>

</head>
<form name="frm_update_c_form_register" action="../reports/update_c_form_register.php" target="_blank" method="post" id="frm_update_c_form_register">
<input type="text" name="cmb_cfr_no" id="cmb_cfr_no" value="<?php echo $_POST['cmb_cfr_no']; ?>" style="display:none" />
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
<tr><td colspan="2"><h2><center>C FORM REGISTER</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>C.F.R No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_cfr_no" id="txt_cfr_no" size="10"  disabled="disabled" value="<?php echo $row['cfr_no']; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y') ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
    <option value="<?php echo $row['token_no']; ?>" selected="selected"><?php echo $row['token_no']; ?></option>
	<?php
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
<tr><td> <b>Previous Token And Date</b></td><td>
<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[cfr_no]'");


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
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no"value="<?php echo $row['pan_number'];?>" disabled="disabled"/></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value="<?php echo $row['year'];?>" disabled="disabled"/></td></tr>

</table>
<?php 
$sql5 = mysql_query("select * from cms_purchase_bill where cfr_no='$_POST[cmb_cfr_no]'");
while($row_h = mysql_fetch_assoc($sql5))
{
?>
<form name="cms_puchase_bill" id="cms_purchase_bill" >								
<table width="750">
<tr><td colspan="7"><center><b>Statement of Requirement of Statutory Forms</b></center></td></tr>
<tr style="display:none;"><td><b>C.F.R No.</b></td><td><input type="text" name="txt_cfr_no_for_cms" id="txt_cfr_no_for_cms" value="<?php echo $_POST['cmb_cfr_no']?>" style="display:none" /></td></tr>
<tr><td><b>Name of Form Issuing Dealer</b></td><td><input type="text" name="txt_name_of_issuing_dealer" id="txt_name_of_issuing_dealer" size="30"  value="<?php echo $row_h['name_of_the_form_issuing_dealer']?>" /></td>
<td><b>Email id</b></td><td colspan="4"><input type="text" name="txt_email_id" id="txt_email_id" value="<?php echo $row_h['name_of_the_form_issuing_dealer']?>"/></td></tr>

<tr><td><b>CST TIN</b></td><td><input type="text" name="txt_cst_tin" id="txt_cst_tin" size="20" value="<?php echo $row_h['cst_tin_no']?>" /></td>
<td><b>Location of Main POB</b></td><td colspan="4"><input type="text" name="txt_location_of_main_pob" id="txt_location_of_main_pob" value="<?php echo $row_h['location_of_main_pob']?>"/></td></tr>

<tr><td><b>Date of Application</b></td><td><input type="text" name="txt_date_of_application" id="txt_date_of_application" size="20"  value="<?php echo dateconvert($row_h['date_of_application'])?>" disabled="disabled"/><button id="f_btn2">...</button></td>
<td><b>Mobile No</b></td><td colspan="4"><input type="text" name="txt_mob_no" id="txt_mob_no" value="<?php echo $row_h['mob_no']?>"/></td></tr>
</table>
<?php }?>

<center><table width="750" border="1">
<tr style="display:none"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="20"><b><center><font size="-2">Sr.No.</font></center></b></td><td width="50"><b><center><font size="-2">Form Type.</font></center></b></td><td width="60"><b><center><font size="-2">Name of the form Accepting Dealer*</font></center></b></td><td width="60"><b><center><font size="-2">CST RC/CST TIN of the form Accepting Dealer*</font></center></b></td><td width="80"><b><center><font size="-2">Period of Transaction<br /><b>(From)</b>&nbsp;&nbsp;<b>(To)</b></font></center></b></td><td width="40"><b><center><font size="-2">Total No.Of Transaction </font></center></b></td><td width="50"><b><font size="-2">Total Value of Transaction including Tax</font></b></b></td><td width="30"><b><font size="-2">Description<br /> of the Major Goods</font></b></b></td><td width="60"><b><font size="-2">Email Id</font></b></td><td width="60"><b><font size="-2">Mobile No</font></b></td></tr>
</table>
</font>
<table width="750" id="dataTable" border="1">
<?php 
$i = 1;
$sql2 = mysql_query("select * from cms_purchase_bill_lines where cfr_no='$_POST[cmb_cfr_no]' order by sr_no");
while($row1 = mysql_fetch_assoc($sql2))
{
?>

<tr><TD  style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD><td width="30"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()"  disabled="disabled"  value="<?php echo $i; ?>" /></td><td><select name="cmb_form_type" id="cmb_form_type" style="width:60px;">
<?php echo "<option value = '$row1[form_type]' selected = 'selected'>$row1[form_type]</option>";?> <option>F-FORM</option><option>C-FORM</option><option>H-FORM</option><option>E-I FORM</option><option>E-II FORM</option></select></td><td width="150"><input type="text" name="txt_name_of_the_accepting_dealer" size="7" value="<?php echo $row1['name_of_the_form_accepting_dealer']?>"/>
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
<table width="750">
<tr style="display:none"><td><label><b>CMS Purchases Bills</b></label></td><td><input type="text" name="txt_cms_purchases_bill" id="txt_cms_purchases_bill" size="50" value="<?php echo $row['cms_purchases_bill']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>

<tr><td width="350"><label><b>Shown in VAT Return</b></label></td><td><input type="radio" name="rd_shown_vat_return_Not_revised_return" id ="rd_shown_vat_return_Not_revised_return" value="yes" <?php if($row['shown_vat_return_Not_revised_return']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_shown_vat_return_Not_revised_return" id ="rd_shown_vat_return_Not_revised_return" value="no" <?php if($row['shown_vat_return_Not_revised_return']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>

<tr><td><label><b>VAT Challan Paid</b></label></td><td><input type="radio" name="rd_vat_challan_paid" id ="rd_vat_challan_paid" value="yes" <?php if($row['vat_challan_paid']=='yes')  
{ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_vat_challan_paid" id ="rd_vat_challan_paid" value="no" <?php if($row['vat_challan_paid']=='no')  
{ ?> checked="checked" <?php } ?>/><b>No</b></td></tr>

<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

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

<tr><td id="bt_save" colspan="2">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_c_form_register" id="btn_c_form_register" value="Update" onclick="update_c_form_register()"   />
<?php
complete_forms('c_form_register','cfr_no',$_POST['cmb_cfr_no'], 'Update');
}
else
//if($row['form_status']=='Complete')
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>

</table>
<table width="750" border="1">
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('c_form_register','cfr_no',$_POST['cmb_cfr_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_c_form_register_print" id="btn_c_form_register_print" value="Print" /></center></td></tr>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('c_form_register','cfr_no','Form',$_POST['cmb_cfr_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('c_form_register','cfr_no',$_POST['cmb_cfr_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('c_form_register','cfr_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'C FORM','update_c_form_register.php',$_POST,'cmb_cfr_no',$code, 'Update');
?>
</center></td></tr>

</table>

<?php
}
?>

<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->

</form>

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
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	  <script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date_of_application",
        trigger    : "f_btn2",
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