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


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update GIFT DEED</title>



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
   
   <script type="text/javascript">
function submitForm(action) {

    form = document.getElementById('frm_gift_deed');
    form.action = action;
    form.submit();
}


</script>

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
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
								<form action="../reports/update_gift_deed.php" target="_blank" name="frm_gift_deed" id="frm_gift_deed"  method="post" >
<table class="table" width="750" align="center">
<tr><td colspan="3"><h2><center>GIFT DEED</center></td></tr>
<?php

$sq = mysql_query("select * from gift_deed where gd_no='$_POST[txt_gd_no]'");
while($row = mysql_fetch_assoc($sq))
{
$code = $row['gd_no'];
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

<input type="text" name="txt_gd_no_for_report" id="txt_gd_no_for_report" size="10" value="<?php echo $row['gd_no']; ?>" style="display:none"/>

<tr><td><label><b>GD No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_gd_no" id="txt_gd_no" size="10" value="<?php echo $row['gd_no']; ?>" disabled="disabled" /><input type="text" name="txt_gd_no" id="txt_gd_no" size="10" value="<?php echo $row['gd_no']; ?>" style="display:none;" /></td><td style="display:none"><b>NWR No.</b><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10"/> <b>VN No.</b><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" /></td>
<td colspan="2"><b>TOKEN No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:80px" disabled="disabled">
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
	&nbsp;&nbsp;&nbsp;
<b>DATE</b>&nbsp;&nbsp;&nbsp;<input type="text" name="txt_date" id="txt_date" value="<?php echo date('d-m-Y'); ?>" size="8" disabled="disabled" /></td>
</tr>
<tr><td> <b>Previous Token And Date</b></td><td colspan="2">

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[gd_no]'");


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


<tr><td width="340"><label><b>NAME OF PERSON GIVING GIFT<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_the_person_giving_gift" id="txt_name_of_the_person_giving_gift" size="50" value="<?php echo $row['name_of_the_person_giving_gift']; ?>" />
</td>
</tr>

<tr><td width="380"><b>Financial Year</b></td><td colspan="5"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>" /></td></tr>






<tr><td rowspan="4"><label><b>RESIDENTIAL ADDRESS OF BENEFICIARY<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_residential_address" id="txt_residential_address" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php echo $row['residential_address'] ;?>"  maxlength ="30"></td></tr>

<tr><td colspan="5"><input type="text" name="txt_residential_address2" id="txt_residential_address2" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php echo $row['residential_address2'] ;?>"   maxlength ="30"></td></tr>

<tr><td colspan="5"><input type="text" name="txt_residential_address3" id="txt_residential_address3" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php echo $row['residential_address3'] ;?>"></td></tr>

<tr><td colspan="4"><input type="text" name="txt_residential_address4" id="txt_residential_address4" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php echo $row['residential_address4'] ;?>"></td></tr>

<tr><td><b>City</b></td><td colspan="5"><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php echo $row['city'] ;?>"></td></tr>

<tr><td><b>State</b></td><td colspan="5"><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php echo $row['state'] ;?>" ></td></tr>

<tr><td><b>Pincode</b></td><td colspan="5"><input type="text" name="txt_pincode" id="txt_pincode" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php echo $row['pin_code'] ;?>" ></td></tr>

</td></tr>

<tr><td><b>PAN Number</b></td><td colspan="5"><input type="text" name="txt_pan_number" id="txt_pan_number" disabled="disabled" value = "<?php echo $row['pan_number'] ;?>"  /></td></tr>

<table width="750" border="1">
<tr><td colspan="10"><b><center>DETAILS OF GIFT</b></center></td></tr>
<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="40"><b><center><font size="-2">Sr.No</font></center></b></td><td width="90"><b><center><font size="-2">GIFT TO BE GIVEN</font></center></b></td><td width="130"><b><center><font size="-2">DETAILS</font></center></b></td><td width="90"><b><center><font size="-2">MOVABLE/<br />IMMOVABLE</font></b></center></td><td width="70"><b><center><font size="-2">CATEGORY</font></center></b></td><td width="60"><b><font size="-2">APPROX VALUE</font></b></b></td><td width="70"><b><font size="-2">VALUED BY</font></b></b></td><td><b><font size="-2">BENEFICIERY TO WHOM GIFT IS GIVEN</font></b></b></td><td><b><font size="-2">RELATION WITH BENEFICIERY</font></b></b></td></tr>
</table>
<table width="750" id="dataTable" border="1">
<?php 
$i=1;
$sql_details = mysql_query("select * from gift_deed_details where gd_no='$_POST[txt_gd_no]' order by sr_no");
while($row_details = mysql_fetch_assoc($sql_details))
{

?>

<tr><TD width="5" style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td><td width="60"><input type="text" name="txt_gift_to_be_given" id="txt_gift_to_be_given" value="<?php echo $row_details['gift_to_be_given']; ?>" size="10"/>
</td>
<td width="40"><input type="text" name="txt_details" id="txt_details" size="20" value="<?php echo $row_details['details']; ?>" /></td>
<td width="60"><input type="text" name="txt_movable_inmovable" id="txt_movable_inmovable" size="10" value="<?php echo $row_details['movable_inmovable']; ?>" /></td>
<td width="60"><select name="cmb_category" id="cmb_category" style="width:70px;">
<?php echo "<option value = '$row_details[category]' selected = 'selected'>$row_details[category]</option>";?>
<option>RESIDETIAL</option><option>AGRICULTURE</option><option>COMMERCIAL</option></select></td>
<td width="60"><input type="text" name="txt_approx_value" id="txt_approx_value" size="5" value="<?php echo $row_details['approx_value']; ?>" /></td>
<td width="60"><select  name="txt_valued_by" id="txt_valued_by" style="width:70px;">

<?php echo "<option value = '$row_details[valued_by]' selected = 'selected'>$row_details[valued_by]</option>";?>

<option>RECNOR VALUE</option><option>VALUER</option><option>DECLARATION</option></select></td>
<td width="60"><input type="text" name="txt_beneficiery_to_whom_gift_is_given" id="txt_beneficiery_to_whom_gift_is_given" size="9" value="<?php echo $row_details['beneficiery_to_whom_gift_is_given']; ?>" /></td>
<td width="60"><input type="text" name="txt_relation_with_beneficiery" id="txt_relation_with_beneficiery" size="7" value="<?php echo $row_details['relation_with_beneficiery']; ?>" /></td>
</tr>
<?php
$i = $i + 1;
 } ?>

</table> 

<table width="750">
<tr><td width="380"><b>AGE OF THE PERSON GIVING GIFT</b></td><td colspan="5"><input type="text" name="txt_age_of_person" id="txt_age_of_person" size="40" value="<?php echo $row['age_of_person_giving_gift']; ?>" /></td></tr>


<tr><td><b>REASON FOR GIFT</b></td><td colspan="5"><input type="text" name="txt_reason_for_gift" id="txt_reason_for_gift" size="40" value="<?php echo $row['reason_for_gift']; ?>" /></td></tr>


<tr><td><b>DOES THE DONER HAVE ABSOLUTE OWNERSHIP AND POSSESSION OF THE PROPERTY TO BE GIFTED</b></td><td colspan="5"><input type="radio" name="rdb_ownership_and_possession" id="rdb_ownership_and_possession" value="YES" <?php if($row['ownership_and_possession_of_the_property']=='YES')
{ ?> checked="checked" <?php }?> /><b>YES</b> <input type="radio" name="rdb_ownership_and_possession" id="rdb_ownership_and_possession" value="NO"<?php if($row['ownership_and_possession_of_the_property']=='NO')
{ ?> checked="checked" <?php }?> /><b>NO</b><input type="text" name="txt_ownership_and_possession" id="txt_ownership_and_possession" size="30" value="<?php echo $row['ownership_and_possession_gift'] ?>" /></td></tr>

<tr><td><b>STAMP PAPER AS PER THE PROPERTY INVOLVED</b></td><td colspan="5">

<input type="radio" name="rdb_stamp_paper" id="rdb_stamp_paper" value="yes" <?php if($row['stamp_paper'] == 'yes') { ?> checked="checked" <?php } ?>  /><b>YES</b>
<input type="radio" name="rdb_stamp_paper" id="rdb_stamp_paper" value="no" <?php if($row['stamp_paper'] == 'no') { ?> checked="checked" <?php } ?>  /><b>NO</b> 


</td></tr>

<tr><td><b>WITNESS 1</b></td><td colspan="5"><input type="text" name="txt_witness" id="txt_witness" size="40"  value="<?php echo $row['witness1']; ?>" /></td></tr>

<tr><td><b>WITNESS 2</b></td><td colspan="5"><input type="text" name="txt_witness1" id="txt_witness1" size="40"  value="<?php echo $row['witness2']; ?>" /></td></tr>


<tr><td><b>WHETHER GIFT DEED IS TO BE REGISTERED</b></td><td colspan="5"><input type="radio" name="rdb_gift_registered" id="rdb_gift_registered" value="YES"  <?php if($row['gift_deed_registered']=='YES')
{ ?> checked="checked" <?php }?>/><b>YES</b> <input type="radio" name="rdb_gift_registered" id="rdb_gift_registered" value="NO"  <?php if($row['gift_deed_registered']=='NO')
{ ?> checked="checked" <?php }?> /><b>NO</b></td></tr>



<tr><td><b>ESTIMATED CHARGES<br />(INCLUDING OUT OF POCKET EXPENSES AND GOVT.FEES)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" value="<?php echo $row['estimated_charges']; ?>" /></td></tr>


<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no']; ?>"/><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20"  value="<?php echo dateconvert($row['bill_date']); ?>" disabled="disabled" /><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" value="<?php echo $row['amount']; ?>" /></center></tr>


<tr style="display:none"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<?php
$sq51 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
while($r1 = mysql_fetch_assoc($sq51))
{
  echo "<option value='$r1[emp_no]' selected='selected'>$r1[emp_name]</option>";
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
$count = 0;
$sq5 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]' selected='selected'>$r[emp_name]</option>";
  $count = 1;
}
if($count == 0)
{
  echo "<option value=''></option>";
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
</td></tr><tr><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">

<?php
$count = 0;
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]' selected='selected'>$r[emp_name]</option>";
  $count = 1;
}
if($count == 0)
{
  echo "<option value=''></option>";
}
$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row11 = mysql_fetch_array($result)) 
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}

