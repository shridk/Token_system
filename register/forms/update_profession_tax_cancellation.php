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
	
	
	function displayothertext()
{

 if(document.frm_update_profession_tax_cancellation.any_other_reasion.checked == true)
 {

	 document.getElementById("txt_other_reson_details").disabled = false;
	
 }
 if(document.frm_update_profession_tax_cancellation.any_other_reasion.checked == false)
 {
	 document.getElementById("txt_other_reson_details").disabled = true;
	 document.getElementById("txt_other_reson_details").value = '';
	 
 }
}

	
/*	function button_enable()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_profession_tax_registration');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}*/


function display_text(id)
{
if(id=='rd_reasion_cancellation_of_registration')
{
for (var i=0; i < document.frm_update_profession_tax_cancellation.rd_reasion_cancellation_of_registration.length; i++)
{
 if(document.frm_update_profession_tax_cancellation.rd_reasion_cancellation_of_registration[i].checked)
 {
    str1 = document.frm_update_profession_tax_cancellation.rd_reasion_cancellation_of_registration[i].value;
	
	if(str1 == 'recived')
	{
	 document.getElementById("txt_reasion_cancellation_of_registration").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_reasion_cancellation_of_registration").disabled = true;
	 document.getElementById("txt_reasion_cancellation_of_registration").value = '';
	 }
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
    <title>PROFESSION TAX CANCELLATION</title>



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



<form name="frm_update_profession_tax_cancellation" action="../reports/update_profession_tax_cancellation.php" target="_blank" method="post" id="frm_update_profession_tax_cancellation">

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
	
	


$sql = mysql_query("select * from profession_tax_cancellation where ptc_no='$_POST[cmb_ptc_no]'");
while($row = mysql_fetch_assoc($sql))
{
	$code = $row['ptc_no'];
	$client_code = $row['cust_code'];
	$financial_year = $row['year'];

?>
<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>PROFESSION TAX CANCELLATION</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>PTC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_ptc_no" id="txt_ptc_no" size="10" disabled="disabled" value="<?php echo $row['ptc_no']; ?>"/><input type="text" name="txt_ptc_no_for_report" id="txt_ptc_no_for_report" size="10" value="<?php echo $row['ptc_no']; ?>" style="display:none"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10"  value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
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
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[ptc_no]'");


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

<tr><td><label><b>Name Of The Firm </b></label></td><td><input type="text" name="txt_name_firm" id="txt_name_firm" size="50" value="<?php echo $row['name_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if($row['radio_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['radio_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id = "rd_constitution" value="Private Limited" <?php if($row['radio_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_authorised_signatory" id="txt_name_authorised_signatory" size="50" value="<?php echo $row['name_authorised_signatory']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td rowspan="4"><label><b>Address Of Business Place<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onKeyUp="validatetxtbox(this.id);" value="<?php echo $row['address_of_business_place1']; ?>"  maxlength ="30"></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4']; ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>" /></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value="<?php echo $row['pan_no']; ?>" /></td></tr>

<tr><td width="345"><b>Whether Director Is Continuing With His Own Profession Tax Registration Number</b></td><td><b>Yes</b><input type="radio" name="rdb_prof_tax_reg_no" id="rdb_prof_tax_reg_no" value="Yes" <?php if($row['prof_tax_reg_no']=='Yes')  
{ ?> checked="checked" <?php } ?> /><b>No</b><input type="radio" name="rdb_prof_tax_reg_no" id="rdb_prof_tax_reg_no" value="No" <?php if($row['prof_tax_reg_no']=='No')  
{ ?> checked="checked" <?php } ?> /></td></tr>
<tr><td><b>Whether Closure Of Shop Act</b></td><td><b>Done</b><input type="radio" name="rdb_closure_of_shop_act" id="rdb_closure_of_shop_act" value="Done" <?php if($row['closure_of_shop_act']=='Done')  
{ ?> checked="checked" <?php } ?> /><b>Not</b><input type="radio" name="rdb_closure_of_shop_act" id="rdb_closure_of_shop_act" value="Not" <?php if($row['closure_of_shop_act']=='Not')  
{ ?> checked="checked" <?php } ?> /></td></tr>

<tr><td><label><b>If Late For Cancellation Then Interest/Penalty Of Rs.</b></label></td><td><input type="text" name="txt_late_cancellation_interst" id="txt_late_cancellation_interst" size="50" value="<?php echo $row['late_cancellation_interst']; ?>"></td></tr>

<tr><td><label><b>Reason For Cancellation</b></label></td><td><input type="checkbox" name="cross_65_year_age" id="cross_65_year_age" value="crossing 65 year of age" <?php if($row['cross_65_year_age']=='crossing 65 year of age')  
{ ?> checked="checked" <?php } ?>/>Crossing 65 Year Of Age<br /><input type="checkbox" name="close_bussiness_activity" id="close_bussiness_activity" value="close bussiness activity" <?php if($row['close_bussiness_activity']=='close bussiness activity')  
{ ?> checked="checked" <?php } ?>/>Closing Down Of Business Activity<br /><input type="checkbox" name="any_other_reasion" id="any_other_reasion" value="any other reasion" onchange="displayothertext()" <?php if($row['any_other_reasion']=='any other reasion')  
{ ?> checked="checked" <?php } ?>/>Any Other Reason <input type="text" name="txt_other_reson_details" id="txt_other_reson_details" size="25" value="<?php echo $row['other_reson_details']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"><br/></td></tr>

<tr><td><label><b>Obtain Original Certificate Of Registration</b></label></td><td><input type="radio" name="rd_original_registration" id ="rd_original_registration" value="yes" <?php if($row['original_registration']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_original_registration" id ="rd_original_registration" value="no" <?php if($row['original_registration']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>Estimated Charges</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>


<tr><td><label><b>Proof Showing Reason For Cancellation Of Registration</b></label></td><td><input type="radio" name="rd_reasion_cancellation_of_registration" id ="rd_reasion_cancellation_of_registration" onchange="display_text(id);" value="recived" <?php if($row['upload_file']=='recived')  
{ ?> checked="checked" <?php } ?>/>Recived<input type="radio" name="rd_reasion_cancellation_of_registration" id ="rd_reasion_cancellation_of_registration" value="not recived" onchange="display_text(id);" <?php if($row['upload_file']=='not recived')  
{ ?> checked="checked" <?php } ?>/>Not Recived&nbsp;&nbsp;<input type="text" name="txt_reasion_cancellation_of_registration" id="txt_reasion_cancellation_of_registration" size="20" value="<?php echo $row['reasion_cancellation_of_registration']; ?>" disabled="disabled"></td></tr>




<tr><td><label><b>Type Of Registration </b></label></td><td><input type="radio" name="radio_type_registration" id ="radio_type_registration" value="e c" <?php if($row['radio_type_registration']=='e c')  
{ ?> checked="checked" <?php } ?>/>E.C<input type="radio" name="radio_type_registration" id ="radio_type_registration" value="r c" <?php if($row['radio_type_registration']=='r c')  
{ ?> checked="checked" <?php } ?>/>R.C<input type="radio" name="radio_type_registration" id ="radio_type_registration" value="both" <?php if($row['radio_type_registration']=='both')  
{ ?> checked="checked" <?php } ?>/>BOTH</td></tr>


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
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_profession_tax_cancellation" id="btn_update_profession_tax_cancellation" value="Update" onclick="update_profession_tax_cancellation();"  /><!--<input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /> -->
<?php
complete_forms('profession_tax_cancellation','ptc_no',$_POST['cmb_ptc_no'], 'Update');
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
complete_forms('profession_tax_cancellation','ptc_no',$_POST['cmb_ptc_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>

<tr><td><center><input type="submit" name="btn_update_profession_tax_cancellation_print" id="btn_update_profession_tax_cancellation_print" value="Print" /></center></td></tr>
</form>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('profession_tax_cancellation','ptc_no','Form',$_POST['cmb_ptc_no'],$client_code,$financial_year,'','Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('profession_tax_cancellation','ptc_no',$_POST['cmb_ptc_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>

<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('profession_tax_cancellation','ptc_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'PROFESSION TAX CANCELLATION','update_profession_tax_cancellation.php',$_POST,'cmb_ptc_no',$code, 'Update');
?>
</center></td></tr>

</table>

<?php
}
?>

<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->


<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>
	  
	   <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_birth",
        trigger    : "f_btn2",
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