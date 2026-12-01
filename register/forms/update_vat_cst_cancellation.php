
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
    <title>VAT AND CST CANCELLATION</title>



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
<title>VAT AND CST CANCELLATION</title>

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
	
	/*function button_enable()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_vat_cst_cancellation');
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
</head>
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>VAT AND CST CANCELLATION</center></h2></td></tr>


<form name="frm_update_vat_cst_cancellation" action="../reports/update_vat_cst_cancellation.php" target="_blank" method="post" id="frm_update_vat_cst_cancellation">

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
	
$sql = mysql_query("select * from vat_cst_cancellation where vcc_no='$_POST[cmb_vcc_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['vcc_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];

?>
<tr style="display:none"><td><input type="text" name="txt_for_report_print" id="txt_for_report_print" value="<?php echo $code; ?>"/></td></tr>
<tr><td colspan="2" align="center"><label><b>VCC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_vcc_no" id="txt_vcc_no" size="10" disabled="disabled" value="<?php echo $row['vcc_no']; ?>"  />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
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
	
</td>
</tr>
<tr><td> <b>Previous Token And Date</b></td><td>

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[vcc_no]'");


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
<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  disabled="disabled"/></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if($row['radio_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['radio_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id = "rd_constitution" value="Private Limited" <?php if($row['radio_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id="txt_name_of_authorized_signatory" size="50" value="<?php echo $row['name_authorised_signatory']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td rowspan="4"><b>Address Business Place<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" value="<?php echo $row['address_of_business_place1']; ?>"  /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4']; ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>" /></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value = "<?php echo $row['pan_no']; ?>" /></td></tr>

<tr><td><label><b>Latter Head With Stamp And Sign </b></label></td><td><input type="radio" name="rd_letterhead_stamp" id ="rd_letterhead_stamp" value="yes" <?php if($row['letterhead_stamp']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_letterhead_stamp" id ="rd_letterhead_stamp" value="no" <?php if($row['letterhead_stamp']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>Cancellation Certificate Of Shop Act License</b></label></td><td><input type="radio" name="rd_cancellation_shop_license" id ="rd_cancellation_shop_license" value="Received" <?php if($row['cancellation_shop_license']=='Received')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_cancellation_shop_license" id ="rd_cancellation_shop_license" value="Not Received" <?php if($row['cancellation_shop_license']=='Not Received')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>Original VAT And CST Certification</b></label></td><td><input type="radio" name="rd_original_vat_cst_certi" id ="rd_original_vat_cst_certi" value="Received" <?php if($row['original_vat_cst_certi']=='Received')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_original_vat_cst_certi" id ="rd_original_vat_cst_certi" value="Not Received" <?php if($row['original_vat_cst_certi']=='Not Received')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>Deed Of Dissolution In Case Of Partnership Firm</b></label></td><td><input type="radio" name="rd_diss_partnership_firm" id ="rd_diss_partnership_firm" value="Received" <?php if($row['diss_partnership_firm']=='Received')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_diss_partnership_firm" id ="rd_diss_partnership_firm" value="Not Received" <?php if($row['diss_partnership_firm']=='Not Received')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>Last Return And Challan Paid</b></label></td><td><input type="radio" name="rd_last_return_challan" id ="rd_last_return_challan" value="yes" <?php if($row['last_return_challan']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_last_return_challan" id ="rd_last_return_challan" value="no" <?php if($row['last_return_challan']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>

<tr><td><label><b>From 103 Signed</b></label></td><td><input type="radio" name="rd_form103" id ="rd_form103" value="yes" <?php if($row['form103']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_form103" id ="rd_form103" value="no" <?php if($row['form103']=='no')  
{ ?> checked="checked" <?php } ?>/>No</td></tr>


<tr><td><label><b>Estimated Charges <br /> (Including Out Of Pocket Expenses And Govt. Fees)</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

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


<tr><td colspan="2"><center><input type="submit" name="btn_vat_cst_cancellation_print" id="btn_vat_cst_cancellation_print" value="Print" /></center></td></tr>



<tr><td id="bt_save" colspan="2">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_vat_cst_cancellation" id="btn_vat_cst_cancellation" value="Update" onclick="update_vat_cst_cancellation()" />
<?php
complete_forms('vat_cst_cancellation','vcc_no',$_POST['cmb_vcc_no'], 'Update');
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
complete_forms('vat_cst_cancellation','vcc_no',$_POST['cmb_vcc_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('vat_cst_cancellation','vcc_no','Form',$_POST['cmb_vcc_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{

include("../../view/generic_approve_authorize.php");
generic_approve_authorize('vat_cst_cancellation','vcc_no',$_POST['cmb_vcc_no']);

}
?>
</td></tr>
</table>
<table width="740">
</form>

<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('partnership_amendment','vcc_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'VAT CST CANCELLATION','update_vat_cst_cancellation.php',$_POST,'cmb_vcc_no',$code, 'Update');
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
        inputField : "txt_date_diss",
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