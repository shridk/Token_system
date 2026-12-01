
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
/*function button_enable()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_pan_duplicate_reprint');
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
    <title>PAN DUPLICATE/REPRINT</title>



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
<title>PAN REGISTER</title>

<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />

</head>
<form name="frm_update_pan_duplicate_reprint" action='../reports/update_pan_duplicate_reprint.php' target="_blank" method="post" id="frm_update_pan_duplicate_reprint">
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
	
	
	
$sql = mysql_query("select * from pan_duplicate_reprint where pr_d_no='$_POST[cmb_pd_r_no]'");
$row = mysql_fetch_assoc($sql);
{
$code = $row['pr_d_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>
<input type="text" name="cmb_pd_r_no" id="cmb_pd_r_no" value="<?php echo $_POST['cmb_pd_r_no'] ?>" style="display:none"/>
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>PAN DUPLICATE/REPRINT</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>PD/R No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pr_no" id="txt_pr_no" size="10"  disabled="disabled" value="<?php echo $row['pr_d_no']; ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10"  value="<?php echo date('d-m-Y'); ?>" disabled="disabled" />

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
<!--    <option value="<?php /*echo $row['token_no'];*/ ?>" selected="selected"><?php /*echo $row['token_no'];*/ ?></option>-->
	<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");

	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	*/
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
$sq_form_token = mysql_query("select * from forms_token where form_id='$code'");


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
</td>
</tr>
<tr><td><label><b>Name </b></label></td><td><input type="text" name="txt_name" id="txt_name" size="50"  value="<?php echo $row['name']; ?>"></td></tr>
<tr><td><label><b>Name of Father</b></label></td><td><input type="text" name="txt_name_of_father" id="txt_name_of_father" size="50"  value="<?php echo $row['name_of_father']; ?>"></td></tr>
<tr><td><label><b>Date of Birth </b></label></td><td><input type="text" name="txt_date_of_birth" id="txt_date_of_birth" size="20" disabled="disabled" value="<?php echo dateconvert($row['date_of_birth']);?>"><button id="f_btn2">...</button> </td></tr>
<tr><td rowspan="4"><label><b>Address</b></label></td><td><input type="text" name="txt_address1" id="txt_address1" size="50"   value="<?php echo $row['address1'];?>"></td></tr>
<tr><td><input type="text" name="txt_address2" id="txt_address2" size="50"   value="<?php echo $row['address2'];?>"></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" size="50"   value="<?php echo $row['address3'];?>"></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" size="50"   value="<?php echo $row['address4'];?>"></td></tr>
<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city'];?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state'];?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pin_code'];?>" /></td></tr>
<tr><td><b>PAN Number.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no"value="<?php echo $row['pan_number'];?>" disabled="disabled"/></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value="<?php echo $row['year'];?>" disabled="disabled"/></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code"  value="<?php echo $row['cust_code'];?>" disabled="disabled"/></td></tr>