?>

</select>
</td></tr>

<!--
<tr><td colspan="6"><center><input type="button" name="btn_update_gift_deed" id="btn_update_gift_deed" value="Update" /><input type="reset" name="btn_reset" value="Cancel" /><input type="submit" name="btn_print" id="btn_print" value="Print" onclick="submitForm('../../report/gift_deed.php')" /><input type="submit" name="btn_complete_work" id="btn_complete_work" value="Complete Work Register" disabled="disabled" onclick="submitForm('complete_work_reg.php')" /></center></td></tr>
 -->

<tr><td id="bt_save" colspan="6">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_gift_deed" id="btn_update_gift_deed" value="Update" onclick="update_gift_deed();"   /><!--<input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /> -->
<?php
complete_forms('gift_deed','gd_no',$_POST['txt_gd_no'], 'Update');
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
complete_forms('gift_deed','gd_no',$_POST['txt_gd_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error1"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_update_gift_deed_print" id="btn_update_gift_deed_print" value="Print" /></center></td></tr>
</form>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('gift_deed','gd_no','Form',$_POST['txt_gd_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('gift_deed','gd_no',$_POST['txt_gd_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('gift_deed','gd_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'GIFT DEED','update_gift_deed.php',$_POST,'txt_gd_no',$code, 'Update');
?>
</center></td></tr>


</table>
</form>
<?php } ?>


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
