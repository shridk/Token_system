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
<script type="text/javascript">



	
	</script>
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Service Tax Cancellation</title>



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
								
								<form action="../reports/update_service_tax_cancellation.php" name="frm_service_tax_cancellation"  method="post" target="_blank">
<table class="table" width="750" align="center">

<tr><td colspan="6"><h2><center>SERVICE TAX CANCELLATION</center></h2></td></tr>
<?php
$sq = mysql_query("select * from service_tax_cancellation where stc_no='$_POST[cmb_stc_no]'");
while($row = mysql_fetch_assoc($sq))
{
	$code = $row['stc_no'];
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

<input type="text" id="txt_stc_no_for_report" name="txt_stc_no_for_report" value="<?php echo $code; ?>" style="display:none"/>
<tr><td colspan="6">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label><b>STC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_stc_no" id="txt_stc_no" size="10" value="<?php echo $row['stc_no'] ?>" disabled="disabled" /><input type="text" name="txt_stc_no" id="txt_stc_no" size="10" value="<?php echo $row['stc_no'] ?>" style="display:none;" /><!--<b>NWR No.</b>--><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10" style="display:none"/> <!--<b>VN No.</b>--><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" style="display:none"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date</b><input type="text" name="txt_date" id="txt_date" value="<?php echo date('d-m-Y'); ?>" size="8" disabled="disabled" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
<tr><td><b>Previous Token And Date</b></td><td colspan="5">

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[stc_no]'");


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
<tr><td width="340"><label><b>Name of the Firm<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_the_firm" id="txt_name_of_the_firm" size="50" value="<?php echo $row['name_of_the_firm']; ?>" />
</td>
</tr>
<tr><td><b>Financial Year</b></td><td colspan="5"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  disabled="disabled"/></td></tr>

<tr><td><b>PAN Number</b></td><td colspan="5"><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number'];?>" disabled="disabled"/></td></tr>

<tr><td><b>Constitution</b></td>
<td colspan="5"><input type="radio" name="rdb_constitution" id="rdb_constitution" value="Proprietary" <?php if($row['constitution']=='Proprietary')
{ ?> checked="checked" <?php }?>  /><b>Proprietary</b>
<input type="radio" name="rdb_constitution" id="rdb_constitution" value="Partnership"  <?php if($row['constitution']=='Partnership')
{ ?> checked="checked" <?php }?> /><b>Partnership</b>
<input type="radio" name="rdb_constitution" id="rdb_constitution" value="Private Limited"  <?php if($row['constitution']=='Private Limited')
{ ?> checked="checked" <?php }?> /><b>Private Limited</b></td></tr>

<tr><td><b>Name of the Authorized Signatory</b></td><td colspan="5"><input type="text" name="txt_name_of_authorised_signatory" id="txt_name_of_authorised_signatory" size="40"
 value="<?php echo $row['name_of_authorised_signatory']; ?>" /></td></tr>


<tr><td rowspan="4"><label><b>Address of Business Place</b></label></td><td colspan="5"><input type="text" name="txt_address_of_business_place" id="txt_address_of_business_place" size="50" onkeyup="validatetxtbox(this.id);" maxlength ="30" value = "<?php echo $row['address_of_business_place']; ?>"></td></tr>
<tr><td colspan="5"><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value = "<?php echo $row['address_of_business_place2'];?>"/></td></tr>
<tr><td colspan="5"><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value = "<?php echo $row['address_of_business_place3'];?>"/></td></tr>
<tr><td colspan="5"><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value = "<?php echo $row['address_of_business_place4'];?>"/></td></tr>
<tr><td><b>City</b></td><td  colspan="5"><input type="text" name="txt_city" id="txt_city" value = "<?php echo $row['city']; ?>"/></td></tr>
<tr><td><b>State</b></td><td  colspan="5"><input type="text" name="txt_state" id="txt_state" value = "<?php echo $row['state']; ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td  colspan="5"><input type="text" name="txt_pincode" id="txt_pincode" value = "<?php echo $row['pin_code']; ?>"/></td></tr>


<tr><td rowspan="5"><br /><br /><b>Reason for Cancellation</b></td></tr>
<tr><td colspan="5"><input type="radio" name="rdb_reason_for_cancellation" id="rdb_reason_for_cancellation" value="Closing Business Activity" <?php if($row['reason_for_cancellation']=='Closing Business Activity')
{ ?> checked="checked" <?php }?>  /><b>Closing down of Business Activity</b></td></tr>
<tr><td colspan="5"><input type="radio" name="rdb_reason_for_cancellation" id="rdb_reason_for_cancellation" value="Turnover Falling Below Prescribed Limit" <?php if($row['reason_for_cancellation']=='Turnover Falling Below Prescribed Limit')
{ ?> checked="checked" <?php }?>  /><b>Turnover falling below Prescribed Limit</b></td></tr>
<tr><td colspan="5"><input type="radio" name="rdb_reason_for_cancellation" id="rdb_reason_for_cancellation" value="Other Reason" <?php if($row['reason_for_cancellation']=='Other Reason')
{ ?> checked="checked" <?php }?>  /><b>Any other reason</b></td></tr>

<tr><td colspan="5"><b>Reason</b><input type="text" name="txt_reasan" id="txt_reasan" size="40" value="<?php echo $row['any_other_reason_details']; ?>"  /></td></tr>

<tr><td><b>Obtain Original Certificate of Registration</b></td><td colspan="5"><b>Yes</b>
<input type="radio" name="rdb_origanal_certificate_of_registration" id="rdb_origanal_certificate_of_registration" value="YES" <?php if($row['original_certificate_of_registration']=='YES'){ ?> checked="checked" <?php }?>   /><b>No</b>
<input type="radio" name="rdb_origanal_certificate_of_registration" id="rdb_origanal_certificate_of_registration" value="NO" <?php if($row['original_certificate_of_registration']=='NO')
{ ?> checked="checked" <?php }?>   /></td></tr>


<tr><td><b>If Late for Cancellation then Interest / Penalty of Rs.</b></td><td colspan="5"><input type="text" name="txt_penalty_of_rs" id="txt_penalty_of_rs" size="30" value="<?php echo $row['penalty_rs']; ?>"  /></td></tr>

<tr><td><b>Estimated Charges<br />(Including out of Pocket Expenses and Govt. Fees)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" value="<?php echo $row['estimated_charges']; ?>" /></td></tr>

<tr><td><b>Proof showing reason of Cancellation</b></td><td colspan="5"><input type="text" name="txt_proof_for_cancellation_or_registration" id="txt_proof_for_cancellation_or_registration" size="40" value="<?php echo $row['proof_of_reason_for_cancellation']; ?>" /></td></tr>


<!--<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" /><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" /></center></tr>
 -->

<tr style="display:none"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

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


<tr style="display:none"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">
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
<tr style="display:none"><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">

<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row123123 = mysql_fetch_array($result)) 
{
echo "<option value='$row123123[emp_no]'>$row123123[emp_name]</option>";
}

?>

</select>
</td></tr>









<tr><td id="bt_save" colspan="7">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_service_tax_cancellation" id="btn_update_service_tax_cancellation" value="Update" onclick="update_service_tax_cancellation()"/>
<?php
complete_forms('service_tax_cancellation','stc_no',$_POST['cmb_stc_no'], 'Update');
}
else
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>

<table width="750" border="1">
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
complete_forms('service_tax_cancellation','stc_no',$_POST['cmb_stc_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td colspan="7"><center><input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /></center></td></tr>
<tr><td colspan="7">
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('service_tax_cancellation','stc_no','Form',$_POST['cmb_stc_no'],$client_code,$financial_year,'', 'Update');
?>

</td></tr>
<tr><td colspan="7">
<?php
if(	$row['form_status'] == 'Complete' )
{

include("../../view/generic_approve_authorize.php");
generic_approve_authorize('service_tax_cancellation','stc_no',$_POST['cmb_stc_no']);

}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('service_tax_cancellation','str_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'SERVICE TAX CANCELLATION','update_service_tax_cancellation.php',$_POST,'cmb_stc_no',$code, 'Update');
?>
</center></td></tr>


</table>
</form>
<?php }?>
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