<tr><td><label><b>Proof Of Address</b></label></td><td><input type="checkbox" name="ration_card" id="ration_card" value="yes" <?php if($row['ration_card']=='yes')  
{ ?> checked="checked" <?php } ?>/>Ration Card <br /><input type="checkbox" name="election_card" id="election_card" value="yes" <?php if($row['election_card']=='yes')  
{ ?> checked="checked" <?php } ?>/>Election Card <br /><input type="checkbox" name="passport" id="passport" value="yes" <?php if($row['passport']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport<br /><input type="checkbox" name="bank_account_passbook" id="bank_account_passbook" value="yes" <?php if($row['bank_account_passbook']=='yes')  
{ ?> checked="checked" <?php } ?>/>Bank Account Passbook<br /><input type="checkbox" name="main_page_transaction_page" id="main_page_transaction_page" value="yes" <?php if($row['main_page_transaction_page']=='yes')  
{ ?> checked="checked" <?php } ?>/>Main Page And Transaction Page </td></tr>
<tr><td><label><b>Photo</b></label></td><td><input type="radio" name="rd_photo" id="rd_photo" value="recieved" <?php if($row['photo']=='recieved')  
{ ?> checked="checked" <?php } ?> /> Received&nbsp;&nbsp;<input type="radio" name="rd_photo" id="rd_photo" value="not recieved" <?php if($row['photo']=='not recived')  
{ ?> checked="checked" <?php } ?> />Not Received</td></td>

<tr><td><label><b>Copy of PAN card/Allotment Letter</b></label></td><td><input type="radio" name="rd_copy_of_pan" id="rd_copy_of_pan" value="yes" <?php if($row['copy_of_pan']=='yes')  
{ ?> checked="checked" <?php } ?>/> Yes&nbsp;&nbsp;<input type="radio" name="rd_copy_of_pan" id="rd_copy_of_pan" value="no"  <?php if($row['deed_of_partnership']=='no')  
{ ?> checked="checked" <?php } ?> />No</td></td>

<tr><td><label><b>In case of Partnership Firm :- Deed of Partnership</b></label></td><td><input type="radio" name="rd_deed_of_partnership" id="rd_deed_of_partnership" value="yes" <?php if($row['deed_of_partnership']=='yes')  
{ ?> checked="checked" <?php } ?> >Yes <input type="radio" name="rd_deed_of_partnership" id="rd_deed_of_partnership" value="no" <?php if($row['deed_of_partnership']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>
<tr><td><label><b>In case of Private Limited Company :- Certificate Of Incorporation</b></label></td><td><input type="radio" name="rd_certificate_of_incorporation" id="rd_certificate_of_incorporation" value="yes"  <?php if($row['certificate_of_incorporation']=='yes')  
{ ?> checked="checked" <?php } ?>>Yes <input type="radio" name="rd_certificate_of_incorporation" id="rd_certificate_of_incorporation" value="no" <?php if($row['certificate_of_incorporation']=='no')  
{ ?> checked="checked" <?php } ?> >No</td></tr>
<tr><td><label><b>In case of Trust :- Trust Deed And Registration Certificate</b></label></td><td><input type="radio" name="rd_trust_deed_and_registration_certificate" id="rd_trust_deed_and_registration_certificate" value="yes"  <?php if($row['trust_deed_and_registration_certificate']=='yes')  
{ ?> checked="checked" <?php } ?>>Yes <input type="radio" name="rd_trust_deed_and_registration_certificate" id="rd_trust_deed_and_registration_certificate" value="no" <?php if($row['trust_deed_and_registration_certificate']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>
<tr><td><label><b>In case of Society :- Society Registration Certificate</b></label></td><td><input type="radio" name="rd_society_registration_certificate" id="rd_society_registration_certificate" value="yes" <?php if($row['society_registration_certificate']=='yes')  
{ ?> checked="checked" <?php } ?> />Yes <input type="radio" name="rd_society_registration_certificate" id="rd_society_registration_certificate" value="no" <?php if($row['society_registration_certificate']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>
<tr><td><label><b>In case of AOP :- Deed Of Association Of Persons</b></label></td><td><input type="radio" name="rd_deed_of_association_of_persons" id="rd_deed_of_association_of_persons" value="yes"  <?php if($row['deed_of_association_of_persons']=='yes')  
{ ?> checked="checked" <?php } ?>>Yes <input type="radio" name="rd_deed_of_association_of_persons" id="rd_deed_of_association_of_persons" value="no" <?php if($row['deed_of_association_of_persons']=='no')  
{ ?> checked="checked" <?php } ?>>No</td></tr>
<tr><td><label><b>Estimated Charges</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" value="<?php echo $row['estimated_charges']; ?>"></td></tr>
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
<input type="button" name="btn_update_pan_duplicate_reprint" id="btn_update_pan_duplicate_reprint" value="Update" onclick="update_pan_duplicate_reprint()"  />
<?php
complete_forms('pan_duplicate_reprint','pr_d_no',$_POST['cmb_pd_r_no'], 'Update');
}
else
//if($row['form_status']=='Complete')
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
complete_forms('pan_duplicate_reprint','pr_d_no',$_POST['cmb_pd_r_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_update_pan_duplicate_reprint_print" id="btn_update_pan_duplicate_reprint_print" value="Print" /></center></td></tr>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('pan_duplicate_reprint','pr_d_no','Form',$_POST['cmb_pd_r_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('pan_duplicate_reprint','pr_d_no',$_POST['cmb_pd_r_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('pan_duplicate_reprint','pr_d_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'PAN DUPLICATION REPRINT ','update_pan_duplicate_reprint.php',$_POST,'cmb_pd_r_no',$code, 'Update');
?>
</center></td></tr>

</table>
<?php } ?>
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
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
 <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_of_birth",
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