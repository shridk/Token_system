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
    <title>Partnership Registration</title>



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
<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Partnership Registration</title>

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
<form name="frm_update_partnership_reg" action="../reports/update_partnership_registration.php" target="_blank" method="post" id="frm_update_partnership_reg" >
<?php
$sql = mysql_query("select * from partnership_reg where pr_no='$_POST[cmb_pr_no]'");
while($row = mysql_fetch_assoc($sql))
{


$code = $row['pr_no'];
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
else
{
return $regis_date;
}
}
?>

<table align="center" border="1" width="750">
<tr><td  colspan="2"><h2><center>Partnership Registration</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>PR No.<font color="#FF0000">*</font></b></label>
<input type="text" name="txt_pr" id="txt_pr" size="10" disabled="disabled" value="<?php echo $row['pr_no']; ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y') ?>" disabled="disabled"/>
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
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[pr_no]'");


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

<tr style="display:none"><td><input type="text" name="txt_pr_for_print" id="txt_pr_for_print" size="10" value="<?php echo $row['pr_no']; ?>"/></td></tr>

<tr><td><label><b>Name of The Partnership Firm </b></label></td><td><input type="text" name="txt_name_of_the_partnership_firm" id="txt_name_of_the_partnership_firm" size="50" value="<?php echo $row['name_part_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="100"></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year'];?>" disabled="disabled"/></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" disabled="disabled" value = "<?php echo $row['pan_number']; ?>"/></td></tr>

<tr><td colspan="2" align="center"><center><b>Details of Partner</b></center></td></td>
<tr><td colspan="2">
<table width="740"><tr><td width="375"><label><b>1. Partner Name</b></label></td><td><input type="text" name="txt_1_partner_name" id="txt_1_partner_name" size="50" value="<?php echo $row['part1_name']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Address</b></label></td><td><!--<input type="text" name="txt_1_partner_address" id="txt_1_partner_address" size="50" value="<?php //echo $row['part1_address']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="200"> --><textarea name="txt_1_partner_address" id="txt_1_partner_address" rows="3" cols="51" ><?php echo $row['part1_address']; ?></textarea></td></tr>

<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Age</b></label></td><td><input type="text" name="txt_1_partner_age" id="txt_1_partner_age" size="50" value="<?php echo $row['part1_age']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td></tr>
<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Occupation</b></label></td><td><input type="text" name="txt_1_partner_occupation" id="txt_1_partner_occupation" size="50" value="<?php echo $row['part1_occu']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
</td></tr>
<tr><td colspan="2">

<tr><td><label><b>2. Partner Name</b></label></td><td><input type="text" name="txt_2_partner_name" id="txt_2_partner_name" size="50" value="<?php echo $row['part2_name']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Address</b></label></td><td><!--<input type="text" name="txt_2_partner_address" id="txt_2_partner_address" size="50" value="<?php //echo $row['part2_address']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="200"> -->
<textarea name="txt_2_partner_address" id="txt_2_partner_address" rows="3" cols="51" ><?php echo $row['part2_address']; ?></textarea>

</td></tr>
<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Age</b></label></td><td><input type="text" name="txt_2_partner_age" id="txt_2_partner_age" size="50" value="<?php echo $row['part2_age']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td></tr>
<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Occupation</b></label></td><td><input type="text" name="txt_2_partner_occupation" id="txt_2_partner_occupation" size="50" value="<?php echo $row['part2_occu']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
</td></tr>
<tr><td colspan="2">

<tr><td><label><b>3. Partner Name</b></label></td><td><input type="text" name="txt_3_partner_name" id="txt_3_partner_name" size="50" value="<?php echo $row['part3_name']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Address</b></label></td><td><!--<input type="text" name="txt_3_partner_address" id="txt_3_partner_address" size="50" value="<?php //echo $row['part3_address']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="200" > -->

<textarea name="txt_3_partner_address" id="txt_3_partner_address" rows="3" cols="51" ><?php echo $row['part3_address']; ?></textarea>


</td></tr>


<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Age</b></label></td><td><input type="text" name="txt_3_partner_age" id="txt_3_partner_age" size="50" value="<?php echo $row['part3_age']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td></tr>
<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Occupation</b></label></td><td><input type="text" name="txt_3_partner_occupation" id="txt_3_partner_occupation" size="50" value="<?php echo $row['part3_occu']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
</td></tr>
<tr><td colspan="2">

<tr><td><label><b>4. Partner Name</b></label></td><td><input type="text" name="txt_4_partner_name" id="txt_4_partner_name" size="50" value="<?php echo $row['part4_name']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Address</b></label></td><td><!--<input type="text" name="txt_4_partner_address" id="txt_4_partner_address" size="50" value="<?php //echo $row['part4_address']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="200"> -->
<textarea name="txt_4_partner_address" id="txt_4_partner_address" rows="3" cols="51" ><?php echo $row['part4_address']; ?></textarea>
</td></tr>

