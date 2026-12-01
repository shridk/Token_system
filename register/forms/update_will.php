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
     <script type="text/javascript">


</script>
  <link rel="stylesheet" type="text/css" href="../../css/jquery-ui.css" />


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Will</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../../jquery.js"></script> -->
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
<div class="art-bar art-nav">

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
								
								<form action="../reports/update_will.php" name="frm_will"  method="post" target="_blank">
								
<input type="text" name="txt_will_no" id="txt_will_no" value="<?php echo $_POST['txt_will_no']; ?>" style="display:none" />								
<table class="table" width="750" align="center" border="1">
<tr><td colspan="6"> <h2><center>WILL</center></h2></td></tr>
<?php
$sq = mysql_query("select * from will where will_no='$_POST[txt_will_no]'");
while($row = mysql_fetch_assoc($sq))
{
$code = $row['will_no'];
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
<tr><td><label><b>W No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_w_no" id="txt_w_no" size="10" value="<?php echo $row['will_no'] ?>"  disabled="disabled" /></td><td style="display:none"><b>NWR No.</b><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10"/> <b>VN No.</b><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" /></td><td><b>TOKEN No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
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
</td><td><b>DATE</b><input type="text" name="txt_date" id="txt_date" value="<?php echo date('d-m-Y'); ?>" size="8" disabled="disabled" /></td>
</tr>


<tr><td> <b>Previous Token And Date</b></td><td colspan="2">

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[will_no]'");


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

<tr><td width="320"><label><b>NAME OF THE PERSON MAKING WILL<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_person" id="txt_name_of_person" size="50" value="<?php echo $row['name_of_the_person_making_will']  ?>" />
</td>
</tr>

<tr><td width="380"><b>Financial Year</b></td><td colspan="5"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>


<tr><td><b>AGE OG THE PERSON MAKING WILL</b></td><td colspan="5"><input type="text" name="txt_person_age" id="txt_person_age" size="20" value="<?php echo $row['age_of_will_making_person']  ?>"  /></td></tr>


<tr><td rowspan="4"><label><b>RESIDENTIAL ADDRESS<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_residential_address" id="txt_residential_address" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php echo $row['residential_address'] ;?>"  maxlength ="30"></td></tr>

<tr><td colspan="5"><input type="text" name="txt_residential_address2" id="txt_residential_address2" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php echo $row['residential_address2'] ;?>"   maxlength ="30"></td></tr>

<tr><td colspan="5"><input type="text" name="txt_residential_address3" id="txt_residential_address3" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php echo $row['residential_address3'] ;?>"></td></tr>

<tr><td colspan="4"><input type="text" name="txt_residential_address4" id="txt_residential_address4" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php echo $row['residential_address4'] ;?>"></td></tr>

<tr><td><b>City</b></td><td colspan="5"><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php echo $row['city'] ;?>"></td></tr>

<tr><td><b>State</b></td><td colspan="5"><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php echo $row['state'] ;?>" ></td></tr>

<tr><td><b>Pincode</b></td><td colspan="5"><input type="text" name="txt_pincode" id="txt_pincode" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php echo $row['pin_code'] ;?>" ></td></tr>

</td></tr>

<tr><td><b>PAN Number</b></td><td colspan="5"><input type="text" name="txt_pan_number" id="txt_pan_number" disabled="disabled" value = "<?php echo $row['pan_number'] ;?>"  /></td></tr>

</table>
<table width="750" border="1">
<tr><td colspan="8"><b><center>BANK DETAILS</b></center></td></tr>
<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" style="display:none;" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="20"><b><center>Sr.No</center></b></td><td width="109"><b><center>NAME OF THE BANK</center></b></td><td width="80"><b><center>BANK ACCOUNT NO.</center></b></td><td width="100"><b><center>AMOUNT</b></center></td><td width="100"><b><center>NOMINEE</center></b></td></tr></table>

<table width="750" id="dataTable" border="1">
<?php 
$i=1;
$sql_bank_details = mysql_query("select * from  will_bank_details where will_no='$_POST[txt_will_no]' order by sr_no");
while($row_bank_details = mysql_fetch_assoc($sql_bank_details))
{

?>

<tr><TD width="5" style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="5" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td><td width="185"><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="25" 
value="<?php echo $row_bank_details['name_of_bank']; ?>"/>
</td>
<td width="100"><input type="text" name="txt_bank_account_no" id="txt_bank_account_no" size="20" value="<?php echo $row_bank_details['bank_account_no']; ?>" /></td>
<td width="180"><input type="text" name="txt_amount" id="txt_amount" size="20" value="<?php echo $row_bank_details['amount']; ?>" /></td>
<td width="180"><input type="text" name="txt_nominee" id="txt_nominee" size="20" value="<?php echo $row_bank_details['nominee']; ?>" /></td>

</tr>
<?php
$i = $i + 1;
 } ?>

</table> 

<table width="750" border="1">
<tr><td colspan="8"><b><center>Asset Transfer Table</b></center></td></tr>
<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow1('dataTable1')" />

 <INPUT type="button" value="Delete Row" onClick="deleteRow1('dataTable1')" /></td></tr>
<tr><td width="35"><b><center>Sr.No</center></b></td><td width="125"><b><center>Name of Asset</center></b></td><td width="80"><b><center>Closing Book Value</center></b></td><td width="80"><b><center>Market Value</b></center></td><td width="100"><b><center>Name of Nominee</center></b></td><td width="100"><b><center>Beneficiery to Whom Asset is to be Transferred</center></b></td><td width="80"><b>Relation with Beneficiery </b></b></td></tr>
</table>

<table width="750" id="dataTable1" border="1">

<?php 
$s=1;
$sql_assets = mysql_query("select * from  will_assets where will_no='$_POST[txt_will_no]' order by sir_no");
while($row_assets = mysql_fetch_assoc($sql_assets))
{

?>

<tr><TD width="5" style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()"  value="<?php echo $s; ?>" disabled="disabled" /></td><td width="130"><input type="text" name="txt_name_of_assets" id="txt_name_of_assets" size="20" value="<?php echo $row_assets['name_of_assets']; ?>"/>
</td>
<td width="45"><input type="text" name="txt_closing_book_value" id="txt_closing_book_value" size="10" value="<?php echo $row_assets['closing_book_value']; ?>" /></td>
<td width="50"><input type="text" name="txt_market_value" id="txt_market_value" size="10" value="<?php echo $row_assets['market_value']; ?>" /></td>
<td width="100"><input type="text" name="txt_name_of_nominee" id="txt_name_of_nominee" size="15" value="<?php echo $row_assets['name_of_nominee']; ?>" /></td>
<td width="100"><input type="text" name="txt_benficiery_transferred" id="txt_benficiery_transferred" size="12" value="<?php echo $row_assets['benficiery_transferred']; ?>" /></td>
<td width="100"><input type="text" name="txt_relation_with_benficiery" id="txt_relation_with_benficiery" size="12" value="<?php echo $row_assets['relation_with_benficiery']; ?>" /></td>

</tr>

<?php
$s = $s + 1;
 } ?>

</table> 


<table width="750" border="1">
<tr><td colspan="8"><b><center>Liability Transfer Table</b></center></td></tr>
<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow2('dataTable2')" />

 <INPUT type="button" value="Delete Row" onClick="deleteRow2('dataTable2')" /></td></tr>
<tr><td width="20"><b><center>Sr.No</center></b></td><td width="125"><b><center>Name of Liability</center></b></td><td width="80"><b><center>Closing Book Value</center></b></td><td width="80"><b><center>Market Value</b></center></td><td width="100"><b><center>Name of Nominee</center></b></td><td width="100"><b><center>Beneficiery to Whom Liability is to be Transferred</center></b></td><td width="80"><b>Relation with Beneficiery </b></b></td></tr>
</table>

<table width="750" id="dataTable2" border="1">
<?php 
$l=1;
$sql_liability = mysql_query("select * from will_liability where will_no='$_POST[txt_will_no]' order by sr_no");
while($row_liability = mysql_fetch_assoc($sql_liability))
{

?>
<tr><TD width="5" style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no2" id="txt_sir_no2" size="1" onkeyup="checkforduplicate()" value="<?php echo $l; ?>" disabled="disabled" /></td><td width="110"><input type="text" name="txt_name_of_liability2" id="txt_name_of_liability2" size="20" value="<?php echo $row_liability['name_of_liability']; ?>"/>
</td>
<td width="40"><input type="text" name="txt_closing_book_value2" id="txt_closing_book_value2" size="10" value="<?php echo $row_liability['closing_book_value']; ?>" /></td>
<td width="50"><input type="text" name="txt_market_value2" id="txt_market_value2" size="10" value="<?php echo $row_liability['market_value']; ?>" /></td>
<td width="115"><input type="text" name="txt_name_of_nominee2" id="txt_name_of_nominee2" size="12" value="<?php echo $row_liability['name_of_nominee']; ?>" /></td>
<td width="100"><input type="text" name="txt_benficiery_transferred2" id="txt_benficiery_transferred2" size="12" value="<?php echo $row_liability['benficiery_transferred']; ?>" /></td>
<td width="100"><input type="text" name="txt_relation_with_benficiery2" id="txt_relation_with_benficiery2" size="12" value="<?php echo $row_liability['relation_with_benficiery']; ?>" /></td>

</tr>
<?php
$l = $l + 1;
 } ?>

</table> 


<table width="750">


<tr><td><b>REASON FOR MAKING WILL</b></td><td  width="330"><input type="text" name="txt_reason_for_making_will" id="txt_reason_for_making_will" size="40" value="<?php echo $row['reason_for_making_will']  ?>" /></td></tr>



<tr><td><b>DETAILS OF LOANS(IF ANY)</b></td><td colspan="5"><input type="text" name="txt_details_of_loan" id="txt_details_of_loan" size="40" value="<?php echo $row['details_of_loan']  ?>" /></td></tr>

<tr><td><b>WHETHER NOMINATION HAVE BEEN MADE ON ASSETS AND INVESTMENTS</b></td><td colspan="5"><input type="radio" name="rdb_nomination_made" id="rdb_nomination_made" value="YES" <?php if($row['nomination_made_on_assets_and_investments']=='YES')
{ ?> checked="checked" <?php }?> />
<b>YES</b><input type="radio" name="rdb_nomination_made" id="rdb_nomination_made" value="NO"  <?php if($row['nomination_made_on_assets_and_investments']=='NO')
{ ?> checked="checked" <?php }?>/><b>NO</b></td></tr>

<tr><td><b>IF YES WHOSE NOMINATIONS</b></td><td colspan="5"><input type="text" name="txt_nomination_name" id="txt_nomination_name" size="40" value="<?php echo $row['if_yes_nomination']  ?>" /></td></tr>

<tr><td><b>MEDICAL CERTIFICATE FROM DOCTOR IS REQUIRED</b></td><td colspan="5"><input type="radio" name="rdb_medical_certificate" id="rdb_medical_certificate" value="Recived" <?php if($row['medical_certificate_from_doctor']=='Recived')
{ ?> checked="checked" <?php }?>><b>RECEIVED</b><input type="radio" name="rdb_medical_certificate" id="rdb_medical_certificate" value="Not Recived" <?php if($row['medical_certificate_from_doctor']=='Not Recived')
{ ?> checked="checked" <?php }?>><b>NOT RECEIVED</b></td></tr>


<tr><td><b>ESTIMATED CHARGES<br />(INCLUDING OUT OF POCKET EXPENSES AND GOVT.FESS)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" value="<?php echo $row['estimated_charges']  ?>" /></td></tr>


<tr><td><b>DETAILS OF CASH IN HAND</b></td><td colspan="5"><input type="text" name="txt_details_of_cash_in_hand" id="txt_details_of_cash_in_hand" size="40" value="<?php echo $row['details_cash_in_hand']  ?>" /></td></tr>


<tr><td><b>WHETHER ANY PREVIOUS WILL IS MADE</b></td><td colspan="5"><input type="radio" name="rdb_previous_will" id="rdb_previous_will" value="YES"  <?php if($row['previous_will_is_made']=='YES')
{ ?> checked="checked" <?php }?>/><b>YES</b><input type="radio" name="rdb_previous_will" id="rdb_previous_will" value="NO" <?php if($row['previous_will_is_made']=='NO')
{ ?> checked="checked" <?php }?> /><b>NO</b></td></tr>

<tr><td><b>IF YES WHY CHANGES ARE REQUIRED IN IT</b></td><td colspan="5"><input type="text" name="txt_why_changes_required" id="txt_why_changes_required" size="40" value="<?php echo $row['why_changes_required']  ?>" /></td></tr>

<tr><td><b>WHO WILL BE THE EXECUTOR OF WILL</b></td><td colspan="5"><input type="text" name="txt_executor_of_will" id="txt_executor_of_will" size="40" value="<?php echo $row['executor_of_will']  ?>" /></td></tr>

<tr><td><b>CUSTODY OF WILL</b></td><td colspan="5"><input type="text" name="txt_custody_of_will" id="txt_custody_of_will" size="40" value="<?php echo $row['custody_of_will']  ?>" /></td></tr>


<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20"   value="<?php echo $row['bill_no']  ?>"/><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20"  value="<?php echo dateconvert($row['bill_date'])  ?>" disabled="disabled" /><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20"  value="<?php echo $row['amount']  ?>" /></center></tr>


<tr style="display:none;"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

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


<tr style="display:none;"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">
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
</td></tr>
<tr style="display:none;"><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">

<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($row_for_approved = mysql_fetch_assoc($sq5))
{
  echo "<option value='$row_for_approved[emp_no]'>$row_for_approved[emp_name]</option>";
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

<!--<tr><td colspan="6"><center><input type="button" name="btn_update_will" id="btn_update_will" value="Update" /><input type="reset" name="btn_reset" value="Cancel" /><input type="submit" name="btn_print" id="btn_print" value="Print"</center></td></tr> -->




<tr><td id="bt_save" colspan="6">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_will" id="btn_update_will" value="Update" onclick="update_will();" /><!--<input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /> -->
<?php
complete_forms('will','will_no',$_POST['txt_will_no'], 'Update');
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
</form>
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('will','will_no',$_POST['txt_will_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<!--<tr><td><center><div id="error1"></div></center></td></tr>
--><tr><td><center><input type="submit" name="btn_update_gift_deed_print" id="btn_update_gift_deed_print" value="Print" /></center></td></tr>
</form>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('will','will_no','Form',$_POST['txt_will_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('will','will_no',$_POST['txt_will_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('will','will_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'WILL','update_will.php',$_POST,'txt_will_no',$code, 'Update');
?>
</center></td></tr>

</table>

<?php 
}
?>
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>

<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_bill_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>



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
