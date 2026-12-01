<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
	
function show_generic_code()
{
var remarks = $("#txt_generic_remarks").val();
	var bt_update_remark = document.getElementById('btn_generic_remarks');

	if(remarks=='' || bt_update_remark.disabled == false)
	{
		return false ;
	}
	
var str1 = document.getElementById("txt_table_name").value;
var str2 = document.getElementById("txt_primary_field").value;
var str3 = document.getElementById("txt_form").value;
var str4 = document.getElementById("txt_client").value;
var str5 = document.getElementById("txt_f_year").value;
var str6 = document.getElementById("txt_form_name").value;
var str7 = document.getElementById("txt_update_file_name").value;
var str8 = document.getElementById("txt_cmb").value;

 var a = document.getElementById('txt_stc_no').value;
var b = document.getElementById('cmb_token_no').value;
var c = document.getElementById('txt_name_of_the_firm').value;

 var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');

var origanal_certificate_of_registration = '';
for (var i=0; i < document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration.length; i++)
 {
  if (document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration[i].checked)
     {
        origanal_certificate_of_registration = document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration[i].value;
     }
 }

var constitution = '';
 for (var i=0; i < document.frm_service_tax_cancellation.rdb_constitution.length; i++)
 {
   	if (document.frm_service_tax_cancellation.rdb_constitution[i].checked)
     {
        constitution = document.frm_service_tax_cancellation.rdb_constitution[i].value;
     }
  }
 if(a!='' && b!='select' && c!='' && origanal_certificate_of_registration!='' && constitution!='' )
{
 		btn_creat_task.style.display ='block';
 		bt_save.style.display ='none';
 	  }
 	else
 	{
   		return false;
 	}
		
if (window.XMLHttpRequest)
{// code for IE7+, Firefox, Chrome, Opera, Safari
xmlhttp=new XMLHttpRequest();
}
else
{// code for IE6, IE5
xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
}
xmlhttp.onreadystatechange=function()
{
if (xmlhttp.readyState==4 && xmlhttp.status==200)
{
var myTable = document.getElementById('generic_code');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_generic_code.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+str7+"&id8="+str8,true);
xmlhttp.send();
}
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


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Service Tax Cancellation</title>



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
								
								<form action="#" name="frm_service_tax_cancellation"  method="post">
<table class="table" width="750" align="center">
<tr><td colspan="6"><h2><center>SERVICE TAX CANCELLATION</center></h2></td></tr>
<?php
$count = 0;
$sql=mysql_query("SELECT stc_no from service_tax_cancellation");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'STC'.$var;

?>

<tr><td colspan="6">&nbsp;&nbsp;&nbsp;&nbsp;<label><b>STC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_stc_no" id="txt_stc_no" size="10" value="<?php echo $code; ?>" disabled="disabled" /><!--<b>NWR No.</b>--><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10" style="display:none"/><!-- <b>VN No.</b>--><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" style="display:none" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Date</b><input type="text" name="txt_date" id="txt_date" value="<?php echo date('d-m-Y'); ?>" size="8" disabled="disabled" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Token No.<font color="#FF0000">*</font></b>

<select name="cmb_token_no" id="cmb_token_no" style="width:80px" disabled="disabled">
	<?php
    if(isset($_POST['token_no']))
	{
	    echo "<option value='$_POST[token_no]' selected='selected'>$_POST[token_no]</option>";
	}
	else
	{
	    echo " <option value='select' selected='selected'>Select</option>";
		$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
		while($r4 = mysql_fetch_assoc($sql4))
		{
	  		echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
		}
	}
	
	?>
	</select>
	
</td>

<?php 
if(isset($_POST['token_no']))
{
$sql = mysql_query("select * from client_info where token_no='$_POST[token_no]'");

$row = mysql_fetch_assoc($sql);

	$sq_code = mysql_query("select * from customer_master where cust_name='$row[client_name]'");
	$row_code = mysql_fetch_assoc($sq_code);	
	$client_code = $row_code['cust_code'];
	$financial_year = $row['year'];

}
?>
<tr><td width="340"><label><b>Name of the Firm<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_the_firm" id="txt_name_of_the_firm" size="50" value="<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"/><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" style="display:none"/></td></tr>
<tr><td><b>Financial Year</b></td><td colspan="5"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  disabled="disabled"/></td></tr>


<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td colspan="6"><b><input type="radio" name="rdb_constitution" id ="rdb_constitution" value="Proprietary" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> checked="checked"/>Proprietary<input type="radio" name="rdb_constitution" id ="rdb_constitution" value="Partnership" onclick="display_wheter_for()" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?> />Partnership<input type="radio" name="rdb_constitution" id ="rdb_constitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/>Private Limited</td></tr>
<tr><td><b>Pan Number</b></td><td colspan="6"><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" /></td></tr>
<tr><td><b>Name of the  Authorized Signatory</b></td><td colspan="5"><input type="text" name="txt_name_of_authorised_signatory" id="txt_name_of_authorised_signatory" size="40" /></b></td></tr>

<!--<tr><td><b>ADDRESS OF BUSINESS PLACE</b></td><td colspan="5"><textarea  name="txt_address_of_business_place" id="txt_address_of_business_place"  cols="50" ></textarea></td></tr> -->


<tr><td rowspan="4"><label><b>Address of Business Place</b></label></td><td colspan="5"><input type="text" name="txt_address_of_business_place" id="txt_address_of_business_place" size="50" onkeyup="validatetxtbox(this.id);" maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"></td></tr>
<tr><td colspan="5"><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"/></td></tr>
<tr><td colspan="5"><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"/></td></tr>
<tr><td colspan="5"><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"/></td></tr>
<tr><td><b>City</b></td><td  colspan="5"><input type="text" name="txt_city" id="txt_city" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"/></td></tr>
<tr><td><b>State</b></td><td  colspan="5"><input type="text" name="txt_state" id="txt_state" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td  colspan="5"><input type="text" name="txt_pincode" id="txt_pincode" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"/></td></tr>

<tr><td rowspan="5"><br /><br /><b>Reason for Cancellation<font color="#FF0000">*</font></b></b></td></tr>
<tr><td colspan="5"><input type="radio" name="rdb_reason_for_cancellation" id="rdb_reason_for_cancellation" value="Closing Business Activity"  /><b>Closing down of Business Activity</b></td></tr>
<tr><td colspan="5"><input type="radio" name="rdb_reason_for_cancellation" id="rdb_reason_for_cancellation" value="Turnover Falling Below Prescribed Limit"  /><b>Turnover falling below Prescribed Limit</b></td></tr>
<tr><td colspan="5"><input type="radio" name="rdb_reason_for_cancellation" id="rdb_reason_for_cancellation" value="Other Reason"  /><b>Any other reason</b></td></tr>

<tr><td colspan="5"><b>Reason<input type="text" name="txt_reasan" id="txt_reasan" size="40"  /></td></tr>

<tr><td><b>Obtain Original Certificate of Registration<font color="#FF0000">*</font></b></td><td colspan="5"><b>Yes</b><input type="radio" name="rdb_origanal_certificate_of_registration" id="rdb_origanal_certificate_of_registration" value="YES"  /><b>No</b><input type="radio" name="rdb_origanal_certificate_of_registration" id="rdb_origanal_certificate_of_registration" value="NO" /></td></tr>

<tr><td><b>If Late for Cancellation then Interest / Penalty of Rs.</b></td><td colspan="5"><input type="text" name="txt_penalty_of_rs" id="txt_penalty_of_rs" size="30"  /></td></tr>

<tr><td><b>Estimated Charges<br />(Including out of Pocket Expenses and Govt. Fees)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" /></td></tr>

<tr><td><b>Proof showing reason of Cancellation</b></td><td colspan="5"><input type="text" name="txt_proof_for_cancellation_or_registration" id="txt_proof_for_cancellation_or_registration" size="40" /></td></tr>


<!--<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" /><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" /></center></tr>
 -->

<tr style="display:none"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
<?php

$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row12 = mysql_fetch_array($result1)) 
{
echo "<option value='$row12[emp_no]'>$row12[emp_name]</option>";
}

?>

</select>

</td></tr>

<tr style="display:none"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">

<select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row11 = mysql_fetch_array($result)) 
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}

?>

</select>
</td></tr>
<tr style="display:none"><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>

</select>
</td></tr>
<tr><td id="bt_save" colspan="6">
<center><input type="button" name="btn_add_service_tax_cancellation" id="btn_add_service_tax_cancellation" value="Save" onclick="add_service_tax_cancellation();show_generic_code();" /></center>
</td></tr>


<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="service_tax_cancellation" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="stc_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="SERVICE TAX CANCELLATION" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_service_tax_cancellation.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_stc_no" />
</td>
</tr>
</table>
</form>

<table width="750">
<tr>
<td width="750" id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Save" />
</center>
</td>
</tr>
</table>
<table width="750" id="generic_code">
<tbody>


</tbody>
</table>
<center><div id="error"></div></center>
<?php	
include("generic_remarks.php"); 
generic_remarks('service_tax_cancellation','stc_no',$code,'Add','STC');
?>
</tr></table>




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