<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Age</b></label></td><td><input type="text" name="txt_4_partner_age" id="txt_4_partner_age" size="50" value="<?php echo $row['part4_age']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td></tr>
<tr><td><label><b>&nbsp;&nbsp;&nbsp;&nbsp;Occupation</b></label></td><td><input type="text" name="txt_4_partner_occupation" id="txt_4_partner_occupation" size="50" value="<?php echo $row['part4_occu']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
</table></td></tr>

<tr><td><label><b>Nature Of Business</b></label></td><td><input type="text" name="txt_nature_of_business" id="txt_nature_of_business" size="50" value="<?php echo $row['nature_business']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>

<tr><td><label><b>Amount Of Capital </b></label>&nbsp;&nbsp;Rs. <input type="text" name="txt_amount_of_capital" id="txt_amount_of_capital" size="15" value="<?php echo $row['amount_capital']; ?>"> /-</td><td><label><b>Stamp Paper Regd. of </b></label>&nbsp;&nbsp;Rs. <input type="text" name="txt_stamp_paper_regd" id="txt_stamp_paper_regd" size="15" value="<?php echo $row['stamp_reg_rs']; ?>" > /-</td></tr>

<tr><td><label><b>Address of Firm</b></label></td><td><input type="text" name="txt_address_of_firm" id="txt_address_of_firm" size="50" value="<?php echo $row['address_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="200"></td></tr>
<tr><td><label><b>Remuneration To Partner</b></label></td><td><input type="text" name="txt_remuration_to_partner" id="txt_remuration_to_partner" size="50" value="<?php echo $row['remuneration_part']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>Interest on Capital</b></label></td><td><input type="text" name="txt_interest_to_capital" id="txt_interest_to_capital" size="50" value="<?php echo $row['intrest_capital']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>


<tr><td><label><b>Profit Sharing Ratio</b></label></td><td><input type="text" name="txt_profit_sharing_ratio" id="txt_profit_sharing_ratio" size="50" value="<?php echo $row['profit_sharing']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>

<tr><td><label><b>Bank Account Operation</b></label></td><td><input type="radio" name="rdb_bank_account_operation" id="rdb_bank_account_operation" value="joint"  <?php if($row['rdb_bank_account_oper']=='joint')  
{ ?> checked="checked" <?php } ?> >Joint&nbsp;&nbsp; &nbsp;&nbsp;<input type="radio" name="rdb_bank_account_operation" id="rdb_bank_account_operation" value="either_or_survivor" <?php if($row['rdb_bank_account_oper']=='either_or_survivor')  
{ ?> checked="checked" <?php } ?> >Either Or Survivor&nbsp;&nbsp;<input type="text" name="txt_bank_account_operation" id="txt_bank_account_operation" size="25" value="<?php echo $row['bank_account_operation']; ?>" </td></tr>



<tr><td><label><b>Duration of Partnership</b></label></td><td><input type="radio" name="rdb_duration_of_partnership" id="rdb_duration_of_partnership" value="at_will" 
<?php if($row['rdb_duration_of_partnership']=='at_will')  
{ ?> checked="checked" <?php } ?>>At Will &nbsp;&nbsp;<input type="radio" name="rdb_duration_of_partnership" id="rdb_duration_of_partnership" value="specific_duration" <?php if($row['rdb_duration_of_partnership']=='specific_duration')  
{ ?> checked="checked" <?php } ?>>Specific Duration&nbsp;&nbsp;<input type="text" name="txt_duration_of_partnership" id="txt_duration_of_partnership" size="25" value="<?php echo $row['duration_of_partnership']; ?>"></td></tr>



<tr><td><label><b>If Registration of Partnership Is Late<br /> Then Penalty Of </b></label></td><td>Rs.<input type="text" name="txt_late_fee" id="txt_late_fee" size="20" value="<?php echo $row['regi_part_firm']; ?>"> /-</td></tr>

<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" value="<?php echo $row['estimat_charges']; ?>" onkeyup="validatetxtbox(this.id);"  ></td></tr>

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
while($row_work = mysql_fetch_array($result)) 
{
echo "<option value='$row_work[emp_no]'>$row_work[emp_name]</option>";
}

?>
</select></td></tr>
<!--<tr><td colspan="2">
<center><input type="button" name="btn_update_partnership_reg" id="btn_update_partnership_reg" value="Update" onclick="upd_partnershipreg()()"/></center>
</td></tr>
</table>
 -->








<tr><td id="bt_save" colspan="2">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_partnership_reg" id="btn_update_partnership_reg" value="Update" onclick="upd_partnershipreg();button_enable();"/>
<!--<input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /> -->
<?php
complete_forms('partnership_reg','pr_no',$_POST['cmb_pr_no'], 'Update');
}
else
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>
</table>


<table width="750" >
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('partnership_reg','pr_no',$_POST['cmb_pr_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_update_profession_tax_cancellation_print" id="btn_update_profession_tax_cancellation_print" value="Print" /></center></td></tr>
</form>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('partnership_reg','pr_no','Form',$_POST['cmb_pr_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('partnership_reg','pr_no',$_POST['cmb_pr_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('partnership_reg','pr_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'PARTNERSHIP REGISTRATION','update_partnership_registration.php',$_POST,'cmb_pr_no',$code, 'Update');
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

<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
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
